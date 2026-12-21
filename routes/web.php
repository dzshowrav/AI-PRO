<?php

use App\Http\Controllers\Admin\VerificationAdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\VerificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ai-student', [HomeController::class, 'index'])->name('ai-student');
Route::get('/plans', [PlanController::class, 'index'])->name('plans.index');

Route::get('/verify', [VerificationController::class, 'create'])->name('verify.create');
Route::post('/verify', [VerificationController::class, 'store'])->name('verify.store');
Route::get('/verify/status/{reference}', [VerificationController::class, 'show'])->name('verify.show');

Route::post('/newsletter', [NewsletterController::class, 'store'])->name('newsletter.store');

Route::view('/terms', 'legal.terms')->name('terms');
Route::view('/privacy', 'legal.privacy')->name('privacy');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/verifications', [VerificationAdminController::class, 'index'])->name('verifications.index');
    Route::patch('/verifications/{verification}', [VerificationAdminController::class, 'update'])->name('verifications.update');
});
