<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// One login page for both the admin and the customers
class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // 1. Is it the admin? (users table)
        if (Auth::guard('web')->attempt($credentials)) {
            Auth::guard('customer')->logout();
            $request->session()->regenerate();

            return redirect()->intended(route('bookings.index'));
        }

        // 2. Is it a customer? (customers table)
        if (Auth::guard('customer')->attempt($credentials)) {
            Auth::guard('web')->logout();
            $request->session()->regenerate();

            return redirect()->intended(route('portal.home'));
        }

        return back()->withErrors(['email' => 'Invalid email or password.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        Auth::guard('customer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
