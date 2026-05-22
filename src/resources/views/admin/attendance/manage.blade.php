@extends('layouts.admin')

@section('title', 'Quản lý chấm công')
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

$daysInMonth = (int) date('t', mktime(0, 0, 0, $month, 1, $year));
@endphp

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Quản lý chấm công</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Quản lý chấm công</li>
                </ol>
            </div>
        </div>
    </div>
</div>

{{-- Alerts --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="ri-checkbox-circle-line me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="ri-error-warning-line me-2"></i>{{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Filter bar --}}
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.attendance.manage') }}" class="row g-2 align-items-end">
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
            <div class="col-md-3">
                <label class="form-label mb-1">Phòng ban</label>
                <select name="department_id" class="form-select form-select-sm">
                    <option value="">Tất cả phòng ban</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept->id }}" @selected(request('department_id') == $dept->id)>
                            {{ $dept->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary btn-sm w-100">
                    <i class="ri-search-line me-1"></i>Lọc
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Attendance table --}}
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <h5 class="card-title mb-0">
            <i class="ri-group-line me-2"></i>
            Chấm công tháng {{ $month }}/{{ $year }}
            <span class="badge bg-primary ms-2">{{ $employees->count() }} nhân viên</span>
        </h5>
        <a href="{{ route('admin.attendance.summary', ['month' => $month, 'year' => $year]) }}"
           class="btn btn-soft-info btn-sm">
            <i class="ri-bar-chart-2-line me-1"></i>Tổng hợp
        </a>
    </div>
    <div class="card-body p-0">
        @if($employees->isEmpty())
            <div class="text-center py-5 text-muted">
                <i class="ri-group-line" style="font-size:3rem;"></i>
                <p class="mt-2">Không có nhân viên nào.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="min-width:200px;">Nhân viên</th>
                            <th>Phòng ban</th>
                            <th class="text-center">Có mặt</th>
                            <th class="text-center">Đi muộn</th>
                            <th class="text-center">Vắng</th>
                            <th class="text-center">Nghỉ phép</th>
                            <th class="text-center">Giờ làm</th>
                            <th class="text-center">OT (h)</th>
                            <th class="text-center">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $emp)
                        @php
                            $empLogs = $logs->get($emp->id, collect());
                            $present  = $empLogs->whereIn('status', ['present', 'remote'])->count();
                            $late     = $empLogs->where('status', 'late')->count();
                            $absent   = $empLogs->where('status', 'absent')->count();
                            $onLeave  = $empLogs->where('status', 'on_leave')->count();
                            $workHrs  = round($empLogs->sum('work_hours'), 1);
                            $otHrs    = round($empLogs->sum('overtime_hours'), 1);
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-xs flex-shrink-0">
                                        <span class="avatar-title rounded-circle bg-primary-subtle text-primary fw-semibold">
                                            {{ strtoupper(mb_substr($emp->full_name, 0, 1)) }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="fw-medium">{{ $emp->full_name }}</span><br>
                                        <small class="text-muted">{{ $emp->code }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary-subtle text-secondary">
                                    {{ $emp->department?->name ?? '—' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-success-subtle text-success fs-12">{{ $present }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-warning-subtle text-warning fs-12">{{ $late }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-danger-subtle text-danger fs-12">{{ $absent }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info-subtle text-info fs-12">{{ $onLeave }}</span>
                            </td>
                            <td class="text-center fw-medium">{{ $workHrs }}h</td>
                            <td class="text-center">
                                @if($otHrs > 0)
                                    <span class="text-warning fw-medium">{{ $otHrs }}h</span>
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button class="btn btn-soft-primary btn-sm"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#logs-{{ $emp->id }}"
                                        title="Xem chi tiết">
                                    <i class="ri-list-check"></i>
                                </button>
                            </td>
                        </tr>
                        {{-- Collapsible detail rows --}}
                        <tr class="collapse" id="logs-{{ $emp->id }}">
                            <td colspan="9" class="bg-light p-0">
                                @if($empLogs->isEmpty())
                                    <div class="text-center py-3 text-muted small">Chưa có dữ liệu chấm công tháng này.</div>
                                @else
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered mb-0">
                                            <thead>
                                                <tr class="table-secondary">
                                                    <th>Ngày</th>
                                                    <th>Trạng thái</th>
                                                    <th>Check-in</th>
                                                    <th>Check-out</th>
                                                    <th>Giờ làm</th>
                                                    <th>OT</th>
                                                    <th>Ghi chú</th>
                                                    <th>Sửa</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($empLogs->sortBy('date') as $log)
                                                @php $sc = $statusConfig[$log->status] ?? ['label' => $log->status, 'class' => 'bg-secondary']; @endphp
                                                <tr>
                                                    <td class="small">{{ \Carbon\Carbon::parse($log->date)->format('d/m') }}</td>
                                                    <td><span class="badge {{ $sc['class'] }} small">{{ $sc['label'] }}</span></td>
                                                    <td class="small">{{ $log->check_in ? \Carbon\Carbon::parse($log->check_in)->format('H:i') : '—' }}</td>
                                                    <td class="small">{{ $log->check_out ? \Carbon\Carbon::parse($log->check_out)->format('H:i') : '—' }}</td>
                                                    <td class="small">{{ $log->work_hours ? $log->work_hours . 'h' : '—' }}</td>
                                                    <td class="small">{{ $log->overtime_hours > 0 ? $log->overtime_hours . 'h' : '—' }}</td>
                                                    <td class="small text-muted">{{ $log->note ?: '—' }}</td>
                                                    <td>
                                                        <button class="btn btn-xs btn-soft-warning"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#editModal-{{ $log->id }}"
                                                                title="Chỉnh sửa">
                                                            <i class="ri-edit-line"></i>
                                                        </button>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- Edit Modals --}}
@foreach($employees as $emp)
    @foreach($logs->get($emp->id, collect()) as $log)
    <div class="modal fade" id="editModal-{{ $log->id }}" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Chỉnh sửa chấm công — {{ $emp->full_name }}
                        <small class="text-muted d-block">{{ \Carbon\Carbon::parse($log->date)->format('d/m/Y') }}</small>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('admin.attendance.manual-edit', $log) }}">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="form-label">Check-in</label>
                                <input type="time" name="check_in" class="form-control"
                                       value="{{ $log->check_in ? substr($log->check_in, 0, 5) : '' }}">
                            </div>
                            <div class="col-6">
                                <label class="form-label">Check-out</label>
                                <input type="time" name="check_out" class="form-control"
                                       value="{{ $log->check_out ? substr($log->check_out, 0, 5) : '' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Trạng thái <span class="text-danger">*</span></label>
                                <select name="status" class="form-select" required>
                                    @foreach($statusConfig as $val => $cfg)
                                        <option value="{{ $val }}" @selected($log->status === $val)>{{ $cfg['label'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Ghi chú</label>
                                <textarea name="note" class="form-control" rows="2" maxlength="255">{{ $log->note }}</textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Hủy</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line me-1"></i>Lưu thay đổi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
@endforeach

@endsection
