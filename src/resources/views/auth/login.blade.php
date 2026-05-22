{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.auth')
@section('title', 'Đăng nhập')

@section('content')
<h2 class="text-lg font-semibold text-gray-600 text-center mb-6">Đăng nhập hệ thống</h2>

<form method="POST" action="{{ route('login.post') }}">
    @csrf

    {{-- Email --}}
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" autofocus
            class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                   @error('email') border-red-400 @else border-gray-300 @enderror">
        @error('email')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Password --}}
    <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 mb-1">Mật khẩu</label>
        <input type="password" name="password"
            class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500
                   @error('password') border-red-400 @else border-gray-300 @enderror">
        @error('password')
            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
        @enderror
    </div>

    {{-- Remember + Forgot --}}
    <div class="flex items-center justify-between mb-6">
        <label class="flex items-center text-sm text-gray-600">
            <input type="checkbox" name="remember" class="mr-2"> Nhớ tôi
        </label>
        <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">
            Quên mật khẩu?
        </a>
    </div>

    <button type="submit"
        class="w-full bg-blue-600 text-white py-2 rounded-lg font-medium hover:bg-blue-700 transition">
        Đăng nhập
    </button>
</form>
@endsection