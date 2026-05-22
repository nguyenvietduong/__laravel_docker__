<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AttendanceLog;
use App\Models\Employee;
use App\Models\WorkSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    // Personal attendance view + check-in/out
    public function index()
    {
        // Get auth user's employee
        $employee = Auth::user()->employee ?? null;
        $today = Carbon::today();
        $todayLog = null;
        $monthLogs = collect();
        $currentMonth = request('month', now()->month);
        $currentYear = request('year', now()->year);

        if ($employee) {
            $todayLog = AttendanceLog::where('employee_id', $employee->id)
                ->whereDate('date', $today)->first();
            $monthLogs = AttendanceLog::where('employee_id', $employee->id)
                ->whereYear('date', $currentYear)
                ->whereMonth('date', $currentMonth)
                ->orderBy('date')
                ->get();
        }

        return view('admin.attendance.index', compact('employee', 'todayLog', 'monthLogs', 'currentMonth', 'currentYear'));
    }

    public function checkIn(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) return back()->withErrors(['Tài khoản chưa liên kết nhân viên.']);

        $today = Carbon::today();
        $log = AttendanceLog::where('employee_id', $employee->id)->whereDate('date', $today)->first();

        if ($log?->check_in) {
            return back()->withErrors(['Bạn đã check-in hôm nay lúc ' . $log->check_in . '.']);
        }

        $schedule = $employee->workSchedule ?? WorkSchedule::where('is_default', true)->first();
        $checkInTime = now();
        $standardTime = Carbon::today()->setTimeFromTimeString($schedule?->check_in_time ?? '08:30');
        $lateThreshold = $schedule?->late_threshold_minutes ?? 15;
        $lateMinutes = max(0, $checkInTime->diffInMinutes($standardTime->copy()->addMinutes($lateThreshold), false) * -1);
        $status = $lateMinutes > 0 ? 'late' : 'present';

        AttendanceLog::updateOrCreate(
            ['employee_id' => $employee->id, 'date' => $today],
            ['check_in' => $checkInTime->toTimeString(), 'status' => $status, 'check_in_ip' => $request->ip()]
        );

        $msg = $status === 'late'
            ? 'Check-in lúc ' . $checkInTime->format('H:i') . ' (Đi muộn ' . $lateMinutes . ' phút)'
            : 'Check-in thành công lúc ' . $checkInTime->format('H:i');

        return back()->with('success', $msg);
    }

    public function checkOut(Request $request)
    {
        $employee = Auth::user()->employee;
        $today = Carbon::today();
        $log = AttendanceLog::where('employee_id', $employee->id)->whereDate('date', $today)->first();

        if (!$log?->check_in) return back()->withErrors(['Bạn chưa check-in hôm nay.']);
        if ($log->check_out) return back()->withErrors(['Bạn đã check-out rồi.']);

        $checkOut = now();
        $checkIn = Carbon::parse($today->format('Y-m-d') . ' ' . $log->check_in);
        $workHours = $checkIn->diffInMinutes($checkOut) / 60;
        $otHours = max(0, $workHours - 8);

        $log->update([
            'check_out' => $checkOut->toTimeString(),
            'work_hours' => round($workHours, 2),
            'overtime_hours' => round($otHours, 2),
            'check_out_ip' => $request->ip(),
        ]);

        return back()->with('success', 'Check-out thành công. Tổng: ' . round($workHours, 1) . 'h');
    }

    // HR: manage all employees attendance
    public function manage(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);
        $deptId = $request->get('department_id');

        $employees = Employee::with(['department', 'position'])
            ->where('status', 'active')
            ->when($deptId, fn($q) => $q->where('department_id', $deptId))
            ->orderBy('full_name')
            ->get();

        $departments = \App\Models\Department::where('is_active', true)->orderBy('name')->get();

        // Build attendance matrix: employee_id => [date => log]
        $logs = AttendanceLog::whereIn('employee_id', $employees->pluck('id'))
            ->whereYear('date', $year)->whereMonth('date', $month)
            ->get()->groupBy('employee_id');

        return view('admin.attendance.manage', compact('employees', 'logs', 'departments', 'month', 'year'));
    }

    public function manualEdit(Request $request, AttendanceLog $log)
    {
        $data = $request->validate([
            'check_in'  => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'status'    => 'required|in:present,absent,late,half_day,holiday,remote,on_leave',
            'note'      => 'nullable|string|max:255',
        ]);

        // Recalculate work_hours if both present
        if (!empty($data['check_in']) && !empty($data['check_out'])) {
            $ci = Carbon::parse($log->date . ' ' . $data['check_in']);
            $co = Carbon::parse($log->date . ' ' . $data['check_out']);
            $data['work_hours'] = round($ci->diffInMinutes($co) / 60, 2);
            $data['overtime_hours'] = round(max(0, $data['work_hours'] - 8), 2);
        }

        $log->update(array_merge($data, ['is_manual' => true, 'edited_by' => Auth::id()]));
        return back()->with('success', 'Đã cập nhật chấm công.');
    }

    public function summary(Request $request)
    {
        $month = $request->get('month', now()->month);
        $year = $request->get('year', now()->year);

        $employees = Employee::with(['department', 'position'])
            ->where('status', 'active')->orderBy('full_name')->get();

        $summary = [];
        foreach ($employees as $emp) {
            $logs = AttendanceLog::where('employee_id', $emp->id)
                ->whereYear('date', $year)->whereMonth('date', $month)->get();
            $summary[] = [
                'employee'      => $emp,
                'present'       => $logs->whereIn('status', ['present', 'remote'])->count(),
                'late'          => $logs->where('status', 'late')->count(),
                'absent'        => $logs->where('status', 'absent')->count(),
                'on_leave'      => $logs->where('status', 'on_leave')->count(),
                'work_hours'    => round($logs->sum('work_hours'), 1),
                'overtime'      => round($logs->sum('overtime_hours'), 1),
            ];
        }

        return view('admin.attendance.summary', compact('summary', 'month', 'year'));
    }
}
