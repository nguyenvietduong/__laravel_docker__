<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LeaveTypeController extends Controller
{
    public function index()
    {
        $leaveTypes = LeaveType::orderBy('sort_order')->get();

        return view('admin.leave-types.index', compact('leaveTypes'));
    }

    public function create()
    {
        return view('admin.leave-types.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'               => ['required', 'string', 'max:255'],
            'code'               => ['required', 'string', 'max:50', 'unique:leave_types,code'],
            'days_per_year'      => ['required', 'integer', 'min:0'],
            'is_paid'            => ['boolean'],
            'requires_approval'  => ['boolean'],
            'min_notice_days'    => ['nullable', 'integer', 'min:0'],
            'allow_half_day'     => ['boolean'],
            'color'              => ['nullable', 'string', 'max:7'],
            'description'        => ['nullable', 'string'],
            'is_active'          => ['boolean'],
            'sort_order'         => ['nullable', 'integer'],
        ]);

        $data['code']              = strtoupper($data['code']);
        $data['is_paid']           = $request->boolean('is_paid');
        $data['requires_approval'] = $request->boolean('requires_approval');
        $data['allow_half_day']    = $request->boolean('allow_half_day');
        $data['is_active']         = $request->boolean('is_active');

        LeaveType::create($data);

        return redirect()->route('admin.leave-types.index')
            ->with('success', 'Loại nghỉ phép "' . $data['name'] . '" đã được tạo thành công.');
    }

    public function edit(LeaveType $leaveType)
    {
        return view('admin.leave-types.edit', compact('leaveType'));
    }

    public function update(Request $request, LeaveType $leaveType)
    {
        $data = $request->validate([
            'name'               => ['required', 'string', 'max:255'],
            'code'               => ['required', 'string', 'max:50', Rule::unique('leave_types')->ignore($leaveType->id)],
            'days_per_year'      => ['required', 'integer', 'min:0'],
            'is_paid'            => ['boolean'],
            'requires_approval'  => ['boolean'],
            'min_notice_days'    => ['nullable', 'integer', 'min:0'],
            'allow_half_day'     => ['boolean'],
            'color'              => ['nullable', 'string', 'max:7'],
            'description'        => ['nullable', 'string'],
            'is_active'          => ['boolean'],
            'sort_order'         => ['nullable', 'integer'],
        ]);

        $data['code']              = strtoupper($data['code']);
        $data['is_paid']           = $request->boolean('is_paid');
        $data['requires_approval'] = $request->boolean('requires_approval');
        $data['allow_half_day']    = $request->boolean('allow_half_day');
        $data['is_active']         = $request->boolean('is_active');

        $leaveType->update($data);

        return redirect()->route('admin.leave-types.index')
            ->with('success', 'Loại nghỉ phép "' . $leaveType->name . '" đã được cập nhật.');
    }

    public function destroy(LeaveType $leaveType)
    {
        $usageCount = LeaveRequest::where('leave_type_id', $leaveType->id)->count();

        if ($usageCount > 0) {
            return back()->with('error', 'Không thể xóa: loại nghỉ phép đang có ' . $usageCount . ' đơn xin nghỉ liên quan.');
        }

        $name = $leaveType->name;
        $leaveType->delete();

        return redirect()->route('admin.leave-types.index')
            ->with('success', 'Đã xóa loại nghỉ phép "' . $name . '".');
    }
}
