@extends('layouts.auth')
@section('title', 'Quên mật khẩu')

@section('form-title')
Quên mật khẩu?
@endsection

@section('form-sub', 'Nhập email để nhận link đặt lại mật khẩu')

@section('content')
<form method="POST" action="{{ route('password.email') }}">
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

  <button type="submit" class="btn-submit">Gửi link đặt lại mật khẩu</button>

  <div class="form-footer" style="margin-top:16px;">
    <a href="{{ route('login') }}">← Quay lại đăng nhập</a>
  </div>
</form>
@endsection
