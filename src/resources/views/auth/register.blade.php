@extends('layouts.auth')
@section('title', 'Đăng ký')

@section('form-title')
Tạo tài khoản mới
@endsection

@section('form-sub', 'Tham gia Won Media ngay hôm nay')

@section('content')
<form method="POST" action="{{ route('register.post') }}">
  @csrf

  <div class="field-group">
    <label class="field-label" for="name">Họ và tên</label>
    <div class="input-wrap">
      <input type="text" id="name" name="name" value="{{ old('name') }}"
             placeholder="Nguyễn Văn A" autocomplete="name" autofocus
             @class(['is-error' => $errors->has('name')])/>
      <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
        <circle cx="12" cy="7" r="4"/>
      </svg>
    </div>
    @error('name')<p class="field-error">{{ $message }}</p>@enderror
  </div>

  <div class="field-group">
    <label class="field-label" for="email">Email</label>
    <div class="input-wrap">
      <input type="email" id="email" name="email" value="{{ old('email') }}"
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
    <label class="field-label" for="password">Mật khẩu</label>
    <div class="input-wrap">
      <input type="password" id="password" name="password"
             placeholder="Tối thiểu 8 ký tự" autocomplete="new-password"
             @class(['is-error' => $errors->has('password')])/>
      <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <rect x="3" y="11" width="18" height="11" rx="2"/>
        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
      </svg>
    </div>
    @error('password')<p class="field-error">{{ $message }}</p>@enderror
  </div>

  <div class="field-group">
    <label class="field-label" for="password_confirmation">Xác nhận mật khẩu</label>
    <div class="input-wrap">
      <input type="password" id="password_confirmation" name="password_confirmation"
             placeholder="Nhập lại mật khẩu" autocomplete="new-password"/>
      <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <rect x="3" y="11" width="18" height="11" rx="2"/>
        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
      </svg>
    </div>
  </div>

  <button type="submit" class="btn-submit">Tạo tài khoản</button>

  <div class="form-footer" style="margin-top:14px;">
    Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a>
  </div>
</form>
@endsection
