<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = LeaveRequest::with(['leaveType', 'employee.department'])
            ->orderBy('created_at', 'desc');

        if (!$user->isManagerOrAbove()) {
            // Employee: only sees their own requests
            $employee = $user->employee ?? null;
            if ($employee) {
                $query->where('employee_id', $employee->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        } else {
            // Manager/HR: filter options
            if ($status = $request->input('status')) {
                $query->where('status', $status);
            }
            if ($leaveTypeId = $request->input('leave_type_id')) {
                $query->where('leave_type_id', $leaveTypeId);
            }
            if ($dateFrom = $request->input('date_from')) {
                $query->whereDate('start_date', '>=', $dateFrom);
            }
            if ($dateTo = $request->input('date_to')) {
                $query->whereDate('end_date', '<=', $dateTo);
            }
        }

        $leaveRequests = $query->paginate(20)->withQueryString();
        $leaveTypes    = LeaveType::orderBy('sort_order')->get();

        return view('admin.leave-requests.index', compact('leaveRequests', 'leaveTypes'));
    }

    public function create()
    {
        $user     = auth()->user();
        $employee = $user->employee ?? null;

        if (!$employee) {
            return redirect()->back()->with('error', 'Tài khoản chưa liên kết nhân viên. Vui lòng liên hệ quản trị viên.');
        }

        $leaveTypes = LeaveType::where('is_active', true)->orderBy('sort_order')->get();

        // Get current balances for this employee
        $balances = LeaveBalance::where('employee_id', $employee->id)
            ->where('year', now()->year)
            ->with('leaveType')
            ->get()
            ->keyBy('leave_type_id');

        return view('admin.leave-requests.create', compact('leaveTypes', 'balances', 'employee'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'leave_type_id' => ['required', 'exists:leave_types,id'],
            'start_date'    => ['required', 'date'],
            'end_date'      => ['required', 'date', 'after_or_equal:start_date'],
            'reason'        => ['nullable', 'string', 'max:500'],
        ]);

        $user     = auth()->user();
        $employee = $user->employee ?? null;

        if (!$employee) {
            return back()->with('error', 'Tài khoản chưa liên kết nhân viên.');
        }

        // Calculate total working days (Mon–Fri, excluding weekends)
        $start     = Carbon::parse($data['start_date']);
        $end       = Carbon::parse($data['end_date']);
        $totalDays = 0;
        $current   = $start->copy();
        while ($current->lte($end)) {
            if ($current->isWeekday()) {
                $totalDays++;
            }
            $current->addDay();
        }

        if ($totalDays < 1) {
            return back()->with('error', 'Không có ngày làm việc hợp lệ trong khoảng thời gian đã chọn.');
        }

        $leaveType = LeaveType::find($data['leave_type_id']);

        // Check leave balance for paid leave
        if ($leaveType->is_paid) {
            $balance = LeaveBalance::where('employee_id', $employee->id)
                ->where('leave_type_id', $data['leave_type_id'])
                ->where('year', now()->year)
                ->first();

            if ($balance) {
                $remaining = $balance->total_days + $balance->carried_over - $balance->used_days - $balance->pending_days;
                if ($remaining < $totalDays) {
                    return back()->with('error', 'Số ngày phép còn lại không đủ. Còn lại: ' . $remaining . ' ngày, cần: ' . $totalDays . ' ngày.');
                }
            }
        }

        DB::transaction(function () use ($data, $employee, $totalDays) {
            $request = LeaveRequest::create([
                'employee_id'    => $employee->id,
                'leave_type_id'  => $data['leave_type_id'],
                'start_date'     => $data['start_date'],
                'end_date'       => $data['end_date'],
                'total_days'     => $totalDays,
                'reason'         => $data['reason'] ?? null,
                'status'         => 'pending',
            ]);

            // Increment pending_days in balance
            $balance = LeaveBalance::where('employee_id', $employee->id)
                ->where('leave_type_id', $data['leave_type_id'])
                ->where('year', now()->year)
                ->first();

            if ($balance) {
                $balance->increment('pending_days', $totalDays);
            }
        });

        return redirect()->route('admin.leave-requests.index')
            ->with('success', 'Đơn xin nghỉ phép đã được nộp thành công.');
    }

    public function destroy(LeaveRequest $leaveRequest)
    {
        $user     = auth()->user();
        $employee = $user->employee ?? null;

        // Only owner can cancel their own pending request
        if (!$employee || $leaveRequest->employee_id !== $employee->id) {
            abort(403, 'Bạn không có quyền hủy đơn này.');
        }

        if ($leaveRequest->status !== 'pending') {
            abort(403, 'Chỉ có thể hủy đơn ở trạng thái chờ duyệt.');
        }

        DB::transaction(function () use ($leaveRequest) {
            $totalDays = $leaveRequest->total_days;

            $leaveRequest->update(['status' => 'cancelled']);

            // Decrement pending_days
            $balance = LeaveBalance::where('employee_id', $leaveRequest->employee_id)
                ->where('leave_type_id', $leaveRequest->leave_type_id)
                ->where('year', now()->year)
                ->first();

            if ($balance && $balance->pending_days >= $totalDays) {
                $balance->decrement('pending_days', $totalDays);
            }
        });

        return redirect()->route('admin.leave-requests.index')
            ->with('success', 'Đơn xin nghỉ đã được hủy.');
    }

    public function pending(Request $request)
    {
        if (!auth()->user()->isManagerOrAbove()) {
            abort(403, 'Bạn không có quyền xem trang này.');
        }

        $leaveRequests = LeaveRequest::with(['employee.department', 'leaveType'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->paginate(20);

        return view('admin.leave-requests.pending', compact('leaveRequests'));
    }

    public function approve(int $id)
    {
        if (!auth()->user()->isManagerOrAbove()) {
            abort(403);
        }

        $leaveRequest = LeaveRequest::with('employee')->findOrFail($id);

        abort_if($leaveRequest->status !== 'pending', 422, 'Đơn này không ở trạng thái chờ duyệt.');

        // Check balance
        $balance = LeaveBalance::where('employee_id', $leaveRequest->employee_id)
            ->where('leave_type_id', $leaveRequest->leave_type_id)
            ->where('year', now()->year)
            ->first();

        if ($balance) {
            $remaining = $balance->total_days + $balance->carried_over - $balance->used_days - $balance->pending_days;
            if ($remaining < $leaveRequest->total_days) {
                return back()->with('error', 'Số ngày phép không đủ để duyệt đơn này.');
            }
        }

        DB::transaction(function () use ($leaveRequest, $balance) {
            $leaveRequest->update([
                'status'      => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            if ($balance) {
                $balance->increment('used_days', $leaveRequest->total_days);
                if ($balance->pending_days >= $leaveRequest->total_days) {
                    $balance->decrement('pending_days', $leaveRequest->total_days);
                }
            }
        });

        return back()->with('success', 'Đã duyệt đơn xin nghỉ.');
    }

    public function reject(Request $request, int $id)
    {
        if (!auth()->user()->isManagerOrAbove()) {
            abort(403);
        }

        $data = $request->validate([
            'reject_reason' => ['required', 'string', 'max:500'],
        ]);

        $leaveRequest = LeaveRequest::findOrFail($id);

        abort_if($leaveRequest->status !== 'pending', 422, 'Đơn này không ở trạng thái chờ duyệt.');

        DB::transaction(function () use ($leaveRequest, $data) {
            $leaveRequest->update([
                'status'        => 'rejected',
                'reject_reason' => $data['reject_reason'],
                'approved_by'   => auth()->id(),
                'approved_at'   => now(),
            ]);

            $balance = LeaveBalance::where('employee_id', $leaveRequest->employee_id)
                ->where('leave_type_id', $leaveRequest->leave_type_id)
                ->where('year', now()->year)
                ->first();

            if ($balance && $balance->pending_days >= $leaveRequest->total_days) {
                $balance->decrement('pending_days', $leaveRequest->total_days);
            }
        });

        return back()->with('success', 'Đã từ chối đơn xin nghỉ.');
    }

    public function balance(Request $request)
    {
        $user     = auth()->user();
        $employee = $user->employee ?? null;

        $balances = collect();

        if ($employee) {
            $balances = LeaveBalance::where('employee_id', $employee->id)
                ->where('year', now()->year)
                ->with('leaveType')
                ->get();
        }

        return view('admin.leave-requests.balance', compact('balances', 'employee'));
    }
}
