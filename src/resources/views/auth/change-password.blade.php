@extends('layouts.auth')
@section('title', 'Đổi mật khẩu')

@section('form-title')
Đổi mật khẩu
@endsection

@section('form-sub', 'Cập nhật mật khẩu mới cho tài khoản của bạn')

@section('content')
<form method="POST" action="{{ route('password.change.post') }}">
  @csrf

  <div class="field-group">
    <label class="field-label" for="current_password">Mật khẩu hiện tại</label>
    <div class="input-wrap">
      <input type="password" id="current_password" name="current_password"
             placeholder="••••••••" autocomplete="current-password"
             @class(['is-error' => $errors->has('current_password')])/>
      <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <rect x="3" y="11" width="18" height="11" rx="2"/>
        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
      </svg>
    </div>
    @error('current_password')<p class="field-error">{{ $message }}</p>@enderror
  </div>

  <div class="field-group">
    <label class="field-label" for="password">Mật khẩu mới</label>
    <div class="input-wrap">
      <input type="password" id="password" name="password"
             placeholder="••••••••" autocomplete="new-password"
             @class(['is-error' => $errors->has('password')])/>
      <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <rect x="3" y="11" width="18" height="11" rx="2"/>
        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
      </svg>
    </div>
    @error('password')<p class="field-error">{{ $message }}</p>@enderror
  </div>

  <div class="field-group">
    <label class="field-label" for="password_confirmation">Xác nhận mật khẩu mới</label>
    <div class="input-wrap">
      <input type="password" id="password_confirmation" name="password_confirmation"
             placeholder="••••••••" autocomplete="new-password"/>
      <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <rect x="3" y="11" width="18" height="11" rx="2"/>
        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
      </svg>
    </div>
  </div>

  <button type="submit" class="btn-submit">Cập nhật mật khẩu</button>
</form>
@endsection
