<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;

/*
|--------------------------------------------------------------------------
| Web Routes (Jalur Utama Aplikasi)
|--------------------------------------------------------------------------
*/

// ====================================================
// 1. PUBLIC ROUTES (Bisa diakses SIAPAPUN)
// ====================================================

// Halaman Utama (Welcome) - Menggunakan EventController@index untuk load data event
Route::get('/', [EventController::class, 'index'])->name('welcome');

// Detail Event (Penting untuk tombol "View Details")
Route::get('/events/{id}', [EventController::class, 'show'])->name('events.show');

// Authentication (Hanya untuk Tamu/Guest yang belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'loginProcess']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'registerProcess']);
});

// ====================================================
// 2. PROTECTED ROUTES (HARUS LOGIN DULU)
// ====================================================
Route::middleware('auth')->group(function () {

    // --- A. User Management ---
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Grouping User Controller (Profile, History, Saved, Calendar)
    Route::controller(UserController::class)->group(function () {
        Route::get('/profile', 'profile')->name('user.profile');
        Route::get('/history', 'history')->name('user.history');
        
        // Fitur Calendar
        Route::get('/calendar', 'calendar')->name('user.calendar');

        // Fitur Saved Events (Wishlist)
        Route::get('/saved', 'saved')->name('user.saved');
        Route::get('/saved/remove/{id}', 'removeSaved')->name('user.saved.remove'); // Hapus dari saved
        Route::post('/event/{id}/save', 'toggleSaved')->name('event.toggle-save'); // Tombol Love
    });

    // --- B. Event Management (Create Event) ---
    Route::get('/create-event', [EventController::class, 'create'])->name('events.create');
    Route::post('/store-event', [EventController::class, 'store'])->name('events.store');

    // --- C. Transaction Flow (Beli Tiket) ---
    // 1. Halaman Pilih Tiket
    Route::get('/buy-ticket/{id}', [EventController::class, 'showBuyTicket'])->name('events.buy');
    
    // 2. Halaman Konfirmasi Pembayaran (Payment Page)
    Route::post('/payment-confirmation', [EventController::class, 'showPaymentPage'])->name('events.payment');
    
    // 3. Proses Checkout Akhir (Masuk ke Database & Kurangi Kuota)
    Route::post('/checkout-process', [EventController::class, 'processCheckout'])->name('events.checkout');

});