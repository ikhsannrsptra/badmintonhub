<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LapanganController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\LaporanController;
use App\Models\Promo;
use App\Models\Booking;
use Carbon\Carbon;

/*
| PUBLIC
*/

Route::get('/', function () {
    return view('home');
})->name('home');

/*
| AUTH
*/

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'loginProses'])
    ->name('login.proses');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [AuthController::class, 'registerProses'])
    ->name('register.proses');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::get('/user/dashboard', [BookingController::class, 'dashboardUser'])
    ->name('user.dashboard');

Route::get('/user/lapangan', [LapanganController::class, 'userIndex'])
    ->name('user.lapangan');

Route::get('/user/booking/{id}', function ($id) {

    $promo = Promo::where('status', 'Aktif')->first();
    
    $lapangan = \App\Models\Lapangan::findOrFail($id);

    $bookings = Booking::where('lapangan_id', $id)
        ->whereIn('status', ['Pending', 'Terkonfirmasi'])
        ->get();

    $bookedSlots = [];

    foreach ($bookings as $booking) {
        $tanggal = Carbon::parse($booking->tanggal)->format('Y-m-d');

        $bookedSlots[$tanggal][] = [
            'jam_mulai'   => substr($booking->jam_mulai, 0, 5),
            'jam_selesai' => substr($booking->jam_selesai, 0, 5),
        ];
    }

    return view('user.booking.index', compact(
        'id',
        'lapangan',
        'promo',
        'bookedSlots'
    ));

})->name('user.booking');

Route::post('/user/booking/store', [BookingController::class, 'storeUser'])
    ->name('user.booking.store');

Route::get('/user/riwayat', [BookingController::class, 'riwayatUser'])
    ->name('user.riwayat');

Route::get('/user/booking/{id}/pdf', [BookingController::class, 'cetakBoardingPass'])
    ->name('user.booking.pdf');

Route::get('/user/profil', [AuthController::class, 'profil'])
    ->name('user.profil');

Route::post('/user/profil/update', [AuthController::class, 'updateProfil'])
    ->name('user.profil.update');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin', [AdminController::class, 'dashboard'])
    ->name('admin.dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN - KELOLA LAPANGAN
|--------------------------------------------------------------------------
*/

Route::get('/admin/lapangan', [LapanganController::class, 'index'])
    ->name('lapangan.index');

Route::post('/admin/lapangan', [LapanganController::class, 'store'])
    ->name('lapangan.store');

Route::get('/admin/lapangan/{id}/edit', [LapanganController::class, 'edit'])
    ->name('lapangan.edit');

Route::put('/admin/lapangan/{id}', [LapanganController::class, 'update'])
    ->name('lapangan.update');

Route::delete('/admin/lapangan/{id}', [LapanganController::class, 'destroy'])
    ->name('lapangan.destroy');

/*
|--------------------------------------------------------------------------
| ADMIN - KELOLA BOOKING
|--------------------------------------------------------------------------
*/

Route::get('/admin/booking', [BookingController::class, 'index'])
    ->name('booking.index');

Route::post('/admin/booking', [BookingController::class, 'store'])
    ->name('booking.store');

Route::put('/admin/booking/{id}/status', [BookingController::class, 'updateStatus'])
    ->name('booking.status');

Route::delete('/admin/booking/{id}', [BookingController::class, 'destroy'])
    ->name('booking.destroy');

/*
|--------------------------------------------------------------------------
| ADMIN - VERIFIKASI PEMBAYARAN
|--------------------------------------------------------------------------
*/

Route::get('/admin/pembayaran', [PembayaranController::class, 'index'])
    ->name('pembayaran.index');

Route::put('/admin/pembayaran/{id}/verifikasi', [PembayaranController::class, 'verifikasi'])
    ->name('pembayaran.verifikasi');

Route::put('/admin/pembayaran/{id}/tolak', [PembayaranController::class, 'tolak'])
    ->name('pembayaran.tolak');

/*
|--------------------------------------------------------------------------
| ADMIN - PROMO & MEMBERSHIP
|--------------------------------------------------------------------------
*/

Route::get('/admin/promo', [PromoController::class, 'index'])
    ->name('promo.index');

Route::post('/admin/promo', [PromoController::class, 'store'])
    ->name('promo.store');

Route::put('/admin/promo/{id}', [PromoController::class, 'update'])
    ->name('promo.update');

Route::delete('/admin/promo/{id}', [PromoController::class, 'destroy'])
    ->name('promo.destroy');

/*
|--------------------------------------------------------------------------
| ADMIN - LAPORAN
|--------------------------------------------------------------------------
*/

Route::get('/admin/laporan', [LaporanController::class, 'index'])
    ->name('laporan.index');

Route::get('/admin/laporan/excel', [LaporanController::class, 'exportExcel'])
    ->name('laporan.excel');

Route::get('/admin/laporan/pdf', [LaporanController::class, 'exportPDF'])
    ->name('laporan.pdf');