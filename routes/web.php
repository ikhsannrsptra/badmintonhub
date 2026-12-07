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
use App\Models\Lapangan;
use Carbon\Carbon;

/*
| PUBLIC
*/

Route::get('/', function () {
    return view('home');
})->name('home');

// API public: ketersediaan lapangan real-time (tanpa login)
Route::get('/api/lapangan-availability', function () {
    $now = Carbon::now('Asia/Jakarta');
    $today = $now->toDateString();
    $currentTime = $now->format('H:i:s');

    $lapangans = Lapangan::where('status', 'Aktif')
        ->with(['bookings' => function ($q) use ($today) {
            $q->where('tanggal', $today)
              ->whereIn('status', ['Pending', 'Terkonfirmasi'])
              ->orderBy('jam_mulai');
        }])
        ->get()
        ->map(function ($lap) use ($currentTime, $today) {
            $bookings = $lap->bookings->map(function ($b) use ($currentTime) {
                $sedangDigunakan = $b->status === 'Terkonfirmasi'
                    && $b->jam_mulai <= $currentTime
                    && $b->jam_selesai > $currentTime;

                return [
                    'id'          => $b->id,
                    'jam_mulai'   => substr($b->jam_mulai, 0, 5),
                    'jam_selesai' => substr($b->jam_selesai, 0, 5),
                    'status'      => $b->status,
                    'sedang_digunakan' => $sedangDigunakan,
                ];
            });

            // Tentukan status lapangan saat ini
            $sedangDigunakan = $bookings->where('sedang_digunakan', true)->count() > 0;
            $adaBookingAktif = $bookings->count() > 0;

            if ($sedangDigunakan) {
                $statusLapangan = 'Sedang Digunakan';
            } elseif ($adaBookingAktif) {
                $statusLapangan = 'Ada Booking';
            } else {
                $statusLapangan = 'Tersedia';
            }

            return [
                'id'             => $lap->id,
                'nama_lapangan'  => $lap->nama_lapangan,
                'tipe'           => $lap->tipe,
                'harga_per_jam'  => $lap->harga_per_jam,
                'kapasitas'      => $lap->kapasitas,
                'fasilitas'      => $lap->fasilitas,
                'gambar'         => $lap->gambar ? asset('storage/' . $lap->gambar) : null,
                'status_realtime'=> $statusLapangan,
                'bookings_today' => $bookings,
            ];
        });

    return response()->json([
        'server_time' => $now->format('H:i:s'),
        'server_date' => $now->format('Y-m-d'),
        'lapangans'   => $lapangans,
    ]);
});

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
| USER (harus login)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/user/dashboard', [BookingController::class, 'dashboardUser'])
        ->name('user.dashboard');

    Route::get('/user/lapangan', [LapanganController::class, 'userIndex'])
        ->name('user.lapangan');

    Route::get('/user/booking/{id}', function ($id) {

        $promo = Promo::where('status', 'Aktif')->first();
        
        $lapangan = \App\Models\Lapangan::findOrFail($id);

        // Ambil semua booking hari ini untuk lapangan ini (Pending & Terkonfirmasi)
        $today = Carbon::now('Asia/Jakarta')->toDateString();
        $bookingsToday = Booking::where('lapangan_id', $id)
            ->where('tanggal', $today)
            ->whereIn('status', ['Pending', 'Terkonfirmasi'])
            ->orderBy('jam_mulai')
            ->get(['jam_mulai', 'jam_selesai', 'status']);

        return view('user.booking.index', compact(
            'id',
            'lapangan',
            'promo',
            'bookingsToday'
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

});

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