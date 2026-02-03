<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfCustomerUnauthenticated
{
    public function handle(Request $request, Closure $next)
    {
        // Nếu chưa đăng nhập bằng guard customer thì về trang login của customer
        if (!Auth::guard('customer')->check()) {
            return redirect()->route('customer.login');
        }

        return $next($request);
    }
}