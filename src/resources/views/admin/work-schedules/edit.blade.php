@extends('layouts.admin')

@section('title', 'Chỉnh sửa ca làm việc')
@section('nav-attendance', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Chỉnh sửa ca làm việc</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.work-schedules.index') }}">Ca làm việc</a></li>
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
                <h5 class="card-title mb-0">Chỉnh sửa: {{ $workSchedule->name }}</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.work-schedules.update', $workSchedule) }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="name" class="form-label">Tên ca <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $workSchedule->name) }}" placeholder="VD: Ca hành chính">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="code" class="form-label">Mã ca <span class="text-danger">*</span></label>
                            <input type="text" id="code" name="code" class="form-control @error('code') is-invalid @enderror"
                                   value="{{ old('code', $workSchedule->code) }}">
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="check_in_time" class="form-label">Giờ vào <span class="text-danger">*</span></label>
                            <input type="time" id="check_in_time" name="check_in_time"
                                   class="form-control @error('check_in_time') is-invalid @enderror"
                                   value="{{ old('check_in_time', $workSchedule->check_in_time) }}">
                            @error('check_in_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="check_out_time" class="form-label">Giờ ra <span class="text-danger">*</span></label>
                            <input type="time" id="check_out_time" name="check_out_time"
                                   class="form-control @error('check_out_time') is-invalid @enderror"
                                   value="{{ old('check_out_time', $workSchedule->check_out_time) }}">
                            @error('check_out_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="late_threshold_minutes" class="form-label">Ngưỡng muộn (phút)</label>
                            <input type="number" id="late_threshold_minutes" name="late_threshold_minutes"
                                   class="form-control @error('late_threshold_minutes') is-invalid @enderror"
                                   value="{{ old('late_threshold_minutes', $workSchedule->late_threshold_minutes) }}" min="0" max="120">
                            @error('late_threshold_minutes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ngày làm việc</label>
                        <div class="d-flex gap-3 flex-wrap">
                            @php
                                $days = [1 => 'Thứ 2', 2 => 'Thứ 3', 3 => 'Thứ 4', 4 => 'Thứ 5', 5 => 'Thứ 6', 6 => 'Thứ 7', 7 => 'Chủ nhật'];
                                $currentDays = old('work_days', $workSchedule->work_days ?? []);
                            @endphp
                            @foreach($days as $val => $label)
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="work_days[]"
                                       id="day_{{ $val }}" value="{{ $val }}"
                                       @checked(in_array($val, (array)$currentDays))>
                                <label class="form-check-label" for="day_{{ $val }}">{{ $label }}</label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Mô tả</label>
                        <textarea id="description" name="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Mô tả ca làm việc...">{{ old('description', $workSchedule->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_default" name="is_default" value="1"
                                   @checked(old('is_default', $workSchedule->is_default))>
                            <label class="form-check-label" for="is_default">Đặt làm ca mặc định</label>
                        </div>
                    </div>

                    <div class="mb-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                   @checked(old('is_active', $workSchedule->is_active))>
                            <label class="form-check-label" for="is_active">Kích hoạt</label>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-1"></i> Lưu thay đổi
                        </button>
                        <a href="{{ route('admin.work-schedules.index') }}" class="btn btn-light">Hủy</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
