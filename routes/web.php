<?php

use Illuminate\Support\Facades\Route;

// Import Controller untuk kebersihan file
use App\Http\Controllers\{
    ProfileController,
    SmartphoneController,
    CustomerDeviceController,
    DeviceMetricController,
    ServiceTransactionController,
    DashboardController,
    MyDeviceController

};
use App\Http\Controllers\Admin\UserController;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// 1. Rute untuk Semua User (Logged in)
Route::middleware(['auth', 'verified'])->group(function () {
    // Rute Dashboard Utama (Logika pengalihan ada di DashboardController)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Rute Katalog Smartphone (Pindahan dari rute dashboard lama)
    Route::get('/catalog', [SmartphoneController::class, 'index'])->name('catalog');
    Route::get('/smartphone/{id}', [SmartphoneController::class, 'show'])->name('smartphone.detail')->where('id', '[0-9]+');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 2. Rute Khusus ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/smartphone/create', [SmartphoneController::class, 'create'])->name('smartphone.create');
    Route::post('/smartphone', [SmartphoneController::class, 'store'])->name('smartphone.store');
    Route::get('/smartphone/{id}/edit', [SmartphoneController::class, 'edit'])->name('smartphone.edit')->where('id', '[0-9]+');
    Route::put('/smartphone/{id}', [SmartphoneController::class, 'update'])->name('smartphone.update')->where('id', '[0-9]+');
    Route::get('/smartphone/delete-page', [SmartphoneController::class, 'deletePage'])->name('smartphone.deletePage');
    Route::delete('/smartphone/bulk-delete', [SmartphoneController::class, 'bulkDestroy'])->name('smartphone.bulkDestroy');
    
    Route::get('/admin/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::get('/admin/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
    Route::put('/admin/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
    Route::delete('/admin/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});

// 3. Rute Khusus STAFF & ADMIN
Route::middleware(['auth', 'role:admin,staff'])->group(function () {
    // Device Routes
    Route::get('/devices', [CustomerDeviceController::class, 'index'])->name('devices.index');
    Route::get('/devices/create', [CustomerDeviceController::class, 'create'])->name('devices.create');
    Route::post('/devices', [CustomerDeviceController::class, 'store'])->name('devices.store');
    Route::get('/devices/{id}/history', [CustomerDeviceController::class, 'history'])->name('devices.history')->where('id', '[0-9]+');
    
    // Transaction Routes (ID di sini merujuk pada Device ID untuk pembuatan tiket awal)
    Route::get('/devices/{id}/transaction/create', [ServiceTransactionController::class, 'create'])->name('transactions.create')->where('id', '[0-9]+');
    Route::post('/devices/{id}/transaction', [ServiceTransactionController::class, 'store'])->name('transactions.store')->where('id', '[0-9]+');
    
    // Manajemen Tiket Servis Berjalan
    Route::get('/transactions', [ServiceTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [ServiceTransactionController::class, 'show'])->name('transactions.show')->where('id', '[0-9]+');
    Route::put('/transactions/{id}', [ServiceTransactionController::class, 'update'])->name('transactions.update')->where('id', '[0-9]+');
    Route::get('/transactions/{id}/comparison', [ServiceTransactionController::class, 'comparison'])->name('transactions.comparison')->where('id', '[0-9]+');

    // Metric Routes (Sekarang terikat pada ID Transaksi/Tiket, bukan ID Device)
    Route::get('/transactions/{id}/diagnostics/pre', [DeviceMetricController::class, 'create'])->name('metrics.create')->where('id', '[0-9]+');
    Route::post('/transactions/{id}/diagnostics/pre', [DeviceMetricController::class, 'store'])->name('metrics.store')->where('id', '[0-9]+');
    Route::get('/transactions/{id}/diagnostics/post', [DeviceMetricController::class, 'createPost'])->name('metrics.createPost')->where('id', '[0-9]+');
    Route::post('/transactions/{id}/diagnostics/post', [DeviceMetricController::class, 'storePost'])->name('metrics.storePost')->where('id', '[0-9]+');

    // Rute Cetak Nota
    Route::get('/transactions/{id}/invoice', [ServiceTransactionController::class, 'showInvoice'])->name('transactions.invoice')->where('id', '[0-9]+');
});

// 4. Rute Khusus CUSTOMER
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/my-devices', [MyDeviceController::class, 'index'])->name('my-devices.index');
    Route::get('/my-devices/{id}/history', [MyDeviceController::class, 'history'])->name('my-devices.history')->where('id', '[0-9]+');
});

require __DIR__.'/auth.php';