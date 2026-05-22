<?php
// app/Http/Middleware/CheckMustChangePassword.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckMustChangePassword
{
    /**
     * Chặn user chưa đổi mật khẩu lần đầu.
     * Cho phép đi qua nếu đang ở route change-password hoặc logout.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (
            Auth::check() &&
            Auth::user()->must_change_password &&
            !$request->routeIs('password.change', 'password.change.post', 'logout')
        ) {
            return redirect()
                ->route('password.change')
                ->with('warning', 'Bạn cần đổi mật khẩu trước khi tiếp tục.');
        }

        return $next($request);
    }
}