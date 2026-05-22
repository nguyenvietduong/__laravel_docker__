<!doctype html>
<html lang="vi" data-layout="semibox" data-sidebar-visibility="show" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">
<head>
    <meta charset="utf-8"/>
    <title>@yield('title', 'Admin') | Won Media HRM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,400;1,600&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
    <link rel="shortcut icon" href="/admin/assets/images/favicon.ico">
    <link href="/admin/assets/libs/jsvectormap/jsvectormap.min.css" rel="stylesheet" type="text/css"/>
    <link href="/admin/assets/libs/swiper/swiper-bundle.min.css" rel="stylesheet" type="text/css"/>
    <script src="/admin/assets/js/layout.js"></script>
    <link href="/admin/assets/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>
    <link href="/admin/assets/css/icons.min.css" rel="stylesheet" type="text/css"/>
    <link href="/admin/assets/css/app.min.css" rel="stylesheet" type="text/css"/>
    <link href="/admin/assets/css/custom.min.css" rel="stylesheet" type="text/css"/>

    <style>
        :root {
            --wm-g1: #1a4d2e;
            --wm-g2: #2d7a45;
            --wm-g3: #3fa85e;
            --wm-g4: #5ec47a;
            --wm-red: #e53935;
            --wm-red-dark: #b71c1c;
            --wm-bg: #edf7f1;
        }

        body,
        .page-content,
        .main-content,
        .navbar-header,
        .navbar-nav .nav-link,
        .navbar-nav .nav-link span,
        .menu-title span,
        .dropdown-item,
        .form-control,
        input, button, select, textarea {
            font-family: 'DM Sans', sans-serif !important;
        }

        /* ── SIDEBAR ─────────────────────────────────────── */
        .app-menu,
        .navbar-menu {
            background: var(--wm-g1) !important;
            border-right: none !important;
        }

        .app-menu .navbar-brand-box {
            background: var(--wm-g1) !important;
            border-bottom: 1px solid rgba(255,255,255,.08) !important;
        }

        /* Logo brand */
        .wm-logo-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            padding: 4px 0;
        }
        .wm-logo-icon {
            width: 32px; height: 32px;
            background: rgba(255,255,255,.1);
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
            border: 1.5px solid rgba(229,57,53,.6);
        }
        .wm-logo-name {
            font-family: 'Cormorant Garamond', serif !important;
            font-size: 1.15rem;
            font-weight: 700;
            color: #fff;
            letter-spacing: .04em;
            white-space: nowrap;
        }
        .wm-logo-name span {
            color: var(--wm-g4);
        }
        .logo-sm .wm-logo-icon { width: 28px; height: 28px; }

        /* Sidebar nav text */
        .app-menu .navbar-nav .nav-link,
        .app-menu .navbar-nav .nav-link span {
            color: rgba(255,255,255,.72) !important;
            font-size: .82rem;
            font-weight: 400;
            transition: color .2s;
        }
        .app-menu .navbar-nav .nav-link i {
            color: rgba(255,255,255,.5) !important;
            transition: color .2s;
        }
        .app-menu .navbar-nav .nav-link:hover,
        .app-menu .navbar-nav .nav-link:hover span {
            color: #fff !important;
            background: rgba(255,255,255,.07) !important;
        }
        .app-menu .navbar-nav .nav-link:hover i {
            color: var(--wm-g4) !important;
        }
        .app-menu .navbar-nav .nav-link.active,
        .app-menu .navbar-nav .nav-link.active span {
            color: #fff !important;
            background: rgba(63,168,94,.2) !important;
        }
        .app-menu .navbar-nav .nav-link.active i {
            color: var(--wm-g3) !important;
        }

        /* Sub menu (collapse) */
        .app-menu .menu-dropdown .nav-link {
            color: rgba(255,255,255,.58) !important;
            font-size: .79rem;
        }
        .app-menu .menu-dropdown .nav-link:hover {
            color: #fff !important;
        }
        .app-menu .menu-dropdown .nav-link.active {
            color: var(--wm-g4) !important;
        }

        /* Section title */
        .app-menu .menu-title span {
            color: rgba(255,255,255,.32) !important;
            font-size: .65rem !important;
            font-weight: 500;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        /* Sidebar scrollbar thumb */
        #scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,.12); border-radius: 4px; }
        #scrollbar::-webkit-scrollbar { width: 4px; }

        /* ── TOPBAR ───────────────────────────────────────── */
        #page-topbar {
            background: #fff !important;
            border-bottom: 1px solid #e6f2eb !important;
            box-shadow: 0 2px 16px rgba(30,80,50,.06) !important;
        }

        /* Search input */
        .app-search .form-control {
            background: #f4fbf7 !important;
            border: 1.5px solid #d8eede !important;
            color: #1a3d28 !important;
            border-radius: 10px !important;
            font-size: .83rem !important;
        }
        .app-search .form-control:focus {
            border-color: var(--wm-g3) !important;
            box-shadow: 0 0 0 3px rgba(63,168,94,.12) !important;
        }
        .app-search .form-control::placeholder { color: #a8c4b0 !important; }

        /* User avatar */
        .header-profile-user {
            background: linear-gradient(135deg, var(--wm-g2), var(--wm-g4)) !important;
            font-family: 'DM Sans', sans-serif !important;
        }

        .user-name-text {
            color: var(--wm-g1) !important;
            font-weight: 500;
        }
        .user-name-sub-text {
            color: var(--wm-g3) !important;
        }

        /* Hamburger lines */
        .hamburger-icon span {
            background: var(--wm-g2) !important;
        }

        /* ── TOPBAR BRAND BOX (horizontal logo) ─────────── */
        .navbar-brand-box.horizontal-logo {
            background: transparent !important;
        }

        /* ── DROPDOWN ────────────────────────────────────── */
        .dropdown-header {
            font-family: 'Cormorant Garamond', serif !important;
            font-size: 1rem !important;
            font-weight: 700;
            color: var(--wm-g1) !important;
        }
        .dropdown-item:hover {
            background: var(--wm-bg) !important;
            color: var(--wm-g1) !important;
        }

        /* ── FOOTER ──────────────────────────────────────── */
        .footer {
            background: #fff !important;
            border-top: 1px solid #e6f2eb !important;
            font-size: .78rem;
            color: #7a9e87 !important;
        }
        .footer b { color: var(--wm-g2); }

        /* ── PAGE CONTENT ─────────────────────────────────── */
        .page-content {
            background: var(--wm-bg) !important;
        }

        /* ── ALERTS ──────────────────────────────────────── */
        .alert-success {
            background: rgba(63,168,94,.1) !important;
            border-color: rgba(63,168,94,.2) !important;
            color: var(--wm-g1) !important;
        }
        .alert-danger {
            background: rgba(229,57,53,.08) !important;
            border-color: rgba(229,57,53,.18) !important;
            color: #8a1c1c !important;
        }
        .alert-warning {
            background: rgba(220,160,0,.08) !important;
            border-color: rgba(220,160,0,.18) !important;
            color: #7a5800 !important;
        }

        /* ── VERTICAL HOVER BTN ───────────────────────────── */
        #vertical-hover { color: rgba(255,255,255,.4) !important; }
        #vertical-hover:hover { color: #fff !important; }

        /* ── PAGE TITLE style ────────────────────────────── */
        .page-title-box h4 {
            font-family: 'Cormorant Garamond', serif !important;
            font-weight: 700;
            color: var(--wm-g1);
        }
    </style>

    @yield('styles')
</head>

<body>

<div id="layout-wrapper">

    {{-- ======================================================= --}}
    {{-- TOPBAR --}}
    {{-- ======================================================= --}}
    <header id="page-topbar">
        <div class="layout-width">
            <div class="navbar-header">
                <div class="d-flex">
                    <div class="navbar-brand-box horizontal-logo">
                        <a href="{{ route('admin.dashboard') }}" class="logo logo-dark wm-logo-wrap">
                            <span class="logo-sm">
                                <span class="wm-logo-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                        <polyline points="4,13 9,19 20,7" stroke="#e53935" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                            </span>
                            <span class="logo-lg d-flex align-items-center gap-2">
                                <span class="wm-logo-icon">
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                                        <polyline points="4,13 9,19 20,7" stroke="#e53935" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </span>
                                <span class="wm-logo-name">Won <span>Media</span></span>
                            </span>
                        </a>
                    </div>

                    <button type="button" class="btn btn-sm px-3 fs-16 header-item vertical-menu-btn topnav-hamburger" id="topnav-hamburger-icon">
                        <span class="hamburger-icon">
                            <span></span>
                            <span></span>
                            <span></span>
                        </span>
                    </button>

                    <form class="app-search d-none d-md-block">
                        <div class="position-relative">
                            <input type="text" class="form-control" placeholder="Tìm kiếm..." autocomplete="off" id="search-options" value="">
                            <span class="mdi mdi-magnify search-widget-icon"></span>
                            <span class="mdi mdi-close-circle search-widget-icon search-widget-icon-close d-none" id="search-close-options"></span>
                        </div>
                    </form>
                </div>

                <div class="d-flex align-items-center">
                    <div class="dropdown ms-sm-3 header-item topbar-user">
                        <button type="button" class="btn" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="d-flex align-items-center">
                                <span class="rounded-circle header-profile-user d-flex align-items-center justify-content-center text-white fw-semibold" style="width:32px;height:32px;font-size:.85rem;">
                                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                                </span>
                                <span class="text-start ms-xl-2">
                                    <span class="d-none d-xl-inline-block ms-1 fw-medium user-name-text">{{ Auth::user()->name ?? '' }}</span>
                                    <span class="d-none d-xl-block ms-1 fs-12 user-name-sub-text">{{ ucfirst(str_replace('_', ' ', Auth::user()->role ?? 'employee')) }}</span>
                                </span>
                            </span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <h6 class="dropdown-header">Xin chào {{ Auth::user()->name ?? '' }}!</h6>
                            <a class="dropdown-item" href="{{ route('password.change') }}">
                                <i class="mdi mdi-lock text-muted fs-16 align-middle me-1"></i>
                                <span class="align-middle">Đổi mật khẩu</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="mdi mdi-logout text-danger fs-16 align-middle me-1"></i>
                                    <span class="align-middle">Đăng xuất</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    {{-- ======================================================= --}}
    {{-- SIDEBAR --}}
    {{-- ======================================================= --}}
    <div class="app-menu navbar-menu">
        <div class="navbar-brand-box">
            <a href="{{ route('admin.dashboard') }}" class="logo logo-dark wm-logo-wrap">
                <span class="logo-sm">
                    <span class="wm-logo-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                            <polyline points="4,13 9,19 20,7" stroke="#e53935" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </span>
                <span class="logo-lg d-flex align-items-center gap-2">
                    <span class="wm-logo-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                            <polyline points="4,13 9,19 20,7" stroke="#e53935" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="wm-logo-name">Won <span>Media</span></span>
                </span>
            </a>
            <a href="{{ route('admin.dashboard') }}" class="logo logo-light wm-logo-wrap">
                <span class="logo-sm">
                    <span class="wm-logo-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                            <polyline points="4,13 9,19 20,7" stroke="#e53935" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </span>
                <span class="logo-lg d-flex align-items-center gap-2">
                    <span class="wm-logo-icon">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                            <polyline points="4,13 9,19 20,7" stroke="#e53935" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="wm-logo-name">Won <span>Media</span></span>
                </span>
            </a>
            <button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover" id="vertical-hover">
                <i class="ri-record-circle-line"></i>
            </button>
        </div>

        <div id="scrollbar">
            <div class="container-fluid">
                <div id="two-column-menu"></div>
                <ul class="navbar-nav" id="navbar-nav">

                    <li class="menu-title"><span>HRM Menu</span></li>

                    <li class="nav-item">
                        <a class="nav-link menu-link @yield('nav-dashboard')" href="{{ route('admin.dashboard') }}">
                            <i class="ri-dashboard-2-line"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="menu-title"><span>Quản lý nhân sự</span></li>

                    <li class="nav-item">
                        <a class="nav-link menu-link @yield('nav-employees')" href="#sidebarEmployees" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarEmployees">
                            <i class="ri-team-line"></i> <span>Nhân viên</span>
                        </a>
                        <div class="collapse menu-dropdown @yield('nav-employees')" id="sidebarEmployees">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('admin.employees.index') }}" class="nav-link">Danh sách</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.employees.create') }}" class="nav-link">Thêm nhân viên</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link @yield('nav-departments')" href="#sidebarDepartments" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarDepartments">
                            <i class="ri-building-line"></i> <span>Phòng ban</span>
                        </a>
                        <div class="collapse menu-dropdown @yield('nav-departments')" id="sidebarDepartments">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('admin.departments.index') }}" class="nav-link">Danh sách</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.departments.create') }}" class="nav-link">Thêm phòng ban</a>
                                </li>
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link @yield('nav-positions')" href="{{ route('admin.positions.index') }}">
                            <i class="ri-briefcase-line"></i> <span>Vị trí công việc</span>
                        </a>
                    </li>

                    <li class="menu-title"><span>Hoạt động</span></li>

                    <li class="nav-item">
                        <a class="nav-link menu-link @yield('nav-attendance')" href="#sidebarAttendance" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarAttendance">
                            <i class="ri-time-line"></i> <span>Chấm công</span>
                        </a>
                        <div class="collapse menu-dropdown @yield('nav-attendance')" id="sidebarAttendance">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('admin.attendance.index') }}" class="nav-link">Chấm công của tôi</a>
                                </li>
                                @if(Auth::user()->isManagerOrAbove())
                                <li class="nav-item">
                                    <a href="{{ route('admin.attendance.manage') }}" class="nav-link">Quản lý chấm công</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.attendance.summary') }}" class="nav-link">Tổng hợp công</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.work-schedules.index') }}" class="nav-link">Ca làm việc</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.holidays.index') }}" class="nav-link">Ngày nghỉ lễ</a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link menu-link @yield('nav-leave')" href="#sidebarLeave" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLeave">
                            <i class="ri-calendar-check-line"></i> <span>Nghỉ phép</span>
                        </a>
                        <div class="collapse menu-dropdown @yield('nav-leave')" id="sidebarLeave">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('admin.leave-requests.index') }}" class="nav-link">Đơn của tôi</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.leave-requests.create') }}" class="nav-link">Nộp đơn xin nghỉ</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.leave-requests.balance') }}" class="nav-link">Số dư phép</a>
                                </li>
                                @if(Auth::user()->isManagerOrAbove())
                                <li class="nav-item">
                                    <a href="{{ route('admin.leave-requests.pending') }}" class="nav-link">Chờ duyệt</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.leave-types.index') }}" class="nav-link">Loại nghỉ phép</a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </li>

                    <li class="menu-title"><span>Tài chính & Đánh giá</span></li>

                    @if(Auth::user()->isManagerOrAbove())
                    <li class="nav-item">
                        <a class="nav-link menu-link @yield('nav-payroll')" href="#sidebarPayroll" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarPayroll">
                            <i class="ri-money-dollar-circle-line"></i> <span>Bảng lương</span>
                        </a>
                        <div class="collapse menu-dropdown @yield('nav-payroll')" id="sidebarPayroll">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('admin.payroll.index') }}" class="nav-link">Danh sách bảng lương</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @endif

                    <li class="nav-item">
                        <a class="nav-link menu-link @yield('nav-kpi')" href="#sidebarKpi" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarKpi">
                            <i class="ri-bar-chart-line"></i> <span>KPI</span>
                        </a>
                        <div class="collapse menu-dropdown @yield('nav-kpi')" id="sidebarKpi">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('admin.kpi.reviews.index') }}" class="nav-link">Đánh giá KPI</a>
                                </li>
                                @if(Auth::user()->isManagerOrAbove())
                                <li class="nav-item">
                                    <a href="{{ route('admin.kpi.templates.index') }}" class="nav-link">Mẫu đánh giá</a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </li>

                    @if(Auth::user()->isManagerOrAbove())
                    <li class="nav-item">
                        <a class="nav-link menu-link @yield('nav-recruitment')" href="#sidebarRecruitment" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarRecruitment">
                            <i class="ri-user-add-line"></i> <span>Tuyển dụng</span>
                        </a>
                        <div class="collapse menu-dropdown @yield('nav-recruitment')" id="sidebarRecruitment">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('admin.recruitment.jobs.index') }}" class="nav-link">Tin tuyển dụng</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.recruitment.candidates.index') }}" class="nav-link">Ứng viên</a>
                                </li>
                            </ul>
                        </div>
                    </li>
                    @endif

                    <li class="menu-title"><span>Hệ thống</span></li>

                    @if(Auth::user()->isManagerOrAbove())
                    <li class="nav-item">
                        <a class="nav-link menu-link @yield('nav-users')" href="#sidebarUsers" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarUsers">
                            <i class="ri-shield-user-line"></i> <span>Tài khoản & Phân quyền</span>
                        </a>
                        <div class="collapse menu-dropdown @yield('nav-users')" id="sidebarUsers">
                            <ul class="nav nav-sm flex-column">
                                <li class="nav-item">
                                    <a href="{{ route('admin.users.index') }}" class="nav-link">Danh sách tài khoản</a>
                                </li>
                                <li class="nav-item">
                                    <a href="{{ route('admin.users.create') }}" class="nav-link">Tạo tài khoản</a>
                                </li>
                                @if(Auth::user()->isSuperAdmin())
                                <li class="nav-item">
                                    <a href="{{ route('admin.roles.index') }}" class="nav-link">Quản lý Role</a>
                                </li>
                                @endif
                            </ul>
                        </div>
                    </li>
                    @endif

                </ul>
            </div>
        </div>

        <div class="sidebar-background"></div>
    </div>

    <div class="vertical-overlay"></div>

    {{-- ======================================================= --}}
    {{-- MAIN CONTENT --}}
    {{-- ======================================================= --}}
    <div class="main-content">

        <div class="page-content">
            <div class="container-fluid">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="ri-check-line me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="ri-alert-line me-2"></i> {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="ri-error-warning-line me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')

            </div>
        </div>

        <footer class="footer">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <script>document.write(new Date().getFullYear())</script> © Won Media HRM
                    </div>
                    <div class="col-sm-6">
                        <div class="text-sm-end d-none d-sm-block">
                            Design &amp; Develop by <b>Won Media</b>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

</div>

<script src="/admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/admin/assets/libs/simplebar/simplebar.min.js"></script>
<script src="/admin/assets/libs/node-waves/waves.min.js"></script>
<script src="/admin/assets/libs/feather-icons/feather.min.js"></script>
<script src="/admin/assets/js/pages/plugins/lord-icon-2.1.0.js"></script>
<script src="/admin/assets/js/plugins.js"></script>
<script src="/admin/assets/libs/apexcharts/apexcharts.min.js"></script>
<script src="/admin/assets/js/app.js"></script>

@yield('scripts')

</body>
</html>
