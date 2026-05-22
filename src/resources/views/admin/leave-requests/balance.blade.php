@extends('layouts.admin')

@section('title', 'Số dư nghỉ phép')
@section('nav-leave', 'show')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Số dư nghỉ phép</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Số dư phép</li>
                </ol>
            </div>
        </div>
    </div>
</div>

@if(!$employee)
<div class="alert alert-warning">
    <i class="ri-alert-line me-2"></i>
    Tài khoản của bạn chưa được liên kết với hồ sơ nhân viên. Vui lòng liên hệ quản trị viên để được hỗ trợ.
</div>
@else

<div class="row mb-3">
    <div class="col-12">
        <div class="alert alert-info alert-dismissible fade show mb-0" role="alert">
            <i class="ri-user-line me-2"></i>
            Số dư nghỉ phép của <strong>{{ $employee->full_name }}</strong> — Năm <strong>{{ now()->year }}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
</div>

@if($balances->isEmpty())
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5 text-muted">
                <i class="ri-calendar-check-line fs-1 d-block mb-3"></i>
                <p>Chưa có thông tin số dư nghỉ phép cho năm {{ now()->year }}.</p>
                <p class="small">Vui lòng liên hệ HR để cập nhật số ngày phép.</p>
            </div>
        </div>
    </div>
</div>
@else
<div class="row">
    @foreach($balances as $balance)
    @php
        $remaining = $balance->total_days + $balance->carried_over - $balance->used_days - $balance->pending_days;
        $total     = $balance->total_days + $balance->carried_over;
        $pct       = $total > 0 ? min(100, round(($balance->used_days / $total) * 100)) : 0;
        $color     = $balance->leaveType->color ?? '#3788d8';

        if ($remaining <= 0) {
            $statusClass = 'danger';
        } elseif ($remaining <= 3) {
            $statusClass = 'warning';
        } else {
            $statusClass = 'success';
        }
    @endphp
    <div class="col-md-6 col-xl-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="flex-shrink-0 me-3">
                        <div class="rounded" style="width:12px;height:48px;background-color:{{ $color }}"></div>
                    </div>
                    <div class="flex-grow-1">
                        <h6 class="card-title mb-0">{{ $balance->leaveType->name ?? '—' }}</h6>
                        <small class="text-muted">
                            {{ $balance->leaveType->is_paid ? 'Có lương' : 'Không lương' }}
                            @if($balance->leaveType->code)
                                · <code>{{ $balance->leaveType->code }}</code>
                            @endif
                        </small>
                    </div>
                    <div class="flex-shrink-0">
                        <span class="badge bg-{{ $statusClass }}-subtle text-{{ $statusClass }} fs-6 px-3 py-2">
                            {{ number_format($remaining, 1) }}
                            <span class="fs-12">ngày còn lại</span>
                        </span>
                    </div>
                </div>

                <div class="progress mb-2" style="height:8px">
                    <div class="progress-bar" role="progressbar"
                         style="width:{{ $pct }}%;background-color:{{ $color }}"
                         aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>

                <div class="row text-center mt-3 g-0">
                    <div class="col border-end">
                        <div class="text-muted small">Tổng phép</div>
                        <div class="fw-semibold">{{ number_format($balance->total_days, 1) }}</div>
                    </div>
                    @if($balance->carried_over > 0)
                    <div class="col border-end">
                        <div class="text-muted small">Chuyển kỳ</div>
                        <div class="fw-semibold text-info">+{{ number_format($balance->carried_over, 1) }}</div>
                    </div>
                    @endif
                    <div class="col border-end">
                        <div class="text-muted small">Đã dùng</div>
                        <div class="fw-semibold text-danger">{{ number_format($balance->used_days, 1) }}</div>
                    </div>
                    <div class="col">
                        <div class="text-muted small">Đang chờ</div>
                        <div class="fw-semibold text-warning">{{ number_format($balance->pending_days, 1) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif

<div class="row mt-2">
    <div class="col-12">
        <div class="d-flex gap-2">
            <a href="{{ route('admin.leave-requests.create') }}" class="btn btn-primary btn-sm">
                <i class="ri-add-line me-1"></i> Nộp đơn xin nghỉ
            </a>
            <a href="{{ route('admin.leave-requests.index') }}" class="btn btn-light btn-sm">
                <i class="ri-list-check me-1"></i> Xem lịch sử đơn
            </a>
        </div>
    </div>
</div>

@endif
@endsection
