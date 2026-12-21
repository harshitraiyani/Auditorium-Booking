<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

// Email verification of customers
class EmailVerificationController extends Controller
{
    public function notice()
    {
        return view('portal.verify');
    }

    public function send(Request $request)
    {
        $customer = Auth::guard('customer')->user();

        if ($customer->hasVerifiedEmail()) {
            return redirect()->route('portal.home');
        }

        try {
            $customer->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            Log::warning('Email could not be sent: ' . $e->getMessage());

            return back()->with('error', 'The email could not be sent. Please check the mail settings (MAIL_...) in the .env file.');
        }

        return back()->with('success', 'A new verification link has been sent to your email.' . $this->logModeNote());
    }

    // While MAIL_MAILER=log the emails are only written into a file, so tell the user where to look
    private function logModeNote(): string
    {
        return in_array(config('mail.default'), ['log', 'array'])
            ? ' (Mail is set to "log": nothing is delivered, open storage/logs/laravel.log to see the email and its link.)'
            : '';
    }

    // Opened from the link in the email (the link is signed, so it cannot be changed)
    public function verify(Request $request, $id, $hash)
    {
        $customer = Customer::findOrFail($id);

        abort_unless(hash_equals(sha1($customer->getEmailForVerification()), (string) $hash), 403);

        if (! $customer->hasVerifiedEmail()) {
            $customer->markEmailAsVerified();
        }

        return redirect()->route(Auth::guard('customer')->check() ? 'portal.home' : 'login')
            ->with('success', 'Your email has been verified.');
    }
}
