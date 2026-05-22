@extends('layouts.admin')

@section('title', 'Tổng hợp công tháng')
@section('nav-attendance', 'show')

@php
$months = [];
for ($m = 1; $m <= 12; $m++) $months[$m] = 'Tháng ' . $m;
$years = range(now()->year - 1, now()->year + 1);

$totalPresent  = collect($summary)->sum('present');
$totalLate     = collect($summary)->sum('late');
$totalAbsent   = collect($summary)->sum('absent');
$totalOnLeave  = collect($summary)->sum('on_leave');
$totalWorkHrs  = collect($summary)->sum('work_hours');
$totalOT       = collect($summary)->sum('overtime');
@endphp

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Tổng hợp công tháng</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.attendance.manage') }}">Quản lý chấm công</a></li>
                    <li class="breadcrumb-item active">Tổng hợp</li>
                </ol>
            </div>
        </div>
    </div>
</div>

{{-- Filter + Export --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.attendance.summary') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label mb-1">Tháng</label>
                <select name="month" class="form-select form-select-sm">
                    @foreach($months as $val => $label)
                        <option value="{{ $val }}" @selected($val == $month)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label mb-1">Năm</label>
                <select name="year" class="form-select form-select-sm">
                    @foreach($years as $yr)
                        <option value="{{ $yr }}" @selected($yr == $year)>{{ $yr }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="ri-search-line me-1"></i>Xem
                </button>
            </div>
            <div class="col-md-5 text-end">
                <button type="button" class="btn btn-success btn-sm" onclick="alert('Tính năng xuất Excel đang phát triển.')">
                    <i class="ri-file-excel-2-line me-1"></i>Xuất Excel
                </button>
                <button type="button" class="btn btn-danger btn-sm" onclick="window.print()">
                    <i class="ri-printer-line me-1"></i>In báo cáo
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Summary stats --}}
<div class="row g-3 mb-3">
    <div class="col-lg-2 col-md-4 col-6">
        <div class="card text-center border-0 shadow-sm">
            <div class="card-body py-3">
                <h3 class="text-success mb-1">{{ $totalPresent }}</h3>
                <small class="text-muted">Ngày có mặt</small>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6">
        <div class="card text-center border-0 shadow-sm">
            <div class="card-body py-3">
                <h3 class="text-warning mb-1">{{ $totalLate }}</h3>
                <small class="text-muted">Đi muộn</small>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6">
        <div class="card text-center border-0 shadow-sm">
            <div class="card-body py-3">
                <h3 class="text-danger mb-1">{{ $totalAbsent }}</h3>
                <small class="text-muted">Vắng mặt</small>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6">
        <div class="card text-center border-0 shadow-sm">
            <div class="card-body py-3">
                <h3 class="text-info mb-1">{{ $totalOnLeave }}</h3>
                <small class="text-muted">Nghỉ phép</small>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6">
        <div class="card text-center border-0 shadow-sm">
            <div class="card-body py-3">
                <h3 class="text-primary mb-1">{{ number_format($totalWorkHrs, 1) }}</h3>
                <small class="text-muted">Tổng giờ làm</small>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-4 col-6">
        <div class="card text-center border-0 shadow-sm">
            <div class="card-body py-3">
                <h3 class="text-secondary mb-1">{{ number_format($totalOT, 1) }}</h3>
                <small class="text-muted">Tổng OT (h)</small>
            </div>
        </div>
    </div>
</div>

{{-- Main table --}}
<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">
            <i class="ri-file-list-3-line me-2"></i>
            Bảng tổng hợp công — Tháng {{ $month }}/{{ $year }}
            <span class="badge bg-primary ms-2">{{ count($summary) }} nhân viên</span>
        </h5>
    </div>
    <div class="card-body p-0">
        @if(empty($summary))
            <div class="text-center py-5 text-muted">
                <i class="ri-file-list-3-line" style="font-size:3rem;"></i>
                <p class="mt-2">Không có dữ liệu.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="40">#</th>
                            <th style="min-width:200px;">Nhân viên</th>
                            <th>Phòng ban</th>
                            <th class="text-center">Có mặt</th>
                            <th class="text-center">Đi muộn</th>
                            <th class="text-center">Vắng</th>
                            <th class="text-center">Nghỉ phép</th>
                            <th class="text-center">Giờ làm</th>
                            <th class="text-center">OT (h)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($summary as $idx => $row)
                        <tr>
                            <td class="text-muted small">{{ $idx + 1 }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-xs flex-shrink-0">
                                        <span class="avatar-title rounded-circle bg-primary-subtle text-primary fw-semibold">
                                            {{ strtoupper(mb_substr($row['employee']->full_name, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="fw-medium">{{ $row['employee']->full_name }}</span><br>
                                        <small class="text-muted">{{ $row['employee']->code }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary">
                                    {{ $row['employee']->department?->name ?? '—' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success-subtle text-success fs-12">{{ $row['present'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning-subtle text-warning fs-12">{{ $row['late'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger-subtle text-danger fs-12">{{ $row['absent'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info-subtle text-info fs-12">{{ $row['on_leave'] }}</span>
                            </td>
                            <td class="text-center fw-medium">{{ $row['work_hours'] }}h</td>
                            <td class="text-center">
                                @if($row['overtime'] > 0)
                                    <span class="text-warning fw-medium">{{ $row['overtime'] }}h</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="table-light fw-semibold">
                        <tr>
                            <td colspan="3" class="text-end">Tổng cộng:</td>
                            <td class="text-center text-success">{{ $totalPresent }}</td>
                            <td class="text-center text-warning">{{ $totalLate }}</td>
                            <td class="text-center text-danger">{{ $totalAbsent }}</td>
                            <td class="text-center text-info">{{ $totalOnLeave }}</td>
                            <td class="text-center">{{ number_format($totalWorkHrs, 1) }}h</td>
                            <td class="text-center text-warning">{{ number_format($totalOT, 1) }}h</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
