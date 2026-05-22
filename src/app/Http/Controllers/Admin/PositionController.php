<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        $positions = Position::with('department')
            ->withCount('employees')
            ->paginate(15);

        return view('admin.positions.index', compact('positions'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.positions.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'code'          => ['nullable', 'string', 'max:50', 'unique:positions,code'],
            'department_id' => ['required', 'exists:departments,id'],
            'level'         => ['required', 'integer', 'min:1', 'max:5'],
            'description'   => ['nullable', 'string'],
            'is_active'     => ['boolean'],
        ]);

        if (!empty($data['code'])) {
            $data['code'] = strtoupper($data['code']);
        }
        $data['is_active'] = $request->boolean('is_active');

        Position::create($data);

        return redirect()->route('admin.positions.index')
            ->with('success', 'Vị trí "' . $data['name'] . '" đã được tạo thành công.');
    }

    public function edit(Position $position)
    {
        $departments = Department::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.positions.edit', compact('position', 'departments'));
    }

    public function update(Request $request, Position $position)
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'code'          => ['nullable', 'string', 'max:50', 'unique:positions,code,' . $position->id],
            'department_id' => ['required', 'exists:departments,id'],
            'level'         => ['required', 'integer', 'min:1', 'max:5'],
            'description'   => ['nullable', 'string'],
            'is_active'     => ['boolean'],
        ]);

        if (!empty($data['code'])) {
            $data['code'] = strtoupper($data['code']);
        }
        $data['is_active'] = $request->boolean('is_active');

        $position->update($data);

        return redirect()->route('admin.positions.index')
            ->with('success', 'Vị trí "' . $position->name . '" đã được cập nhật.');
    }

    public function destroy(Position $position)
    {
        $employeeCount = $position->employees()->count();

        if ($employeeCount > 0) {
            return back()->with('error', 'Không thể xóa: vị trí đang có ' . $employeeCount . ' nhân viên.');
        }

        $name = $position->name;
        $position->delete();

        return redirect()->route('admin.positions.index')
            ->with('success', 'Đã xóa vị trí "' . $name . '".');
    }
}
