<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PublicLeadController;
use Illuminate\Support\Facades\Route;

// Portal Customer (Hanya untuk pengunjung belum login; petugas yang login dialihkan ke dashboard)
Route::middleware('staff.public_guard')->group(function () {
    Route::get('/', [PublicLeadController::class, 'index'])->name('public.home');
    Route::post('/pengajuan', [PublicLeadController::class, 'store'])->name('public.store');
    Route::get('/cek-status', [PublicLeadController::class, 'track'])->name('public.track');
});

// Autentikasi Staff (AO & Branch Supervisor)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard Operasional Internal (AO & Supervisor)
Route::middleware('auth')->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('index');
    Route::get('/export-csv', [DashboardController::class, 'exportCsv'])->name('export.csv');
    Route::post('/applications/{application}/follow-up', [DashboardController::class, 'storeFollowUp'])->name('followup.store');
    Route::post('/applications/{application}/survey', [DashboardController::class, 'storeSurvey'])->name('survey.store');
    Route::post('/applications/{application}/documents', [DashboardController::class, 'storeDocument'])->name('documents.store');
    Route::patch('/documents/{document}/verify', [DashboardController::class, 'verifyDocument'])->name('documents.verify');
    Route::get('/documents/{document}/download', [DashboardController::class, 'downloadDocument'])->name('documents.download');
    Route::post('/applications/{application}/status', [DashboardController::class, 'updateStatus'])->name('status.update');
    Route::post('/applications/{application}/payments', [DashboardController::class, 'storePayment'])->name('payments.store');
    Route::post('/applications/{application}/assign-ao', [DashboardController::class, 'assignAo'])->name('assign-ao');
    Route::post('/staff', [DashboardController::class, 'storeStaff'])->name('staff.store');
    Route::patch('/staff/{staff}', [DashboardController::class, 'updateStaff'])->name('staff.update');
    Route::patch('/staff/{staff}/reset-password', [DashboardController::class, 'resetStaffPassword'])->name('staff.reset-password');
});
