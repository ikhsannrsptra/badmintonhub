<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembayaran::with('booking.lapangan')->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', '%' . $search . '%')
                  ->orWhereHas('booking', function ($booking) use ($search) {
                      $booking->where('nama_customer', 'like', '%' . $search . '%')
                              ->orWhere('kode_booking', 'like', '%' . $search . '%');
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $pembayarans = $query->paginate(6)->withQueryString();

        $totalPending = Pembayaran::where('status', 'Pending')->count();
        $totalVerified = Pembayaran::where('status', 'Verified')->count();
        $totalRejected = Pembayaran::where('status', 'Rejected')->count();

        return view('admin.pembayaran.index', compact(
            'pembayarans',
            'totalPending',
            'totalVerified',
            'totalRejected'
        ));
    }

    public function verifikasi($id)
    {
        $pembayaran = Pembayaran::with('booking')->findOrFail($id);

        $pembayaran->update([
            'status' => 'Verified'
        ]);

        if ($pembayaran->booking) {
            $pembayaran->booking->update([
                'status' => 'Terkonfirmasi'
            ]);
        }

        return redirect()
            ->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil diverifikasi');
    }

    public function tolak($id)
    {
        $pembayaran = Pembayaran::with('booking')->findOrFail($id);

        $pembayaran->update([
            'status' => 'Rejected'
        ]);

        if ($pembayaran->booking) {
            $pembayaran->booking->update([
                'status' => 'Dibatalkan'
            ]);
        }

        return redirect()
            ->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil ditolak');
    }
}