<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Pembayaran;
use App\Exports\LaporanExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::with(['lapangan', 'pembayaran'])
            ->where('status', '!=', 'Dibatalkan');

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai)
                  ->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $allBookings = clone $query;
        $allData = $allBookings->get();

        $totalBooking = $allData->count();

        $totalPendapatan = $allData->filter(function ($booking) {
            return $booking->pembayaran &&
                   $booking->pembayaran->status === 'Verified';
        })->sum('total_harga');

        $bookingSelesai = $allData->where('status', 'Terkonfirmasi')->count();

        $bookings = $query->latest()->paginate(10)->withQueryString();

        return view('admin.laporan.index', compact(
            'bookings',
            'totalBooking',
            'totalPendapatan',
            'bookingSelesai'
        ));
    }

    public function exportExcel(Request $request)
    {
        $query = Booking::with(['lapangan', 'pembayaran'])
            ->where('status', '!=', 'Dibatalkan');

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai)
                  ->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $bookings = $query->latest()->get();

        return Excel::download(new LaporanExport($bookings), 'laporan-booking.xlsx');
    }

    public function exportPDF(Request $request)
    {
        $query = Booking::with(['lapangan', 'pembayaran'])
            ->where('status', '!=', 'Dibatalkan');

        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai)
                  ->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        $bookings = $query->latest()->get();

        $pdf = Pdf::loadView('admin.laporan.pdf', compact('bookings'));

        return $pdf->download('laporan-booking.pdf');
    }
}