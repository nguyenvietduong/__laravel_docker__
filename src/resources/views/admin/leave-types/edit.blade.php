@extends('layouts.admin')

@section('title', 'Chỉnh sửa loại nghỉ phép')
@section('nav-leave', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Chỉnh sửa loại nghỉ phép</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.leave-types.index') }}">Loại nghỉ phép</a></li>
                    <li class="breadcrumb-item active">Chỉnh sửa</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Chỉnh sửa: {{ $leaveType->name }}</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.leave-types.update', $leaveType) }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="name" class="form-label">Tên loại nghỉ phép <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $leaveType->name) }}" placeholder="VD: Nghỉ phép năm">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="code" class="form-label">Mã <span class="text-danger">*</span></label>
                            <input type="text" id="code" name="code" class="form-control @error('code') is-invalid @enderror"
                                   value="{{ old('code', $leaveType->code) }}" style="text-transform:uppercase">
                            <div class="form-text">Tự động chuyển thành chữ hoa</div>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="days_per_year" class="form-label">Số ngày/năm <span class="text-danger">*</span></label>
                            <input type="number" id="days_per_year" name="days_per_year"
                                   class="form-control @error('days_per_year') is-invalid @enderror"
                                   value="{{ old('days_per_year', $leaveType->days_per_year) }}" min="0">
                            @error('days_per_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="min_notice_days" class="form-label">Báo trước (ngày)</label>
                            <input type="number" id="min_notice_days" name="min_notice_days"
                                   class="form-control @error('min_notice_days') is-invalid @enderror"
                                   value="{{ old('min_notice_days', $leaveType->min_notice_days) }}" min="0">
                            @error('min_notice_days')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="sort_order" class="form-label">Thứ tự hiển thị</label>
                            <input type="number" id="sort_order" name="sort_order"
                                   class="form-control @error('sort_order') is-invalid @enderror"
                                   value="{{ old('sort_order', $leaveType->sort_order) }}">
                            @error('sort_order')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="color" class="form-label">Màu sắc</label>
                        <div class="d-flex align-items-center gap-2">
                            <input type="color" id="color" name="color"
                                   class="form-control form-control-color @error('color') is-invalid @enderror"
                                   value="{{ old('color', $leaveType->color ?? '#3788d8') }}" style="width:50px;height:38px">
                            <span class="text-muted small">Màu hiển thị trên lịch</span>
                        </div>
                        @error('color')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Mô tả</label>
                        <textarea id="description" name="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Mô tả về loại nghỉ phép...">{{ old('description', $leaveType->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_paid" name="is_paid" value="1"
                                       @checked(old('is_paid', $leaveType->is_paid))>
                                <label class="form-check-label" for="is_paid">Có lương</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="requires_approval" name="requires_approval" value="1"
                                       @checked(old('requires_approval', $leaveType->requires_approval))>
                                <label class="form-check-label" for="requires_approval">Cần phê duyệt</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="allow_half_day" name="allow_half_day" value="1"
                                       @checked(old('allow_half_day', $leaveType->allow_half_day))>
                                <label class="form-check-label" for="allow_half_day">Cho phép nửa ngày</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                       @checked(old('is_active', $leaveType->is_active))>
                                <label class="form-check-label" for="is_active">Kích hoạt</label>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-1"></i> Lưu thay đổi
                        </button>
                        <a href="{{ route('admin.leave-types.index') }}" class="btn btn-light">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
