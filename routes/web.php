<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FamilyProfileController;
use App\Http\Controllers\ShelterController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

// ---------- Auth ----------
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// ---------- R2: Family Vulnerability Tracking (Affected Citizen) ----------
Route::middleware(['auth', 'role:citizen'])
    ->prefix('profile/family')
    ->name('family.')
    ->group(function () {
        Route::get('/', [FamilyProfileController::class, 'show'])->name('show');
        Route::post('/', [FamilyProfileController::class, 'save'])->name('save');
        Route::delete('/', [FamilyProfileController::class, 'destroy'])->name('destroy');
    });

// ---------- R3: Shelter Booking & Check-in (Affected Citizen) ----------
Route::middleware(['auth', 'role:citizen'])
    ->prefix('shelters')
    ->name('shelters.')
    ->group(function () {
        Route::get('/browse', [ShelterController::class, 'browse'])->name('browse');
        Route::post('/{shelter}/book', [ShelterController::class, 'book'])->name('book');
        Route::get('/status', [ShelterController::class, 'status'])->name('status');
        Route::post('/bookings/{booking}/checkin', [ShelterController::class, 'checkIn'])->name('checkin');
        Route::delete('/bookings/{booking}', [ShelterController::class, 'cancel'])->name('cancel');
    });

// ---------- (Teammates: add your feature routes in your own section below) ----------
