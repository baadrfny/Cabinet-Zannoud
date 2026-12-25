<?php

use App\Http\Controllers\Admin\AdminAppointmentController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;

// Language switcher (FR / AR)
Route::get('/lang/{locale}', [LanguageController::class, 'switch'])->name('lang.switch');

// Public patient side
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/appointments', [AppointmentController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('appointments.store');

// Doctor authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Doctor dashboard (protected by auth)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    // Overview: KPI cards, charts and today's accepted appointments
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Dedicated appointment requests management page
    Route::get('/appointments', [AdminAppointmentController::class, 'index'])->name('appointments.index');
    Route::patch('/appointments/{appointment}/status', [AdminAppointmentController::class, 'updateStatus'])
        ->name('appointments.updateStatus');
    Route::delete('/appointments/{appointment}', [AdminAppointmentController::class, 'destroy'])
        ->name('appointments.destroy');

    // Cabinet settings
    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');
});
