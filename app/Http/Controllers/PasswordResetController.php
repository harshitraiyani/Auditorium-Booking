<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

// Forgot / reset password for customers and for the admin
class PasswordResetController extends Controller
{
    public function showForgot()
    {
        return view('auth.forgot');
    }

    public function sendLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        try {
            // Try the customers first, then the admin
            $status = Password::broker('customers')->sendResetLink($request->only('email'));
            if ($status === Password::INVALID_USER) {
                Password::broker('users')->sendResetLink($request->only('email'));
            }
        } catch (\Throwable $e) {
            Log::warning('Email could not be sent: ' . $e->getMessage());
        }

        // The same answer for every email, so nobody can find out who is registered
        $note = in_array(config('mail.default'), ['log', 'array'])
            ? ' (Mail is set to "log": nothing is delivered, open storage/logs/laravel.log to see the email and its link.)'
            : '';

        return back()->with('success', 'If this email is registered, a password reset link has been sent to it.' . $note);
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $credentials = $request->only('email', 'password', 'password_confirmation', 'token');
        $save = function ($user, $password) {
            $user->forceFill(['password' => Hash::make($password)])->setRememberToken(Str::random(60));
            $user->save();
            event(new PasswordReset($user));
        };

        $status = Password::broker('customers')->reset($credentials, $save);
        if ($status !== Password::PASSWORD_RESET) {
            $status = Password::broker('users')->reset($credentials, $save);
        }

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Your password has been changed. Please login.');
        }

        return back()->withErrors(['email' => 'This reset link is not valid or has expired.'])
            ->withInput($request->only('email'));
    }
}
