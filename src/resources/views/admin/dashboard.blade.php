@extends('layouts.admin')
@section('title', 'Dashboard')
@section('nav-dashboard', 'active')

@section('content')

    {{-- Page title --}}
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Dashboard</h4>
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Won Media HRM</a></li>
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    {{-- Welcome --}}
    <div class="row mb-3 pb-1">
        <div class="col-12">
            <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                <div class="flex-grow-1">
                    <h4 class="fs-16 mb-1">Xin chào, {{ Auth::user()->name ?? 'bạn' }}!</h4>
                    <p class="text-muted mb-0">{{ now()->locale('vi')->isoFormat('dddd, DD/MM/YYYY') }} — Chào mừng đến Won Media HRM.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Tổng nhân viên</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                <span class="counter-value" data-target="{{ $stats['employees'] }}">{{ $stats['employees'] }}</span>
                            </h4>
                            <span class="badge bg-success-subtle text-success">Đang hoạt động</span>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-success-subtle rounded fs-3">
                                <i class="ri-team-line text-success"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Phòng ban</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                <span class="counter-value" data-target="{{ $stats['departments'] }}">{{ $stats['departments'] }}</span>
                            </h4>
                            <span class="badge bg-info-subtle text-info">Toàn công ty</span>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-info-subtle rounded fs-3">
                                <i class="ri-building-line text-info"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Nghỉ phép chờ duyệt</p>
                        </div>
                        @if($stats['leave_pending'] > 0)
                        <div class="flex-shrink-0">
                            <h5 class="text-warning fs-14 mb-0">
                                <i class="ri-alert-line fs-13 align-middle"></i> Cần xử lý
                            </h5>
                        </div>
                        @endif
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                <span class="counter-value" data-target="{{ $stats['leave_pending'] }}">{{ $stats['leave_pending'] }}</span>
                            </h4>
                            <span class="badge {{ $stats['leave_pending'] > 0 ? 'bg-warning-subtle text-warning' : 'bg-success-subtle text-success' }}">
                                {{ $stats['leave_pending'] > 0 ? 'Có yêu cầu mới' : 'Không có yêu cầu' }}
                            </span>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-warning-subtle rounded fs-3">
                                <i class="ri-calendar-check-line text-warning"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-animate">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-grow-1 overflow-hidden">
                            <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Tài khoản hệ thống</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-end justify-content-between mt-4">
                        <div>
                            <h4 class="fs-22 fw-semibold ff-secondary mb-4">
                                <span class="counter-value" data-target="{{ $stats['users'] }}">{{ $stats['users'] }}</span>
                            </h4>
                            <span class="badge bg-primary-subtle text-primary">Người dùng</span>
                        </div>
                        <div class="avatar-sm flex-shrink-0">
                            <span class="avatar-title bg-primary-subtle rounded fs-3">
                                <i class="ri-shield-user-line text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main content row --}}
    <div class="row">

        {{-- Quick actions --}}
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Thao tác nhanh</h4>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <a href="#" class="card text-center border shadow-none p-3 text-decoration-none">
                                <div class="avatar-sm mx-auto mb-3">
                                    <span class="avatar-title bg-success-subtle rounded fs-3">
                                        <i class="ri-user-add-line text-success"></i>
                                    </span>
                                </div>
                                <p class="mb-0 text-muted fw-medium">Thêm nhân viên</p>
                            </a>
                        </div>
                        <div class="col-sm-4">
                            <a href="#" class="card text-center border shadow-none p-3 text-decoration-none">
                                <div class="avatar-sm mx-auto mb-3">
                                    <span class="avatar-title bg-warning-subtle rounded fs-3">
                                        <i class="ri-calendar-check-line text-warning"></i>
                                    </span>
                                </div>
                                <p class="mb-0 text-muted fw-medium">Duyệt nghỉ phép</p>
                            </a>
                        </div>
                        <div class="col-sm-4">
                            <a href="#" class="card text-center border shadow-none p-3 text-decoration-none">
                                <div class="avatar-sm mx-auto mb-3">
                                    <span class="avatar-title bg-info-subtle rounded fs-3">
                                        <i class="ri-time-line text-info"></i>
                                    </span>
                                </div>
                                <p class="mb-0 text-muted fw-medium">Chấm công hôm nay</p>
                            </a>
                        </div>
                        <div class="col-sm-4">
                            <a href="#" class="card text-center border shadow-none p-3 text-decoration-none">
                                <div class="avatar-sm mx-auto mb-3">
                                    <span class="avatar-title bg-secondary-subtle rounded fs-3">
                                        <i class="ri-money-dollar-circle-line text-secondary"></i>
                                    </span>
                                </div>
                                <p class="mb-0 text-muted fw-medium">Tính bảng lương</p>
                            </a>
                        </div>
                        <div class="col-sm-4">
                            <a href="#" class="card text-center border shadow-none p-3 text-decoration-none">
                                <div class="avatar-sm mx-auto mb-3">
                                    <span class="avatar-title bg-primary-subtle rounded fs-3">
                                        <i class="ri-bar-chart-line text-primary"></i>
                                    </span>
                                </div>
                                <p class="mb-0 text-muted fw-medium">Xem KPI</p>
                            </a>
                        </div>
                        <div class="col-sm-4">
                            <a href="{{ route('password.change') }}" class="card text-center border shadow-none p-3 text-decoration-none">
                                <div class="avatar-sm mx-auto mb-3">
                                    <span class="avatar-title bg-danger-subtle rounded fs-3">
                                        <i class="ri-lock-password-line text-danger"></i>
                                    </span>
                                </div>
                                <p class="mb-0 text-muted fw-medium">Đổi mật khẩu</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Activity --}}
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Hoạt động gần đây</h4>
                </div>
                <div class="card-body p-0">
                    <div data-simplebar style="max-height: 360px;" class="p-3">

                        @if($stats['users'] === 0 && $stats['employees'] === 0)
                            <div class="text-center py-4">
                                <div class="avatar-md mx-auto mb-3">
                                    <span class="avatar-title bg-light rounded-circle fs-1">
                                        <i class="ri-inbox-line text-muted"></i>
                                    </span>
                                </div>
                                <p class="text-muted mb-0">Chưa có dữ liệu.<br>Hãy thêm nhân viên để bắt đầu.</p>
                            </div>
                        @else
                            <div class="acitivity-timeline">

                                <div class="acitivity-item d-flex">
                                    <div class="flex-shrink-0 avatar-xs acitivity-avatar">
                                        <div class="avatar-title bg-success-subtle text-success rounded-circle">
                                            <i class="ri-check-line"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">Hệ thống sẵn sàng</h6>
                                        <p class="text-muted mb-0 fs-12">Vừa xong</p>
                                    </div>
                                </div>

                                <div class="acitivity-item py-3 d-flex">
                                    <div class="flex-shrink-0 avatar-xs acitivity-avatar">
                                        <div class="avatar-title bg-info-subtle text-info rounded-circle">
                                            <i class="ri-user-line"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">{{ $stats['users'] }} tài khoản đã tạo</h6>
                                        <p class="text-muted mb-0 fs-12">Hệ thống</p>
                                    </div>
                                </div>

                                @if($stats['employees'] > 0)
                                <div class="acitivity-item py-3 d-flex">
                                    <div class="flex-shrink-0 avatar-xs acitivity-avatar">
                                        <div class="avatar-title bg-primary-subtle text-primary rounded-circle">
                                            <i class="ri-team-line"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">{{ $stats['employees'] }} nhân viên đang hoạt động</h6>
                                        <p class="text-muted mb-0 fs-12">Cập nhật gần nhất</p>
                                    </div>
                                </div>
                                @endif

                                @if($stats['leave_pending'] > 0)
                                <div class="acitivity-item py-3 d-flex">
                                    <div class="flex-shrink-0 avatar-xs acitivity-avatar">
                                        <div class="avatar-title bg-warning-subtle text-warning rounded-circle">
                                            <i class="ri-alert-line"></i>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">{{ $stats['leave_pending'] }} đơn nghỉ phép chờ duyệt</h6>
                                        <p class="text-muted mb-0 fs-12">Cần xử lý</p>
                                    </div>
                                </div>
                                @endif

                            </div>
                        @endif

                    </div>
                </div>
            </div>
        </div>

    </div>

@endsection
