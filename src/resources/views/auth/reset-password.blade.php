{{-- resources/views/auth/reset-password.blade.php --}}
@extends('layouts.auth')
@section('title', 'Đặt lại mật khẩu')

@section('content')
<h2 class="text-lg font-semibold text-gray-600 text-center mb-6">Đặt lại mật khẩu</h2>

<form method="POST" action="{{ route('password.update') }}">
    @csrf

    {{-- Token ẩn —  bắt buộc để Password broker xác thực --}}
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', request('email')) }}"
            class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                   @error('email') border-red-400 @else border-gray-300 @enderror">
        @error('email')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu mới</label>
        <input type="password" name="password"
            class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                   @error('password') border-red-400 @else border-gray-300 @enderror">
        @error('password')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-1">Xác nhận mật khẩu mới</label>
        <input type="password" name="password_confirmation"
            class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 border-gray-300">
    </div>

    <button type="submit"
        class="w-full bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
        Đặt lại mật khẩu
    </button>
</form>
@endsection