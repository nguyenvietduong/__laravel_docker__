@extends('layouts.admin')

@section('title', 'Chỉnh sửa tài khoản')
@section('nav-users', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Chỉnh sửa tài khoản</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Tài khoản</a></li>
                    <li class="breadcrumb-item active">Chỉnh sửa</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        {{-- Info card --}}
        <div class="card card-body mb-3 bg-light border-0">
            <div class="row text-sm">
                <div class="col-md-6">
                    <span class="text-muted">Ngày tạo:</span>
                    <span class="ms-1 fw-medium">{{ $user->created_at->format('d/m/Y H:i') }}</span>
                </div>
                <div class="col-md-6">
                    <span class="text-muted">Đăng nhập gần nhất:</span>
                    <span class="ms-1 fw-medium">
                        {{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : 'Chưa đăng nhập' }}
                    </span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Thông tin tài khoản: {{ $user->name }}</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.users.update', $user) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Họ tên <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" placeholder="Nhập họ tên...">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" placeholder="example@company.com">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="role" class="form-label">Vai trò <span class="text-danger">*</span></label>
                        <select id="role" name="role" class="form-select @error('role') is-invalid @enderror">
                            <option value="">-- Chọn vai trò --</option>
                            <option value="super_admin" @selected(old('role', $user->role) === 'super_admin')>Super Admin</option>
                            <option value="hr_manager" @selected(old('role', $user->role) === 'hr_manager')>HR Manager</option>
                            <option value="manager" @selected(old('role', $user->role) === 'manager')>Manager</option>
                            <option value="employee" @selected(old('role', $user->role) === 'employee')>Employee</option>
                        </select>
                        @error('role')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-3">
                    <p class="text-muted small mb-2"><i class="ri-lock-line me-1"></i>Để trống nếu không muốn đổi mật khẩu</p>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Mật khẩu mới</label>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Tối thiểu 8 ký tự">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Xác nhận mật khẩu mới</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control" placeholder="Nhập lại mật khẩu mới">
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                   @checked(old('is_active', $user->is_active))>
                            <label class="form-check-label" for="is_active">Kích hoạt tài khoản</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="must_change_password" name="must_change_password" value="1"
                                   @checked(old('must_change_password', $user->must_change_password))>
                            <label class="form-check-label" for="must_change_password">Yêu cầu đổi mật khẩu khi đăng nhập</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-1"></i> Lưu thay đổi
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
