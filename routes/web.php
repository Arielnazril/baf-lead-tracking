<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicLeadController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicLeadController::class, 'index'])->name('public.home');
Route::post('/pengajuan', [PublicLeadController::class, 'store'])->name('public.store');
Route::get('/cek-status', [PublicLeadController::class, 'track'])->name('public.track');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::post('/applications/{application}/follow-up', [DashboardController::class, 'storeFollowUp'])->name('followup.store');
    Route::post('/applications/{application}/documents', [DashboardController::class, 'storeDocument'])->name('documents.store');
    Route::get('/documents/{document}/download', [DashboardController::class, 'downloadDocument'])->name('documents.download');
    Route::post('/applications/{application}/status', [DashboardController::class, 'updateStatus'])->name('status.update');
    Route::post('/applications/{application}/assign-ao', [DashboardController::class, 'assignAo'])->name('assign-ao');
});
