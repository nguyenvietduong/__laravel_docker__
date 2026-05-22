@extends('layouts.admin')

@section('title', 'Chỉnh sửa ngày nghỉ')
@section('nav-attendance', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Chỉnh sửa ngày nghỉ</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.holidays.index') }}">Ngày nghỉ lễ</a></li>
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
                <h5 class="card-title mb-0">Chỉnh sửa: {{ $holiday->name }}</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.holidays.update', $holiday) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name" class="form-label">Tên ngày nghỉ <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $holiday->name) }}" placeholder="VD: Tết Nguyên Đán">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="date" class="form-label">Ngày <span class="text-danger">*</span></label>
                        <input type="date" id="date" name="date" class="form-control @error('date') is-invalid @enderror"
                               value="{{ old('date', $holiday->date->format('Y-m-d')) }}">
                        @error('date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="type" class="form-label">Loại <span class="text-danger">*</span></label>
                        <select id="type" name="type" class="form-select @error('type') is-invalid @enderror">
                            <option value="">-- Chọn loại --</option>
                            <option value="national" @selected(old('type', $holiday->type) === 'national')>Ngày nghỉ quốc gia</option>
                            <option value="company" @selected(old('type', $holiday->type) === 'company')>Ngày nghỉ công ty</option>
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_recurring" name="is_recurring" value="1"
                                   @checked(old('is_recurring', $holiday->is_recurring))>
                            <label class="form-check-label" for="is_recurring">Lặp lại hàng năm</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="note" class="form-label">Ghi chú</label>
                        <textarea id="note" name="note" rows="3"
                                  class="form-control @error('note') is-invalid @enderror"
                                  placeholder="Ghi chú thêm...">{{ old('note', $holiday->note) }}</textarea>
                        @error('note')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-1"></i> Lưu thay đổi
                        </button>
                        <a href="{{ route('admin.holidays.index') }}" class="btn btn-light">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
