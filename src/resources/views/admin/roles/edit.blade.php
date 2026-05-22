@extends('layouts.admin')
@section('title', 'Chỉnh sửa Role')
@section('nav-users', 'active')

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Chỉnh sửa Role</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.roles.index') }}">Roles</a></li>
                        <li class="breadcrumb-item active">Chỉnh sửa</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h5 class="card-title mb-0 flex-grow-1">
                        <i class="ri-edit-line me-2 text-primary"></i>
                        Role: <code class="text-{{ $role->color }}">{{ $role->name }}</code>
                    </h5>
                    @if($role->is_system)
                        <span class="badge bg-danger-subtle text-danger">System Role</span>
                    @endif
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.roles.update', $role) }}">
                        @csrf @method('PUT')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tên Role (slug)</label>
                            <input type="text" value="{{ $role->name }}" class="form-control bg-light" disabled>
                            <div class="form-text text-muted">Tên role không thể thay đổi.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tên hiển thị <span class="text-danger">*</span></label>
                            <input type="text" name="display_name" value="{{ old('display_name', $role->display_name) }}"
                                   class="form-control @error('display_name') is-invalid @enderror"
                                   placeholder="vd: Quản trị viên cao cấp">
                            @error('display_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mô tả</label>
                            <textarea name="description" rows="3"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Mô tả quyền hạn...">{{ old('description', $role->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Màu badge <span class="text-danger">*</span></label>
                                <select name="color" class="form-select @error('color') is-invalid @enderror">
                                    @foreach(['primary' => 'Primary (Xanh dương)', 'success' => 'Success (Xanh lá)', 'danger' => 'Danger (Đỏ)', 'warning' => 'Warning (Vàng)', 'info' => 'Info (Xanh nhạt)', 'secondary' => 'Secondary (Xám)', 'dark' => 'Dark (Đen)'] as $val => $label)
                                        <option value="{{ $val }}" @selected(old('color', $role->color) === $val)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('color')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Cấp bậc <span class="text-danger">*</span></label>
                                <input type="number" name="level" value="{{ old('level', $role->level) }}"
                                       min="1" max="99"
                                       class="form-control @error('level') is-invalid @enderror">
                                <div class="form-text text-muted">Số càng nhỏ càng cao (1 = cao nhất).</div>
                                @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="mb-3 p-3 bg-light rounded">
                            <div class="d-flex gap-3">
                                <div>
                                    <span class="text-muted fs-13">Số người dùng hiện tại:</span>
                                    <span class="fw-semibold ms-1">{{ $role->userCount() }} người</span>
                                </div>
                                <div>
                                    <span class="text-muted fs-13">Preview badge:</span>
                                    <span class="badge bg-{{ old('color', $role->color) }}-subtle text-{{ old('color', $role->color) }} ms-1" id="badge-preview">
                                        {{ $role->display_name }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('admin.roles.index') }}" class="btn btn-light">Hủy</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="ri-save-line me-1"></i> Lưu thay đổi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection
