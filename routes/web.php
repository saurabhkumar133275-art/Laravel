<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\SprintController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/sprints');

Route::get('/downloads/database-design-er', function () {
    return response()->download(
        public_path('downloads/Sprintboard_Database_Design_ER_Document.docx'),
        'Sprintboard_Database_Design_ER_Document.docx'
    );
})->name('downloads.database-design-er');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:6,1')->name('login.store');

    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:6,1')->name('register.store');

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('throttle:3,1')->name('password.email');

    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->middleware('throttle:6,1')->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [SprintController::class, 'dashboard'])->name('dashboard');
    Route::resource('sprints', SprintController::class);
    Route::get('/reports', [SprintController::class, 'reports'])->name('reports');
    Route::view('/settings', 'settings.index')->name('settings');
});
