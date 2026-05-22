<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\WorkSchedule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkScheduleController extends Controller
{
    public function index()
    {
        $workSchedules = WorkSchedule::orderBy('name')->get();

        return view('admin.work-schedules.index', compact('workSchedules'));
    }

    public function create()
    {
        return view('admin.work-schedules.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                    => ['required', 'string', 'max:255'],
            'code'                    => ['required', 'string', 'max:50', 'unique:work_schedules,code'],
            'check_in_time'           => ['required'],
            'check_out_time'          => ['required'],
            'late_threshold_minutes'  => ['nullable', 'integer', 'min:0', 'max:120'],
            'work_days'               => ['nullable', 'array'],
            'work_days.*'             => ['integer', 'min:1', 'max:7'],
            'is_default'              => ['boolean'],
            'is_active'               => ['boolean'],
            'description'             => ['nullable', 'string'],
        ]);

        $data['is_default'] = $request->boolean('is_default');
        $data['is_active']  = $request->boolean('is_active');

        if ($data['is_default']) {
            WorkSchedule::where('is_default', true)->update(['is_default' => false]);
        }

        WorkSchedule::create($data);

        return redirect()->route('admin.work-schedules.index')
            ->with('success', 'Ca làm việc "' . $data['name'] . '" đã được tạo thành công.');
    }

    public function edit(WorkSchedule $workSchedule)
    {
        return view('admin.work-schedules.edit', compact('workSchedule'));
    }

    public function update(Request $request, WorkSchedule $workSchedule)
    {
        $data = $request->validate([
            'name'                    => ['required', 'string', 'max:255'],
            'code'                    => ['required', 'string', 'max:50', Rule::unique('work_schedules')->ignore($workSchedule->id)],
            'check_in_time'           => ['required'],
            'check_out_time'          => ['required'],
            'late_threshold_minutes'  => ['nullable', 'integer', 'min:0', 'max:120'],
            'work_days'               => ['nullable', 'array'],
            'work_days.*'             => ['integer', 'min:1', 'max:7'],
            'is_default'              => ['boolean'],
            'is_active'               => ['boolean'],
            'description'             => ['nullable', 'string'],
        ]);

        $data['is_default'] = $request->boolean('is_default');
        $data['is_active']  = $request->boolean('is_active');

        if ($data['is_default']) {
            WorkSchedule::where('is_default', true)
                ->where('id', '!=', $workSchedule->id)
                ->update(['is_default' => false]);
        }

        $workSchedule->update($data);

        return redirect()->route('admin.work-schedules.index')
            ->with('success', 'Ca làm việc "' . $workSchedule->name . '" đã được cập nhật.');
    }

    public function destroy(WorkSchedule $workSchedule)
    {
        $employeeCount = Employee::where('work_schedule_id', $workSchedule->id)->count();

        if ($employeeCount > 0) {
            return back()->with('error', 'Không thể xóa: ca làm việc đang được áp dụng cho ' . $employeeCount . ' nhân viên.');
        }

        $name = $workSchedule->name;
        $workSchedule->delete();

        return redirect()->route('admin.work-schedules.index')
            ->with('success', 'Đã xóa ca làm việc "' . $name . '".');
    }
}
