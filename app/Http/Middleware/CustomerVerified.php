<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

// If REQUIRE_EMAIL_VERIFICATION=true in .env, only customers with a verified email can book
class CustomerVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $customer = Auth::guard('customer')->user();

        if (config('booking.require_verified_email') && $customer && ! $customer->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->with('info', 'Please verify your email before sending a booking request.');
        }

        return $next($request);
    }
}
