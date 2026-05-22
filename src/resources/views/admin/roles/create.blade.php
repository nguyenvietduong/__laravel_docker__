@extends('layouts.admin')
@section('title', 'Tạo Role mới')
@section('nav-users', 'active')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Tạo Role mới</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>
                        <li class="breadcrumb-item active">Tạo mới</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="ri-shield-keyhole-line me-2 text-primary"></i>Thông tin Role
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.roles.store') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tên Role (slug) <span class="text-danger">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="vd: department_head" autocomplete="off">
                            <div class="form-text text-muted">Chỉ dùng chữ thường và dấu gạch dưới. Không thể đổi sau khi tạo.</div>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tên hiển thị <span class="text-danger">*</span></label>
                            <input type="text" name="display_name" value="{{ old('display_name') }}"
                                   class="form-control @error('display_name') is-invalid @enderror"
                                   placeholder="vd: Trưởng phòng">
                            @error('display_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mô tả</label>
                            <textarea name="description" rows="3"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Mô tả quyền hạn của role này...">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Màu badge <span class="text-danger">*</span></label>
                                <select name="color" class="form-select @error('color') is-invalid @enderror">
                                    @foreach(['primary' => 'Primary (Xanh dương)', 'success' => 'Success (Xanh lá)', 'danger' => 'Danger (Đỏ)', 'warning' => 'Warning (Vàng)', 'info' => 'Info (Xanh nhạt)', 'secondary' => 'Secondary (Xám)', 'dark' => 'Dark (Đen)'] as $val => $label)
                                        <option value="{{ $val }}" @selected(old('color', 'primary') === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Cấp bậc <span class="text-danger">*</span></label>
                                <input type="number" name="level" value="{{ old('level', 10) }}"
                                       min="1" max="99"
                                       class="form-control @error('level') is-invalid @enderror">
                                <div class="form-text text-muted">Số càng nhỏ càng cao (1 = cao nhất).</div>
                                @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="alert alert-warning">
                            <i class="ri-alert-line me-2"></i>
                            <strong>Quan trọng:</strong> Sau khi tạo role mới, bạn cần cập nhật ENUM trong migration
                            <code>create_users_table</code> để có thể gán role này cho người dùng.
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.roles.index') }}" class="btn btn-light">Hủy</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Tạo Role
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
