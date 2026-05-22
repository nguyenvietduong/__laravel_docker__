@extends('layouts.admin')

@section('title', 'Chấm công của tôi')
@section('nav-attendance', 'show')

@php
$statusConfig = [
    'present'  => ['label' => 'Có mặt',    'class' => 'bg-success'],
    'late'     => ['label' => 'Đi muộn',   'class' => 'bg-warning'],
    'absent'   => ['label' => 'Vắng',      'class' => 'bg-danger'],
    'on_leave' => ['label' => 'Nghỉ phép', 'class' => 'bg-info'],
    'remote'   => ['label' => 'Làm từ xa', 'class' => 'bg-primary'],
    'half_day' => ['label' => 'Nửa ngày',  'class' => 'bg-secondary'],
    'holiday'  => ['label' => 'Ngày lễ',   'class' => 'bg-dark'],
];

$months = [];
for ($m = 1; $m <= 12; $m++) $months[$m] = 'Tháng ' . $m;

$years = range(now()->year - 1, now()->year + 1);
@endphp

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Chấm công của tôi</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Chấm công của tôi</li>
                </ol>
            </div>
        </div>
    </div>
</div>

{{-- Alerts --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="ri-checkbox-circle-line me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="ri-error-warning-line me-2"></i>{{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(!$employee)
    <div class="alert alert-warning d-flex align-items-center gap-2">
        <i class="ri-user-unfollow-line fs-4"></i>
        <div>
            <strong>Tài khoản chưa liên kết hồ sơ nhân viên.</strong><br>
            Vui lòng liên hệ quản trị viên để liên kết tài khoản với hồ sơ nhân viên.
        </div>
    </div>
@else

{{-- Today check-in/out card --}}
<div class="row mb-4">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">
                    <i class="ri-time-line me-2 text-primary"></i>
                    Hôm nay — {{ now()->format('d/m/Y') }}
                </h5>
                @if($todayLog)
                    @php $sc = $statusConfig[$todayLog->status] ?? ['label' => $todayLog->status, 'class' => 'bg-secondary']; @endphp
                    <span class="badge {{ $sc['class'] }}">{{ $sc['label'] }}</span>
                @endif
            </div>
            <div class="card-body">
                @if(!$todayLog || !$todayLog->check_in)
                    {{-- No check-in yet --}}
                    <div class="text-center py-3">
                        <div class="avatar-lg mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-success-subtle">
                            <i class="ri-login-circle-line text-success" style="font-size: 2rem;"></i>
                        </div>
                        <p class="text-muted mb-3">Bạn chưa check-in hôm nay.</p>
                        <form method="POST" action="{{ route('admin.attendance.check-in') }}">
                            @csrf
                            <button type="submit" class="btn btn-success btn-lg px-5">
                                <i class="ri-login-circle-line me-2"></i>Check-in
                            </button>
                        </form>
                    </div>
                @elseif($todayLog->check_in && !$todayLog->check_out)
                    {{-- Checked in, not yet out --}}
                    <div class="text-center py-2">
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <div class="p-3 bg-success-subtle rounded">
                                    <p class="text-muted mb-1 small">Check-in</p>
                                    <h5 class="mb-0 text-success">
                                        {{ \Carbon\Carbon::parse($todayLog->check_in)->format('H:i') }}
                                    </h5>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-3 bg-light rounded">
                                    <p class="text-muted mb-1 small">Check-out</p>
                                    <h5 class="mb-0 text-muted">--:--</h5>
                                </div>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('admin.attendance.check-out') }}">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-lg px-5">
                                <i class="ri-logout-circle-line me-2"></i>Check-out
                            </button>
                        </form>
                    </div>
                @else
                    {{-- Completed --}}
                    <div class="text-center py-2">
                        <div class="avatar-lg mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-primary-subtle">
                            <i class="ri-check-double-line text-primary" style="font-size: 2rem;"></i>
                        </div>
                        <h6 class="text-primary mb-3">Đã hoàn thành ca làm việc hôm nay</h6>
                        <div class="row g-3">
                            <div class="col-4">
                                <div class="p-2 bg-success-subtle rounded">
                                    <p class="text-muted mb-1 small">Check-in</p>
                                    <h6 class="mb-0 text-success">
                                        {{ \Carbon\Carbon::parse($todayLog->check_in)->format('H:i') }}
                                    </h6>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 bg-danger-subtle rounded">
                                    <p class="text-muted mb-1 small">Check-out</p>
                                    <h6 class="mb-0 text-danger">
                                        {{ \Carbon\Carbon::parse($todayLog->check_out)->format('H:i') }}
                                    </h6>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="p-2 bg-info-subtle rounded">
                                    <p class="text-muted mb-1 small">Giờ làm</p>
                                    <h6 class="mb-0 text-info">{{ $todayLog->work_hours }}h</h6>
                                </div>
                            </div>
                        </div>
                        @if($todayLog->overtime_hours > 0)
                            <p class="mt-2 mb-0 text-warning small">
                                <i class="ri-time-line me-1"></i>OT: {{ $todayLog->overtime_hours }}h
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Quick stats this month --}}
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="ri-bar-chart-2-line me-2 text-info"></i>
                    Tháng {{ $currentMonth }}/{{ $currentYear }}
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="p-3 border rounded text-center">
                            <h3 class="text-success mb-1">{{ $monthLogs->whereIn('status', ['present', 'remote'])->count() }}</h3>
                            <small class="text-muted">Ngày có mặt</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded text-center">
                            <h3 class="text-warning mb-1">{{ $monthLogs->where('status', 'late')->count() }}</h3>
                            <small class="text-muted">Đi muộn</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded text-center">
                            <h3 class="text-info mb-1">{{ round($monthLogs->sum('work_hours'), 1) }}</h3>
                            <small class="text-muted">Tổng giờ làm</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-3 border rounded text-center">
                            <h3 class="text-primary mb-1">{{ round($monthLogs->sum('overtime_hours'), 1) }}</h3>
                            <small class="text-muted">Giờ tăng ca</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Month selector + log table --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h5 class="card-title mb-0">
            <i class="ri-calendar-line me-2"></i>Lịch sử chấm công
        </h5>
        <form method="GET" action="{{ route('admin.attendance.index') }}" class="d-flex gap-2 align-items-center">
            <select name="month" class="form-select form-select-sm" style="width:130px;" onchange="this.form.submit()">
                @foreach($months as $val => $label)
                    <option value="{{ $val }}" @selected($val == $currentMonth)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="year" class="form-select form-select-sm" style="width:100px;" onchange="this.form.submit()">
                @foreach($years as $yr)
                    <option value="{{ $yr }}" @selected($yr == $currentYear)>{{ $yr }}</option>
                @endforeach
            </select>
        </form>
    </div>
    <div class="card-body p-0">
        @if($monthLogs->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="ri-calendar-2-line" style="font-size:3rem;"></i>
                <p class="mt-2">Chưa có dữ liệu chấm công tháng {{ $currentMonth }}/{{ $currentYear }}</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Ngày</th>
                            <th>Trạng thái</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Giờ làm</th>
                            <th>OT (h)</th>
                            <th>Ghi chú</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($monthLogs as $log)
                        @php $sc = $statusConfig[$log->status] ?? ['label' => $log->status, 'class' => 'bg-secondary']; @endphp
                        <tr>
                            <td>
                                <span class="fw-medium">{{ \Carbon\Carbon::parse($log->date)->format('d/m/Y') }}</span>
                                <br><small class="text-muted">{{ \Carbon\Carbon::parse($log->date)->isoFormat('dddd') }}</small>
                            </td>
                            <td>
                                <span class="badge {{ $sc['class'] }}">{{ $sc['label'] }}</span>
                                @if($log->is_manual)
                                    <span class="badge bg-secondary ms-1" title="Chỉnh sửa thủ công"><i class="ri-edit-line"></i></span>
                                @endif
                            </td>
                            <td>
                                @if($log->check_in)
                                    <span class="text-success fw-medium">{{ \Carbon\Carbon::parse($log->check_in)->format('H:i') }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>
                                @if($log->check_out)
                                    <span class="text-danger fw-medium">{{ \Carbon\Carbon::parse($log->check_out)->format('H:i') }}</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td>{{ $log->work_hours ? $log->work_hours . 'h' : '—' }}</td>
                            <td>
                                @if($log->overtime_hours > 0)
                                    <span class="text-warning fw-medium">{{ $log->overtime_hours }}h</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td><small class="text-muted">{{ $log->note ?: '—' }}</small></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@endif
@endsection
