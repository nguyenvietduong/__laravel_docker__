<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->orderBy('created_at', 'desc');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        if ($request->filled('is_active')) {
            $query->where('is_active', $request->input('is_active'));
        }

        $users = $query->paginate(20)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', 'unique:users,email'],
            'password'              => ['required', 'string', 'min:8', 'confirmed'],
            'role'                  => ['required', Rule::in([User::ROLE_SUPER_ADMIN, User::ROLE_HR_MANAGER, User::ROLE_MANAGER, User::ROLE_EMPLOYEE])],
            'is_active'             => ['boolean'],
            'must_change_password'  => ['boolean'],
        ]);

        $data['password']             = Hash::make($data['password']);
        $data['is_active']            = $request->boolean('is_active');
        $data['must_change_password'] = $request->boolean('must_change_password');

        User::create($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Tài khoản "' . $data['name'] . '" đã được tạo thành công.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'                  => ['required', 'string', 'max:255'],
            'email'                 => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role'                  => ['required', Rule::in([User::ROLE_SUPER_ADMIN, User::ROLE_HR_MANAGER, User::ROLE_MANAGER, User::ROLE_EMPLOYEE])],
            'is_active'             => ['boolean'],
            'must_change_password'  => ['boolean'],
            'password'              => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $data['is_active']            = $request->boolean('is_active');
        $data['must_change_password'] = $request->boolean('must_change_password');

        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Tài khoản "' . $user->name . '" đã được cập nhật.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Không thể xóa tài khoản đang đăng nhập.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Đã xóa tài khoản "' . $name . '".');
    }

    public function toggle(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'kích hoạt' : 'tạm dừng';

        return back()->with('success', 'Tài khoản "' . $user->name . '" đã được ' . $status . '.');
    }
}
