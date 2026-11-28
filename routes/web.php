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
use App\Http\Middleware\CustomerGuest;
use Illuminate\Support\Facades\Route;

// Public home page (links to the customer portal and the admin login)
Route::view('/', 'home')->name('home');

// ---------- Admin ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('customers', CustomerController::class)->except('show');
    Route::resource('auditoriums', AuditoriumController::class)->except('show');
    Route::resource('event-types', EventTypeController::class)
        ->parameters(['event-types' => 'event_type'])
        ->except('show');
    Route::resource('bookings', BookingController::class)->except('show');
    Route::resource('payments', PaymentController::class)->except('show');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});

// ---------- Customer portal ----------
Route::prefix('portal')->name('portal.')->group(function () {
    Route::middleware(CustomerGuest::class)->group(function () {
        Route::get('/login', [CustomerAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [CustomerAuthController::class, 'login']);
        Route::get('/register', [CustomerAuthController::class, 'showRegister'])->name('register');
        Route::post('/register', [CustomerAuthController::class, 'register']);
    });

    Route::middleware(CustomerAuth::class)->group(function () {
        Route::post('/logout', [CustomerAuthController::class, 'logout'])->name('logout');

        Route::get('/', [PortalController::class, 'home'])->name('home');
        Route::get('/auditoriums', [PortalController::class, 'auditoriums'])->name('auditoriums');
        Route::get('/availability', [PortalController::class, 'availability'])->name('availability');
        Route::get('/bookings/create', [PortalController::class, 'create'])->name('bookings.create');
        Route::post('/bookings', [PortalController::class, 'store'])->name('bookings.store');
        Route::post('/bookings/{booking}/cancel', [PortalController::class, 'cancel'])->name('bookings.cancel');
        Route::get('/payments', [PortalController::class, 'payments'])->name('payments');
    });
});
