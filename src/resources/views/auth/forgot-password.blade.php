{{-- resources/views/auth/forgot-password.blade.php --}}
@extends('layouts.auth')
@section('title', 'Quên mật khẩu')

@section('content')
<h2 class="text-lg font-semibold text-gray-600 text-center mb-2">Quên mật khẩu</h2>
<p class="text-sm text-gray-500 text-center mb-6">Nhập email để nhận link đặt lại mật khẩu.</p>

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" autofocus
            class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                   @error('email') border-red-400 @else border-gray-300 @enderror">
        @error('email')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit"
        class="w-full bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
        Gửi link đặt lại mật khẩu
    </button>

    <p class="text-center text-sm text-gray-500 mt-4">
        <a href="{{ route('login') }}" class="text-blue-600 hover:underline">Quay lại đăng nhập</a>
    </p>
</form>
@endsection