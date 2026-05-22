@extends('layouts.app')
@section('title', 'Dashboard')
@section('topbar-title', 'Tổng quan')
@section('nav-active-dashboard', 'active')

@section('styles')
<style>
  /* Stats grid */
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-bottom: 24px;
  }

  .stat-card {
    background: var(--white);
    border-radius: 14px;
    padding: 20px 22px;
    border: 1px solid var(--border);
    box-shadow: var(--card-shadow);
    display: flex; align-items: flex-start; gap: 14px;
    transition: transform .15s, box-shadow .15s;
  }
  .stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 24px rgba(30,80,50,.12);
  }

  .stat-icon {
    width: 44px; height: 44px; border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }
  .stat-icon-green   { background: rgba(63,168,94,.12); color: var(--g3); }
  .stat-icon-teal    { background: rgba(45,122,69,.1);  color: var(--g2); }
  .stat-icon-blue    { background: rgba(52,152,219,.1); color: #2980b9;   }
  .stat-icon-orange  { background: rgba(230,126,34,.1); color: #d35400;   }

  .stat-body { flex: 1; min-width: 0; }
  .stat-label {
    font-size: .72rem; font-weight: 500;
    color: var(--muted); text-transform: uppercase; letter-spacing: .06em;
    margin-bottom: 4px;
  }
  .stat-value {
    font-size: 1.7rem; font-weight: 700; color: var(--g1); line-height: 1;
    font-family: 'Cormorant Garamond', serif;
  }
  .stat-note {
    font-size: .72rem; color: var(--muted); margin-top: 5px;
  }
  .stat-note-up   { color: #27ae60; }
  .stat-note-warn { color: #e67e22; }

  /* Main grid */
  .main-grid {
    display: grid;
    grid-template-columns: 1fr 340px;
    gap: 20px;
  }

  /* Section header */
  .section-header {
    display: flex; align-items: center; justify-content: space-between;
    margin-bottom: 16px;
  }
  .section-title {
    font-size: .9rem; font-weight: 600; color: var(--g1);
  }
  .section-link {
    font-size: .75rem; color: var(--g3); text-decoration: none; font-weight: 500;
  }
  .section-link:hover { color: var(--g1); }

  /* Quick actions */
  .quick-actions {
    display: grid; grid-template-columns: 1fr 1fr; gap: 10px;
  }
  .qa-btn {
    display: flex; align-items: center; gap: 10px;
    padding: 13px 15px;
    background: var(--bg);
    border: 1px solid var(--border);
    border-radius: 10px;
    text-decoration: none;
    color: var(--text);
    font-size: .8rem; font-weight: 500;
    transition: .15s; cursor: pointer;
  }
  .qa-btn:hover {
    background: rgba(63,168,94,.1);
    border-color: rgba(63,168,94,.3);
    color: var(--g1);
  }
  .qa-icon {
    width: 32px; height: 32px; border-radius: 8px;
    background: rgba(63,168,94,.12); color: var(--g3);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
  }

  /* Activity list */
  .activity-list { list-style: none; }
  .activity-item {
    display: flex; align-items: flex-start; gap: 12px;
    padding: 11px 0;
    border-bottom: 1px solid var(--border);
  }
  .activity-item:last-child { border-bottom: none; }
  .activity-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: var(--g3); margin-top: 5px; flex-shrink: 0;
  }
  .activity-dot-warn { background: #e67e22; }
  .activity-dot-info { background: #3498db; }
  .activity-text { font-size: .8rem; color: var(--text); line-height: 1.4; }
  .activity-time { font-size: .72rem; color: var(--muted); margin-top: 2px; }

  /* Empty state */
  .empty-state {
    text-align: center; padding: 32px 20px;
    color: var(--muted); font-size: .82rem;
  }
  .empty-state svg { opacity: .3; margin-bottom: 10px; }

  /* Welcome banner */
  .welcome-banner {
    background: linear-gradient(135deg, var(--g1) 0%, var(--g2) 100%);
    border-radius: 16px;
    padding: 24px 28px;
    margin-bottom: 24px;
    display: flex; align-items: center; justify-content: space-between;
    overflow: hidden; position: relative;
  }
  .welcome-banner::after {
    content: '';
    position: absolute; right: -30px; top: -30px;
    width: 160px; height: 160px;
    background: rgba(255,255,255,.05);
    border-radius: 50%;
  }
  .welcome-text h2 {
    font-family: 'Cormorant Garamond', serif;
    font-size: 1.4rem; font-weight: 700; color: #fff;
    margin-bottom: 4px;
  }
  .welcome-text p { font-size: .82rem; color: rgba(255,255,255,.65); }
  .welcome-badge {
    background: rgba(255,255,255,.12);
    border: 1px solid rgba(255,255,255,.2);
    color: rgba(255,255,255,.8);
    font-size: .72rem; font-weight: 500;
    padding: 5px 12px; border-radius: 20px;
    white-space: nowrap;
  }
</style>
@endsection

@section('content')

  <!-- Welcome banner -->
  <div class="welcome-banner">
    <div class="welcome-text">
      <h2>Xin chào, {{ Auth::user()->name ?? 'bạn' }}! 👋</h2>
      <p>{{ now()->format('l, d/m/Y') }} — Chào mừng đến Won Media HRM</p>
    </div>
    <div class="welcome-badge">
      {{ ucfirst(str_replace('_', ' ', Auth::user()->role ?? 'employee')) }}
    </div>
  </div>

  <!-- Stats -->
  <div class="stats-grid">

    <div class="stat-card">
      <div class="stat-icon stat-icon-green">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
          <circle cx="9" cy="7" r="4"/>
          <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
      </div>
      <div class="stat-body">
        <div class="stat-label">Tổng nhân viên</div>
        <div class="stat-value">{{ $stats['employees'] }}</div>
        <div class="stat-note">Đang hoạt động</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon stat-icon-teal">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <path d="M3 21V7l9-4 9 4v14"/><path d="M9 21V11h6v10"/>
        </svg>
      </div>
      <div class="stat-body">
        <div class="stat-label">Phòng ban</div>
        <div class="stat-value">{{ $stats['departments'] }}</div>
        <div class="stat-note">Toàn công ty</div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon stat-icon-orange">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/>
          <line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
        </svg>
      </div>
      <div class="stat-body">
        <div class="stat-label">Nghỉ phép chờ duyệt</div>
        <div class="stat-value">{{ $stats['leave_pending'] }}</div>
        <div class="stat-note @if($stats['leave_pending'] > 0) stat-note-warn @endif">
          {{ $stats['leave_pending'] > 0 ? 'Cần xem xét' : 'Không có yêu cầu' }}
        </div>
      </div>
    </div>

    <div class="stat-card">
      <div class="stat-icon stat-icon-blue">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
          <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
          <circle cx="12" cy="7" r="4"/>
        </svg>
      </div>
      <div class="stat-body">
        <div class="stat-label">Tài khoản hệ thống</div>
        <div class="stat-value">{{ $stats['users'] }}</div>
        <div class="stat-note">Người dùng</div>
      </div>
    </div>

  </div>

  <!-- Main grid -->
  <div class="main-grid">

    <!-- Quick actions -->
    <div class="card">
      <div class="section-header">
        <div class="section-title">Thao tác nhanh</div>
      </div>
      <div class="quick-actions">
        <a href="#" class="qa-btn">
          <div class="qa-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
              <circle cx="8.5" cy="7" r="4"/>
              <line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/>
            </svg>
          </div>
          Thêm nhân viên
        </a>
        <a href="#" class="qa-btn">
          <div class="qa-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="4" width="18" height="18" rx="2"/>
              <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
              <line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
          </div>
          Duyệt nghỉ phép
        </a>
        <a href="#" class="qa-btn">
          <div class="qa-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"/>
              <polyline points="12 6 12 12 16 14"/>
            </svg>
          </div>
          Chấm công hôm nay
        </a>
        <a href="#" class="qa-btn">
          <div class="qa-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="12" y1="1" x2="12" y2="23"/>
              <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
            </svg>
          </div>
          Tính bảng lương
        </a>
        <a href="{{ route('password.change') }}" class="qa-btn">
          <div class="qa-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <rect x="3" y="11" width="18" height="11" rx="2"/>
              <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
          </div>
          Đổi mật khẩu
        </a>
        <a href="#" class="qa-btn">
          <div class="qa-icon">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <line x1="18" y1="20" x2="18" y2="10"/>
              <line x1="12" y1="20" x2="12" y2="4"/>
              <line x1="6" y1="20" x2="6" y2="14"/>
            </svg>
          </div>
          Xem báo cáo KPI
        </a>
      </div>
    </div>

    <!-- Activity -->
    <div class="card">
      <div class="section-header">
        <div class="section-title">Hoạt động gần đây</div>
      </div>

      @if($stats['users'] === 0 && $stats['employees'] === 0)
        <div class="empty-state">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" display="block" style="margin:0 auto 10px">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
          </svg>
          Chưa có dữ liệu.<br/>Hãy thêm nhân viên để bắt đầu.
        </div>
      @else
        <ul class="activity-list">
          <li class="activity-item">
            <div class="activity-dot"></div>
            <div>
              <div class="activity-text">Hệ thống đã sẵn sàng hoạt động</div>
              <div class="activity-time">Vừa xong</div>
            </div>
          </li>
          <li class="activity-item">
            <div class="activity-dot activity-dot-info"></div>
            <div>
              <div class="activity-text">{{ $stats['users'] }} tài khoản đã được tạo</div>
              <div class="activity-time">Hệ thống</div>
            </div>
          </li>
          @if($stats['leave_pending'] > 0)
          <li class="activity-item">
            <div class="activity-dot activity-dot-warn"></div>
            <div>
              <div class="activity-text">{{ $stats['leave_pending'] }} đơn nghỉ phép chờ duyệt</div>
              <div class="activity-time">Cần xử lý</div>
            </div>
          </li>
          @endif
        </ul>
      @endif
    </div>

  </div>

@endsection
