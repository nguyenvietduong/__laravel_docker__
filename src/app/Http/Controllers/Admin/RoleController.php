<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::orderBy('level')->get()->map(function ($role) {
            $role->user_count = User::where('role', $role->name)->count();
            return $role;
        });

        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('admin.roles.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:50', 'unique:roles,name', 'regex:/^[a-z_]+$/'],
            'display_name' => ['required', 'string', 'max:100'],
            'description'  => ['nullable', 'string', 'max:500'],
            'color'        => ['required', 'in:primary,secondary,success,danger,warning,info,dark'],
            'level'        => ['required', 'integer', 'min:1', 'max:99'],
        ], [
            'name.regex' => 'Tên role chỉ được dùng chữ thường và dấu gạch dưới (vd: hr_manager).',
        ]);

        Role::create($data);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Đã tạo role "' . $data['display_name'] . '" thành công.');
    }

    public function edit(Role $role)
    {
        return view('admin.roles.edit', compact('role'));
    }

    public function update(Request $request, Role $role)
    {
        $data = $request->validate([
            'display_name' => ['required', 'string', 'max:100'],
            'description'  => ['nullable', 'string', 'max:500'],
            'color'        => ['required', 'in:primary,secondary,success,danger,warning,info,dark'],
            'level'        => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $role->update($data);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Đã cập nhật role "' . $role->display_name . '".');
    }

    public function destroy(Role $role)
    {
        if ($role->is_system) {
            return back()->with('error', 'Không thể xóa role hệ thống "' . $role->display_name . '".');
        }

        $userCount = User::where('role', $role->name)->count();
        if ($userCount > 0) {
            return back()->with('error', 'Không thể xóa: có ' . $userCount . ' người dùng đang dùng role này.');
        }

        $name = $role->display_name;
        $role->delete();

        return redirect()->route('admin.roles.index')
            ->with('success', 'Đã xóa role "' . $name . '".');
    }
}
