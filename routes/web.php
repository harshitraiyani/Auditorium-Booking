<?php

use App\Http\Controllers\AuditoriumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EventTypeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ReportController;
use App\Http\Middleware\CustomerAuth;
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
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------- Admin pages ----------
Route::middleware('auth')->group(function () {
    Route::resource('customers', CustomerController::class)->except('show');
    Route::resource('auditoriums', AuditoriumController::class)->except('show');
    Route::resource('event-types', EventTypeController::class)
        ->parameters(['event-types' => 'event_type'])
        ->except('show');
    Route::resource('bookings', BookingController::class)->except('show');
    Route::resource('payments', PaymentController::class)->except('show');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

// ---------- Customer pages ----------
Route::prefix('portal')->name('portal.')->group(function () {
    Route::redirect('/login', '/login')->name('login');        // old address
    Route::redirect('/register', '/register')->name('register');

    // Open to everybody (no login needed)
    Route::get('/auditoriums', [PortalController::class, 'auditoriums'])->name('auditoriums');
    Route::get('/availability', [PortalController::class, 'availability'])->name('availability');

    // Login needed: booking and own data
    Route::middleware(CustomerAuth::class)->group(function () {
        Route::get('/', [PortalController::class, 'home'])->name('home');
        Route::get('/bookings/create', [PortalController::class, 'create'])->name('bookings.create');
        Route::post('/bookings', [PortalController::class, 'store'])->name('bookings.store');
        Route::post('/bookings/{booking}/cancel', [PortalController::class, 'cancel'])->name('bookings.cancel');
        Route::get('/payments', [PortalController::class, 'payments'])->name('payments');
    });
});
