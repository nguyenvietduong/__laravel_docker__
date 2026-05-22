@extends('layouts.admin')

@section('title', 'Sửa vị trí công việc')
@section('nav-positions', 'active')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Sửa vị trí công việc</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.positions.index') }}">Vị trí công việc</a></li>
                    <li class="breadcrumb-item active">{{ $position->name }}</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Chỉnh sửa: <span class="text-primary">{{ $position->name }}</span></h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.positions.update', $position) }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label">Tên vị trí <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $position->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Mã vị trí <span class="text-muted small">(tùy chọn)</span></label>
                            <input type="text" name="code" class="form-control text-uppercase @error('code') is-invalid @enderror"
                                   value="{{ old('code', $position->code) }}"
                                   style="text-transform:uppercase">
                            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Phòng ban <span class="text-danger">*</span></label>
                            <select name="department_id" class="form-select @error('department_id') is-invalid @enderror" required>
                                <option value="">— Chọn phòng ban —</option>
                                @foreach($departments as $dept)
                                    <option value="{{ $dept->id }}" @selected(old('department_id', $position->department_id) == $dept->id)>
                                        {{ $dept->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('department_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Cấp độ <span class="text-danger">*</span></label>
                            <select name="level" class="form-select @error('level') is-invalid @enderror" required>
                                <option value="">— Chọn cấp độ —</option>
                                <option value="1" @selected(old('level', $position->level) == 1)>1 — Nhân viên</option>
                                <option value="2" @selected(old('level', $position->level) == 2)>2 — Senior</option>
                                <option value="3" @selected(old('level', $position->level) == 3)>3 — Lead</option>
                                <option value="4" @selected(old('level', $position->level) == 4)>4 — Manager</option>
                                <option value="5" @selected(old('level', $position->level) == 5)>5 — Director</option>
                            </select>
                            @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label">Mô tả</label>
                            <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                                      rows="3">{{ old('description', $position->description) }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                       {{ old('is_active', $position->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">Đang hoạt động</label>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-1"></i> Cập nhật
                        </button>
                        <a href="{{ route('admin.positions.index') }}" class="btn btn-soft-secondary">
                            <i class="ri-arrow-left-line me-1"></i> Hủy
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
