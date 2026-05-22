<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year  = $request->get('year', now()->year);

        $payrolls = Payroll::with(['employee.department'])
            ->where('month', $month)->where('year', $year)
            ->orderBy('created_at')->paginate(20)->withQueryString();

        $totalNet   = Payroll::where('month', $month)->where('year', $year)->sum('net_salary');
        $totalGross = Payroll::where('month', $month)->where('year', $year)->sum('gross_salary');

        return view('admin.payroll.index', compact('payrolls', 'month', 'year', 'totalNet', 'totalGross'));
    }

    public function generate(Request $request)
    {
        $data = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year'  => 'required|integer|min:2020|max:2100',
        ]);

        $month = $data['month'];
        $year  = $data['year'];
        $count = 0;

        DB::transaction(function () use ($month, $year, &$count) {
            $employees = Employee::where('status', 'active')->get();
            $standardDays = 26;

            foreach ($employees as $emp) {
                $logs = AttendanceLog::where('employee_id', $emp->id)
                    ->whereYear('date', $year)->whereMonth('date', $month)->get();

                $actualWorkDays = $logs->whereIn('status', ['present', 'late', 'remote', 'half_day'])->count()
                    + $logs->where('status', 'half_day')->count() * 0; // half_day already counted
                $leaveDays    = $logs->where('status', 'on_leave')->count();
                $otHours      = round($logs->sum('overtime_hours'), 2);

                $baseSalary  = $emp->base_salary;
                $actualBase  = ($standardDays > 0) ? ($baseSalary / $standardDays) * $actualWorkDays : 0;
                $dailyRate   = $standardDays > 0 ? $baseSalary / $standardDays : 0;
                $otPay       = $otHours * ($dailyRate / 8) * 1.5;
                $allowances  = $emp->allowances ?? 0;
                $grossSalary = $actualBase + $allowances + $otPay;

                $bhxhEmp = $baseSalary * 0.08;
                $bhytEmp = $baseSalary * 0.015;
                $bhtnEmp = $baseSalary * 0.01;
                $taxable = max(0, $grossSalary - $bhxhEmp - $bhytEmp - $bhtnEmp);
                $pit     = $this->calcPIT($taxable, $emp->dependants ?? 0);

                $bhxhEmployer = $baseSalary * 0.175;
                $bhytEmployer = $baseSalary * 0.03;
                $bhtnEmployer = $baseSalary * 0.01;

                Payroll::updateOrCreate(
                    ['employee_id' => $emp->id, 'month' => $month, 'year' => $year],
                    [
                        'standard_work_days' => $standardDays,
                        'actual_work_days'   => $actualWorkDays,
                        'leave_days'         => $leaveDays,
                        'overtime_hours'     => $otHours,
                        'base_salary'        => $baseSalary,
                        'actual_base'        => round($actualBase, 2),
                        'allowances'         => $allowances,
                        'overtime_pay'       => round($otPay, 2),
                        'gross_salary'       => round($grossSalary, 2),
                        'bhxh_employee'      => round($bhxhEmp, 2),
                        'bhyt_employee'      => round($bhytEmp, 2),
                        'bhtn_employee'      => round($bhtnEmp, 2),
                        'pit'                => round($pit, 2),
                        'bhxh_employer'      => round($bhxhEmployer, 2),
                        'bhyt_employer'      => round($bhytEmployer, 2),
                        'bhtn_employer'      => round($bhtnEmployer, 2),
                        'total_employer_cost'=> round($grossSalary + $bhxhEmployer + $bhytEmployer + $bhtnEmployer, 2),
                        'net_salary'         => round($grossSalary - $bhxhEmp - $bhytEmp - $bhtnEmp - $pit, 2),
                        'status'             => 'draft',
                        'generated_by'       => Auth::id(),
                    ]
                );
                $count++;
            }
        });

        return redirect()->route('admin.payroll.index', ['month' => $month, 'year' => $year])
            ->with('success', "Đã tính lương cho $count nhân viên tháng $month/$year.");
    }

    public function show(Payroll $payroll)
    {
        $payroll->load('employee.department', 'employee.position');
        return view('admin.payroll.show', compact('payroll'));
    }

    public function confirm(Payroll $payroll)
    {
        abort_if($payroll->status !== 'draft', 422, 'Chỉ có thể xác nhận bảng lương ở trạng thái nháp.');
        $payroll->update(['status' => 'confirmed', 'confirmed_by' => Auth::id()]);
        return back()->with('success', 'Đã xác nhận bảng lương.');
    }

    public function markPaid(Request $request, Payroll $payroll)
    {
        $data = $request->validate(['payment_method' => 'required|in:bank_transfer,cash']);
        abort_if($payroll->status !== 'confirmed', 422, 'Chỉ có thể đánh dấu đã trả cho bảng lương đã xác nhận.');
        $payroll->update(['status' => 'paid', 'paid_at' => now(), 'payment_method' => $data['payment_method']]);
        return back()->with('success', 'Đã đánh dấu đã thanh toán lương.');
    }

    public function slip(Payroll $payroll)
    {
        $payroll->load('employee.department', 'employee.position');
        return view('admin.payroll.slip', compact('payroll'));
    }

    private function calcPIT(float $income, int $dependants = 0): float
    {
        $deduction = 11_000_000 + ($dependants * 4_400_000);
        $taxable   = max(0, $income - $deduction);
        $brackets  = [
            [5_000_000, 0.05], [5_000_000, 0.10], [8_000_000, 0.15],
            [14_000_000, 0.20], [20_000_000, 0.25], [28_000_000, 0.30],
            [PHP_INT_MAX, 0.35],
        ];
        $tax = 0.0;
        foreach ($brackets as [$limit, $rate]) {
            $portion  = min($taxable, $limit);
            $tax     += $portion * $rate;
            $taxable -= $portion;
            if ($taxable <= 0) break;
        }
        return round($tax);
    }
}
