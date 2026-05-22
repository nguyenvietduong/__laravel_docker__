@extends('layouts.admin')

@section('title', 'Tài khoản & Phân quyền')
@section('nav-users', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Tài khoản & Phân quyền</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Tài khoản</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Danh sách tài khoản</h5>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">
                    <i class="ri-add-line me-1"></i> Tạo tài khoản
                </a>
            </div>

            <div class="card-body border-bottom pb-3">
                <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label mb-1">Tìm kiếm</label>
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Tên hoặc email..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1">Vai trò</label>
                        <select name="role" class="form-select form-select-sm">
                            <option value="">-- Tất cả --</option>
                            <option value="super_admin" @selected(request('role') === 'super_admin')>Super Admin</option>
                            <option value="hr_manager" @selected(request('role') === 'hr_manager')>HR Manager</option>
                            <option value="manager" @selected(request('role') === 'manager')>Manager</option>
                            <option value="employee" @selected(request('role') === 'employee')>Employee</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label mb-1">Trạng thái</label>
                        <select name="is_active" class="form-select form-select-sm">
                            <option value="">-- Tất cả --</option>
                            <option value="1" @selected(request('is_active') === '1')>Hoạt động</option>
                            <option value="0" @selected(request('is_active') === '0')>Tạm dừng</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-secondary btn-sm w-100">
                            <i class="ri-search-line me-1"></i> Lọc
                        </button>
                    </div>
                </form>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width:50px">#</th>
                                <th>Tên</th>
                                <th>Email</th>
                                <th class="text-center">Vai trò</th>
                                <th class="text-center">Trạng thái</th>
                                <th>Lần đăng nhập cuối</th>
                                <th class="text-center" style="width:150px">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                            <tr>
                                <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                                <td>
                                    <span class="fw-medium">{{ $user->name }}</span>
                                    @if($user->id === auth()->id())
                                        <span class="badge bg-light text-dark ms-1">Bạn</span>
                                    @endif
                                </td>
                                <td>{{ $user->email }}</td>
                                <td class="text-center">
                                    @php
                                        $roleColors = [
                                            'super_admin' => 'danger',
                                            'hr_manager'  => 'primary',
                                            'manager'     => 'info',
                                            'employee'    => 'success',
                                        ];
                                        $roleLabels = [
                                            'super_admin' => 'Super Admin',
                                            'hr_manager'  => 'HR Manager',
                                            'manager'     => 'Manager',
                                            'employee'    => 'Employee',
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $roleColors[$user->role] ?? 'secondary' }}">
                                        {{ $roleLabels[$user->role] ?? $user->role }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($user->is_active)
                                        <span class="badge bg-success-subtle text-success">Hoạt động</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Tạm dừng</span>
                                    @endif
                                </td>
                                <td class="text-muted small">
                                    {{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : '—' }}
                                </td>
                                <td class="text-center">
                                    {{-- Toggle active --}}
                                    <form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="d-inline"
                                          onsubmit="return confirm('{{ $user->is_active ? 'Tạm dừng' : 'Kích hoạt' }} tài khoản &quot;{{ $user->name }}&quot;?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm {{ $user->is_active ? 'btn-soft-warning' : 'btn-soft-success' }}" title="{{ $user->is_active ? 'Tạm dừng' : 'Kích hoạt' }}">
                                            <i class="ri-{{ $user->is_active ? 'pause' : 'play' }}-circle-line"></i>
                                        </button>
                                    </form>

                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-soft-primary" title="Chỉnh sửa">
                                        <i class="ri-edit-line"></i>
                                    </a>

                                    @if($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa tài khoản &quot;{{ $user->name }}&quot;?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-soft-danger" title="Xóa">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="ri-user-line fs-3 d-block mb-2"></i>
                                    Không tìm thấy tài khoản nào.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($users->hasPages())
                <div class="mt-3 d-flex justify-content-end">
                    {{ $users->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
