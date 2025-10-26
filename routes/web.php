<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

// Route to the homepage (welcome page)
Route::get('/', function () {
    return view('welcome');
});

// Authentication Routes (Login & Register)
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register']);

// Password Reset Routes
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset']);

// Middleware to ensure only authenticated users can access the dashboard
Route::middleware('auth')->group(function () {
    // Dashboard Route (Only accessible by logged-in users)
    Route::get('/dashboard', function() {
        return view('dashboard');
    })->name('dashboard');

    // Reservation Routes (View reservations and create new reservations)
    Route::resource('reservations', ReservationController::class);

    // Payment Routes (e.g., after a reservation is made)
    Route::get('/payment/{reservation}', [PaymentController::class, 'showPaymentPage'])->name('payment.page');
    Route::post('/payment/checkout/{reservation}', [PaymentController::class, 'processPayment'])->name('payment.checkout');

    // Success or Failure after Payment
    Route::get('/payment/success', [PaymentController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('/payment/failed', [PaymentController::class, 'paymentFailed'])->name('payment.failed');
    
    // Logout Route (Handles logging out of the admin or user)
    Route::post('logout', function () {
        Auth::logout();
        return redirect()->route('login');
    })->name('logout');
});

// Home Route for Users (Optional)
Route::get('/home', function () {
    return view('home'); // This can be your dashboard or home page
})->name('home');
