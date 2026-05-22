<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('employees')
            ->with('parent')
            ->orderBy('sort_order')
            ->paginate(15);

        return view('admin.departments.index', compact('departments'));
    }

    public function create()
    {
        $allDepartments = Department::orderBy('sort_order')->orderBy('name')->get();

        return view('admin.departments.create', compact('allDepartments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'code'        => ['required', 'string', 'max:50', 'unique:departments,code'],
            'description' => ['nullable', 'string'],
            'parent_id'   => ['nullable', 'exists:departments,id'],
            'manager_id'  => ['nullable', 'exists:employees,id'],
            'is_active'   => ['boolean'],
            'sort_order'  => ['nullable', 'integer', 'min:0'],
        ]);

        $data['code']      = strtoupper($data['code']);
        $data['is_active'] = $request->boolean('is_active');

        Department::create($data);

        return redirect()->route('admin.departments.index')
            ->with('success', 'Phòng ban "' . $data['name'] . '" đã được tạo thành công.');
    }

    public function edit(Department $department)
    {
        $allDepartments = Department::where('id', '!=', $department->id)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.departments.edit', compact('department', 'allDepartments'));
    }

    public function update(Request $request, Department $department)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'code'        => ['required', 'string', 'max:50', 'unique:departments,code,' . $department->id],
            'description' => ['nullable', 'string'],
            'parent_id'   => ['nullable', 'exists:departments,id'],
            'manager_id'  => ['nullable', 'exists:employees,id'],
            'is_active'   => ['boolean'],
            'sort_order'  => ['nullable', 'integer', 'min:0'],
        ]);

        $data['code']      = strtoupper($data['code']);
        $data['is_active'] = $request->boolean('is_active');

        $department->update($data);

        return redirect()->route('admin.departments.index')
            ->with('success', 'Phòng ban "' . $department->name . '" đã được cập nhật.');
    }

    public function destroy(Department $department)
    {
        $employeeCount = $department->employees()->count();

        if ($employeeCount > 0) {
            return back()->with('error', 'Không thể xóa: phòng ban đang có ' . $employeeCount . ' nhân viên.');
        }

        $name = $department->name;
        $department->delete();

        return redirect()->route('admin.departments.index')
            ->with('success', 'Đã xóa phòng ban "' . $name . '".');
    }
}
