<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminReportController;

// 一般ユーザー向け
Route::get('/', [ReportController::class, 'create'])
    ->name('reports.create');

Route::post('/reports', [ReportController::class, 'store'])
    ->name('reports.store');

// 管理者ログイン
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])
        ->name('admin.login');

    Route::post('/admin/login', [AdminAuthController::class, 'login'])
        ->name('admin.login.submit');
});

// ログイン済み管理者向け
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminReportController::class, 'index'])
        ->name('dashboard');

    Route::patch('/reports/{report}', [AdminReportController::class, 'update'])
        ->name('reports.update');

    Route::delete('/reports/{report}', [AdminReportController::class, 'destroy'])
        ->name('reports.destroy');

    Route::post('/logout', [AdminAuthController::class, 'logout'])
        ->name('logout');
});
