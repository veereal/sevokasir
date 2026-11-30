<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController as AdminRoomController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardGrafikController;

Route::get('/api/grafik-ringkasan', [DashboardGrafikController::class, 'summary']);
Route::get('/dashboard-grafik', [DashboardGrafikController::class, 'index'])->name('dashboard.grafik');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/ruangan', [HomeController::class, 'rooms'])->name('rooms.index');
Route::get('/ketersediaan', [AvailabilityController::class, 'index'])->name('availability.index');
Route::get('/ruangan/{room:slug}', [HomeController::class, 'showRoom'])->name('rooms.show');
Route::get('/ruangan/{room:slug}/availability', [HomeController::class, 'availability'])->name('rooms.availability');
Route::view('/panduan', 'public.guide')->name('guide');

Route::middleware('guest')->group(function (): void {
    Route::get('/masuk', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [AuthController::class, 'login'])->middleware('throttle:8,1')->name('login.store');
    Route::get('/daftar', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::post('/keluar', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/ruangan/{room:slug}/ajukan', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/ruangan/{room:slug}/ajukan', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('bookings.store');

    Route::get('/akun/peminjaman', [BookingController::class, 'index'])->name('account.bookings');
    Route::get('/akun/peminjaman/{booking}', [BookingController::class, 'show'])->name('account.bookings.show');
    Route::patch('/akun/peminjaman/{booking}/batal', [BookingController::class, 'cancel'])->name('account.bookings.cancel');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/rooms', [AdminRoomController::class, 'index'])->name('rooms.index');
    Route::get('/rooms/create', [AdminRoomController::class, 'create'])->name('rooms.create');
    Route::post('/rooms', [AdminRoomController::class, 'store'])->name('rooms.store');
    Route::get('/rooms/{room}/edit', [AdminRoomController::class, 'edit'])->name('rooms.edit');
    Route::put('/rooms/{room}', [AdminRoomController::class, 'update'])->name('rooms.update');
    Route::delete('/rooms/{room}', [AdminRoomController::class, 'destroy'])->name('rooms.destroy');

    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
    Route::patch('/bookings/{booking}/status', [AdminBookingController::class, 'updateStatus'])->name('bookings.status');
    Route::get('/bookings/{booking}/attachment/{type}', [AdminBookingController::class, 'attachment'])->name('bookings.attachment');
});