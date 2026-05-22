@extends('layouts.auth')
@section('title', 'Đăng nhập')

@section('form-title')
Chào mừng<br/>trở lại 👋
@endsection

@section('form-sub', 'Đăng nhập để tiếp tục trải nghiệm Won Media')

@section('content')
<form method="POST" action="{{ route('login.post') }}">
  @csrf

  <div class="field-group">
    <label class="field-label" for="email">Email</label>
    <div class="input-wrap">
      <input type="email" id="email" name="email" value="{{ old('email') }}"
             placeholder="ten@wonmedia.com" autocomplete="email" autocomplete="off"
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
             placeholder="••••••••" autocomplete="new-password"
             @class(['is-error' => $errors->has('password')])/>
      <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
        <rect x="3" y="11" width="18" height="11" rx="2"/>
        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
      </svg>
    </div>
    @error('password')<p class="field-error">{{ $message }}</p>@enderror
  </div>

  <div class="row-extra">
    <label class="remember">
      <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}/>
      Ghi nhớ đăng nhập
    </label>
    <a href="{{ route('password.request') }}" class="forgot">Quên mật khẩu?</a>
  </div>

  <button type="submit" class="btn-submit">Đăng nhập</button>

  <div class="divider"><hr/><span>hoặc</span><hr/></div>

  <div class="form-footer">Chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký ngay</a></div>
</form>
@endsection
