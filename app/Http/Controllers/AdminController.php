<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Booking;
use App\Models\Pembayaran;
use App\Models\Promo;
use App\Models\User;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalLapangan = Lapangan::count();
        $lapanganAktif = Lapangan::where('status', 'Aktif')->count();

        $totalBooking = Booking::count();

        $totalPembayaran = Pembayaran::where('status', 'Verified')
            ->sum('jumlah_bayar');

        $memberAktif = User::where('role', 'user')->count();

        $bookingTerbaru = Booking::with('lapangan')
            ->latest()
            ->take(5)
            ->get();

        // Chart Pendapatan Bulanan
        $bulanLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $pendapatanBulanan = [];

        for ($i = 1; $i <= 12; $i++) {
            $pendapatanBulanan[] = Pembayaran::where('status', 'Verified')
                ->whereMonth('created_at', $i)
                ->whereYear('created_at', date('Y'))
                ->sum('jumlah_bayar');
        }

        // Chart Booking Mingguan
        $hariLabels = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
        $bookingMingguan = [];

        for ($i = 0; $i < 7; $i++) {
            $tanggal = Carbon::now()->startOfWeek()->addDays($i)->format('Y-m-d');

            $bookingMingguan[] = Booking::whereDate('tanggal', $tanggal)->count();
        }

        // Chart Penggunaan Lapangan
        $lapanganData = Lapangan::withCount('bookings')->get();

        $lapanganLabels = $lapanganData->pluck('nama_lapangan')->toArray();
        $lapanganValues = $lapanganData->pluck('bookings_count')->toArray();

        return view('admin.dashboard', compact(
            'totalLapangan',
            'lapanganAktif',
            'totalBooking',
            'totalPembayaran',
            'memberAktif',
            'bookingTerbaru',
            'bulanLabels',
            'pendapatanBulanan',
            'hariLabels',
            'bookingMingguan',
            'lapanganLabels',
            'lapanganValues'
        ));
    }
}