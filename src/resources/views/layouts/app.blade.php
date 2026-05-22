<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  <title>@yield('title', 'Dashboard') — {{ config('app.name') }}</title>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --g1: #1a4d2e; --g2: #2d7a45; --g3: #3fa85e; --g4: #5ec47a;
      --bg: #f0f7f2; --sidebar-w: 240px;
      --white: #fff; --text: #1a2e22; --muted: #6b8f78;
      --border: #e0ede6; --card-shadow: 0 2px 12px rgba(30,80,50,.08);
    }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      display: flex;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
      width: var(--sidebar-w);
      min-height: 100vh;
      background: var(--g1);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0; left: 0; bottom: 0;
      z-index: 100;
    }

    .sidebar-brand {
      padding: 22px 20px 18px;
      display: flex; align-items: center; gap: 10px;
      border-bottom: 1px solid rgba(255,255,255,.08);
    }
    .sidebar-brand-icon {
      width: 34px; height: 34px;
      background: linear-gradient(135deg, var(--g2), var(--g4));
      border-radius: 9px;
      display: flex; align-items: center; justify-content: center;
      flex-shrink: 0;
    }
    .sidebar-brand-name {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.15rem; font-weight: 700;
      color: #fff; letter-spacing: .03em;
    }
    .sidebar-brand-sub {
      font-size: .65rem; color: rgba(255,255,255,.45);
      letter-spacing: .08em; text-transform: uppercase; margin-top: 1px;
    }

    .sidebar-nav {
      flex: 1;
      padding: 14px 0;
      overflow-y: auto;
    }

    .nav-section-label {
      font-size: .6rem; font-weight: 600;
      color: rgba(255,255,255,.3);
      letter-spacing: .12em; text-transform: uppercase;
      padding: 14px 20px 6px;
    }

    .nav-item {
      display: flex; align-items: center; gap: 11px;
      padding: 9px 20px;
      color: rgba(255,255,255,.65);
      font-size: .82rem; font-weight: 400;
      text-decoration: none;
      border-radius: 0;
      transition: background .15s, color .15s;
      cursor: pointer;
      position: relative;
    }
    .nav-item:hover {
      background: rgba(255,255,255,.06);
      color: rgba(255,255,255,.9);
    }
    .nav-item.active {
      background: rgba(255,255,255,.1);
      color: #fff;
      font-weight: 500;
    }
    .nav-item.active::before {
      content: '';
      position: absolute; left: 0; top: 4px; bottom: 4px;
      width: 3px; background: var(--g4); border-radius: 0 2px 2px 0;
    }
    .nav-item.disabled {
      opacity: .4; cursor: not-allowed; pointer-events: none;
    }
    .nav-icon { width: 16px; height: 16px; flex-shrink: 0; }
    .nav-badge {
      margin-left: auto;
      background: var(--g3); color: #fff;
      font-size: .62rem; font-weight: 600;
      padding: 1px 6px; border-radius: 20px;
    }

    .sidebar-footer {
      padding: 14px 20px;
      border-top: 1px solid rgba(255,255,255,.08);
    }
    .sidebar-user {
      display: flex; align-items: center; gap: 10px;
    }
    .sidebar-avatar {
      width: 32px; height: 32px; border-radius: 50%;
      background: linear-gradient(135deg, var(--g2), var(--g4));
      display: flex; align-items: center; justify-content: center;
      font-size: .75rem; font-weight: 600; color: #fff;
      flex-shrink: 0;
    }
    .sidebar-user-info { flex: 1; min-width: 0; }
    .sidebar-user-name {
      font-size: .78rem; font-weight: 500; color: #fff;
      white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .sidebar-user-role {
      font-size: .65rem; color: rgba(255,255,255,.4);
      text-transform: capitalize;
    }

    /* ===== MAIN ===== */
    .main {
      margin-left: var(--sidebar-w);
      flex: 1;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    /* ===== TOPBAR ===== */
    .topbar {
      background: var(--white);
      border-bottom: 1px solid var(--border);
      padding: 0 28px;
      height: 60px;
      display: flex; align-items: center; justify-content: space-between;
      position: sticky; top: 0; z-index: 50;
    }
    .topbar-title {
      font-size: 1rem; font-weight: 600; color: var(--g1);
    }
    .topbar-right { display: flex; align-items: center; gap: 14px; }

    .topbar-btn {
      display: flex; align-items: center; gap: 6px;
      padding: 7px 14px;
      border-radius: 8px;
      font-family: 'DM Sans', sans-serif;
      font-size: .8rem; font-weight: 500;
      cursor: pointer; border: none; transition: .15s;
    }
    .topbar-btn-ghost {
      background: transparent; color: var(--muted);
    }
    .topbar-btn-ghost:hover { background: var(--bg); color: var(--g1); }
    .topbar-btn-danger {
      background: transparent; color: #c0392b;
    }
    .topbar-btn-danger:hover { background: rgba(192,57,43,.08); }
    .topbar-btn-admin {
      background: rgba(26,77,46,.08); color: var(--g1);
      border: 1px solid rgba(26,77,46,.15);
    }
    .topbar-btn-admin:hover { background: var(--g1); color: #fff; }

    /* ===== CONTENT ===== */
    .content {
      flex: 1;
      padding: 28px;
    }

    /* ===== SHARED COMPONENTS ===== */
    .page-header {
      margin-bottom: 24px;
    }
    .page-title {
      font-family: 'Cormorant Garamond', serif;
      font-size: 1.7rem; font-weight: 700; color: var(--g1);
      line-height: 1.1;
    }
    .page-sub { font-size: .82rem; color: var(--muted); margin-top: 3px; }

    .card {
      background: var(--white);
      border-radius: 14px;
      box-shadow: var(--card-shadow);
      border: 1px solid var(--border);
      padding: 20px 22px;
    }

    @yield('styles')
  </style>
</head>
<body>

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-brand">
      <div class="sidebar-brand-icon" style="background:rgba(255,255,255,.1);border:1.5px solid rgba(229,57,53,.6);">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
          <polyline points="4,13 9,19 20,7" stroke="#e53935" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </div>
      <div>
        <div class="sidebar-brand-name">Won Media</div>
        <div class="sidebar-brand-sub">HRM System</div>
      </div>
    </div>

    <nav class="sidebar-nav">
      <div class="nav-section-label">Tổng quan</div>

      <a href="{{ route('dashboard') }}" class="nav-item @yield('nav-active-dashboard', '') ">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
          <rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/>
          <rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>
        </svg>
        Dashboard
      </a>

      <div class="nav-section-label">Nhân sự</div>

      <a href="#" class="nav-item disabled">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        Nhân viên
      </a>

      <a href="#" class="nav-item disabled">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
          <path d="M3 21V7l9-4 9 4v14"/><path d="M9 21V11h6v10"/>
          <path d="M3 7h18"/>
        </svg>
        Phòng ban
      </a>

      <a href="#" class="nav-item disabled">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
          <circle cx="12" cy="8" r="4"/>
          <path d="M6 20v-2a6 6 0 0 1 12 0v2"/>
        </svg>
        Vị trí / Chức danh
      </a>

      <div class="nav-section-label">Vận hành</div>

      <a href="#" class="nav-item disabled">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
          <circle cx="12" cy="12" r="10"/>
          <polyline points="12 6 12 12 16 14"/>
        </svg>
        Chấm công
      </a>

      <a href="#" class="nav-item disabled">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
          <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
          <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
        Nghỉ phép
      </a>

      <a href="#" class="nav-item disabled">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
          <line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
        </svg>
        Bảng lương
      </a>

      <a href="#" class="nav-item disabled">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
          <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/>
          <line x1="6" y1="20" x2="6" y2="14"/>
        </svg>
        KPI
      </a>

      <a href="#" class="nav-item disabled">
        <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
          <rect x="2" y="7" width="20" height="14" rx="2"/>
          <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
        </svg>
        Tuyển dụng
      </a>
    </nav>

    <div class="sidebar-footer">
      <div class="sidebar-user">
        <div class="sidebar-avatar">
          {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
        </div>
        <div class="sidebar-user-info">
          <div class="sidebar-user-name">{{ Auth::user()->name ?? 'User' }}</div>
          <div class="sidebar-user-role">{{ Auth::user()->role ?? 'employee' }}</div>
        </div>
      </div>
    </div>
  </aside>

  <!-- MAIN -->
  <div class="main">

    <!-- TOPBAR -->
    <header class="topbar">
      <span class="topbar-title">@yield('topbar-title', 'Dashboard')</span>
      <div class="topbar-right">

        @yield('topbar-actions')

        @if(Auth::user()->isManagerOrAbove())
        <a href="{{ route('admin.dashboard') }}" class="topbar-btn topbar-btn-admin">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
          </svg>
          Admin Panel
        </a>
        @endif

        <form method="POST" action="{{ route('logout') }}" style="display:inline">
          @csrf
          <button type="submit" class="topbar-btn topbar-btn-danger">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
              <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            Đăng xuất
          </button>
        </form>

      </div>
    </header>

    <!-- CONTENT -->
    <main class="content">
      @yield('content')
    </main>

  </div>

</body>
</html>
