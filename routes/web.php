<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DeliveryOrderController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Ubah password sendiri (semua role)
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update')->middleware('throttle:5,1');

    // Semua user yang login boleh melihat daftar
    Route::get('/', [TrackingController::class, 'index'])->name('tracking');

    // Admin & logistik: tambah, ubah, hapus, dan import data DO
    Route::middleware(RoleMiddleware::class . ':admin,logistik')->group(function () {
        Route::resource('do', DeliveryOrderController::class)
            ->parameters(['do' => 'order'])
            ->except(['index', 'show']);

        Route::get('import', [ImportController::class, 'index'])->name('import.index');
        Route::post('import/preview', [ImportController::class, 'preview'])->name('import.preview');
        Route::post('import/apply', [ImportController::class, 'apply'])->name('import.apply');
    });

    // Hanya admin: kelola user
    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    // Admin & finance: isi data invoice
    Route::middleware(RoleMiddleware::class . ':admin,finance')->group(function () {
        Route::get('do/{order}/invoice', [DeliveryOrderController::class, 'invoice'])->name('do.invoice');
        Route::put('do/{order}/invoice', [DeliveryOrderController::class, 'updateInvoice'])->name('do.invoice.update');
    });
});
