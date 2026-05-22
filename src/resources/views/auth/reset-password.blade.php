@extends('layouts.auth')
@section('title', 'Đặt lại mật khẩu')

@section('form-title')
Đặt lại mật khẩu
@endsection

@section('form-sub', 'Tạo mật khẩu mới cho tài khoản của bạn')

@section('content')
<form method="POST" action="{{ route('password.update') }}">
  @csrf
  <input type="hidden" name="token" value="{{ $token }}"/>

  <div class="field-group">
    <label class="field-label" for="email">Email</label>
    <div class="input-wrap">
      <input type="email" id="email" name="email"
             value="{{ old('email', request('email')) }}"
             placeholder="ten@wonmedia.com" autocomplete="email"
             @class(['is-error' => $errors->has('email')])/>
      <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <rect x="2" y="4" width="20" height="16" rx="3"/>
        <path d="M2 7l10 7 10-7"/>
      </svg>
    </div>
    @error('email')<p class="field-error">{{ $message }}</p>@enderror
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

  <button type="submit" class="btn-submit">Đặt lại mật khẩu</button>

  <div class="form-footer" style="margin-top:16px;">
    <a href="{{ route('login') }}">← Quay lại đăng nhập</a>
  </div>
</form>
@endsection
