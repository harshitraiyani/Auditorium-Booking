<?php

use App\Http\Controllers\AuditoriumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\EventTypeController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\CustomerAuth;
use App\Http\Middleware\CustomerVerified;
use App\Http\Middleware\GuestOnly;
use Illuminate\Support\Facades\Route;

// Public home page: everybody can see the auditoriums without login
Route::get('/', [PortalController::class, 'welcome'])->name('home');

// ---------- One login for admin and customers ----------
Route::middleware(GuestOnly::class)->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [CustomerAuthController::class, 'register']);

    // Forgot / reset password (admin and customers)
    Route::get('/forgot-password', [PasswordResetController::class, 'showForgot'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendLink'])->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
});

// Email verification of customers
Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->middleware('signed')->name('verification.verify');
Route::middleware(CustomerAuth::class)->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'send'])->name('verification.send');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------- Admin pages ----------
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/calendar', [CalendarController::class, 'admin'])->name('calendar');
    Route::resource('customers', CustomerController::class)->except('show');
    Route::resource('auditoriums', AuditoriumController::class)->except('show');
    Route::resource('event-types', EventTypeController::class)
        ->parameters(['event-types' => 'event_type'])
        ->except('show');
    Route::get('/payments/{payment}/receipt', [DocumentController::class, 'adminReceipt'])->name('payments.receipt');
    Route::get('/bookings/{booking}/confirmation', [DocumentController::class, 'adminConfirmation'])->name('bookings.confirmation');
    Route::post('/bookings/{booking}/approve', [BookingController::class, 'approve'])->name('bookings.approve');
    Route::post('/bookings/{booking}/reject', [BookingController::class, 'reject'])->name('bookings.reject');
    Route::resource('bookings', BookingController::class)->except('show');
    Route::resource('payments', PaymentController::class)->except('show');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');
});

// ---------- Customer pages ----------
Route::prefix('portal')->name('portal.')->group(function () {
    Route::redirect('/login', '/login')->name('login');        // old address
    Route::redirect('/register', '/register')->name('register');

    // Open to everybody (no login needed)
    Route::get('/auditoriums', [PortalController::class, 'auditoriums'])->name('auditoriums');
    Route::get('/availability', [PortalController::class, 'availability'])->name('availability');
    Route::get('/calendar', [CalendarController::class, 'publicView'])->name('calendar');

    // Login needed: booking and own data
    Route::middleware(CustomerAuth::class)->group(function () {
        Route::get('/', [PortalController::class, 'home'])->name('home');
        Route::middleware(CustomerVerified::class)->group(function () {
            Route::get('/bookings/create', [PortalController::class, 'create'])->name('bookings.create');
            Route::post('/bookings', [PortalController::class, 'store'])->name('bookings.store');
        });
        Route::post('/bookings/{booking}/cancel', [PortalController::class, 'cancel'])->name('bookings.cancel');
        Route::get('/payments', [PortalController::class, 'payments'])->name('payments');
        Route::get('/payments/{payment}/receipt', [DocumentController::class, 'customerReceipt'])->name('payments.receipt');
        Route::get('/bookings/{booking}/confirmation', [DocumentController::class, 'customerConfirmation'])->name('bookings.confirmation');
        Route::get('/profile', [PortalController::class, 'profile'])->name('profile');
        Route::put('/profile', [PortalController::class, 'updateProfile'])->name('profile.update');
        Route::put('/password', [PortalController::class, 'updatePassword'])->name('password.update.customer');
    });
});
