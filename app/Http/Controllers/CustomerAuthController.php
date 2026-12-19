<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

// Customer registration (login and logout are in AuthController)
class CustomerAuthController extends Controller
{
    public function showRegister()
    {
        return view('portal.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|max:255|unique:customers,email',
            'phone'    => 'required|digits_between:10,15',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $customer = Customer::create($data);

        try {
            $customer->sendEmailVerificationNotification();
        } catch (\Throwable $e) {
            Log::warning('Email could not be sent: ' . $e->getMessage());
        }

        Auth::guard('customer')->login($customer);
        $request->session()->regenerate();

        return redirect()->intended(route('portal.home'))->with('success', 'Your account has been created.');
    }
}
