<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// Allows only logged-in customers (portal pages)
class CustomerAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::guard('customer')->check()) {
            return redirect()->guest(route('login'))
                ->with('info', 'Please login or register to continue.');
        }

        return $next($request);
    }
}
