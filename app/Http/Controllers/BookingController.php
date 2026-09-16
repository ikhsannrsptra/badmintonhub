<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function index()
    {
        $totalBookings = Booking::count();
        $totalPending = Booking::where('status', 'Pending')->count();
        $totalConfirmed = Booking::where('status', 'Terkonfirmasi')->count();

        $bookings = Booking::with(['lapangan', 'pembayaran'])->latest()->paginate(10);
        $lapangans = Lapangan::where('status', 'Aktif')->get();

        return view('admin.booking.index', compact('bookings', 'lapangans', 'totalBookings', 'totalPending', 'totalConfirmed'));
    }

    public function store(Request $request)
    {
        Booking::create([
            'user_id'       => auth()->id(),
            'kode_booking'  => 'BK-' . time(),
            'nama_customer' => $request->nama_customer,
            'email'         => $request->email,
            'lapangan_id'   => $request->lapangan_id,
            'tanggal'       => $request->tanggal,
            'jam_mulai'     => $request->jam_mulai,
            'jam_selesai'   => $request->jam_selesai,
            'total_harga'   => $request->total_harga,
            'status'        => $request->status ?? 'Pending',
        ]);

        return redirect()
            ->route('booking.index')
            ->with('success', 'Booking berhasil ditambahkan');
    }

    public function updateStatus(Request $request, $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('booking.index')
            ->with('success', 'Status booking berhasil diubah');
    }

    public function destroy($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect()
            ->route('booking.index')
            ->with('success', 'Booking berhasil dihapus');
    }

    private function updateBookingSelesai()
    {
        $bookings = Booking::where('status', 'Terkonfirmasi')->get();

        foreach ($bookings as $booking) {
            $waktuSelesai = Carbon::parse(
                $booking->tanggal . ' ' . $booking->jam_selesai,
                'Asia/Jakarta'
            );

            $sekarang = Carbon::now('Asia/Jakarta');

            if ($sekarang->greaterThanOrEqualTo($waktuSelesai)) {
                $booking->update([
                    'status' => 'Selesai'
                ]);
            }
        }
    }

    public function riwayatUser()
    {
        $this->updateBookingSelesai();

        $bookings = Booking::with(['lapangan', 'pembayaran'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('user.riwayat.index', compact('bookings'));
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'lapangan_id'       => 'required',
            'tanggal'           => 'required',
            'jam_mulai'         => 'required',
            'jam_selesai'       => 'required',
            'total_harga'       => 'required|numeric',
            'bukti_pembayaran'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'metode_pembayaran' => 'required',
        ]);

        $tanggalDatabase = $this->ubahTanggalIndonesia($request->tanggal);

        // FORMAT JAM AGAR SAMA DENGAN DATABASE
        $jamMulai = strlen($request->jam_mulai) === 5
            ? $request->jam_mulai . ':00'
            : $request->jam_mulai;

        $jamSelesai = strlen($request->jam_selesai) === 5
            ? $request->jam_selesai . ':00'
            : $request->jam_selesai;

        // CEK JADWAL BENTROK
        $cekBentrok = Booking::where('lapangan_id', $request->lapangan_id)
            ->where('tanggal', $tanggalDatabase)
            ->whereIn('status', ['Pending', 'Terkonfirmasi'])
            ->where(function ($query) use ($jamMulai, $jamSelesai) {
                $query->where('jam_mulai', '<', $jamSelesai)
                      ->where('jam_selesai', '>', $jamMulai);
            })
            ->exists();

        if ($cekBentrok) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Jadwal sudah dibooking. Silakan pilih jam lain.');
        }

        $bukti = $request->file('bukti_pembayaran')
            ->store('bukti_pembayaran', 'public');

        $booking = Booking::create([
            'user_id'       => auth()->id(),
            'kode_booking'  => 'BK-' . time(),
            'nama_customer' => auth()->user()->name,
            'email'         => auth()->user()->email,
            'lapangan_id'   => $request->lapangan_id,
            'tanggal'       => $tanggalDatabase,
            'jam_mulai'     => $jamMulai,
            'jam_selesai'   => $jamSelesai,
            'total_harga'   => $request->total_harga,
            'status'        => 'Pending',
        ]);

        Pembayaran::create([
            'booking_id'        => $booking->id,
            'nama_pengirim'     => auth()->user()->name,
            'metode_pembayaran' => $request->metode_pembayaran,
            'jumlah_bayar'      => $request->total_harga,
            'bukti_pembayaran'  => $bukti,
            'status'            => 'Pending',
        ]);

        return redirect()
            ->route('user.riwayat')
            ->with('success', 'Booking berhasil dikirim, menunggu verifikasi admin.');
    }

    public function cetakBoardingPass($id)
    {
        $booking = Booking::with(['lapangan', 'pembayaran'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        $pdf = Pdf::loadView('user.booking.pdf', compact('booking'))
            ->setPaper('A5', 'portrait')
            ->setOptions([
                'isRemoteEnabled' => true,
            ]);

        return $pdf->download('kartu-booking-' . $booking->kode_booking . '.pdf');
    }

    public function dashboardUser()
    {
        $this->updateBookingSelesai();

        $bookings = Booking::with(['lapangan', 'pembayaran'])
            ->where('user_id', auth()->id())
            ->get();

        $bookingAktif = $bookings
            ->where('status', 'Terkonfirmasi')
            ->count();

        $bookingSelesai = $bookings
            ->where('status', 'Selesai')
            ->count();

        $totalPengeluaran = $bookings
            ->filter(function ($booking) {
                return $booking->pembayaran &&
                       $booking->pembayaran->status === 'Verified';
            })
            ->sum('total_harga');

        $lapangans = Lapangan::where('status', 'Aktif')
            ->latest()
            ->take(3)
            ->get();

        return view('user.dashboard', compact(
            'bookingAktif',
            'bookingSelesai',
            'totalPengeluaran',
            'lapangans'
        ));
    }

    private function ubahTanggalIndonesia($tanggal)
    {
        $bulan = [
            'Januari'   => '01',
            'Februari'  => '02',
            'Maret'     => '03',
            'April'     => '04',
            'Mei'       => '05',
            'Juni'      => '06',
            'Juli'      => '07',
            'Agustus'   => '08',
            'September' => '09',
            'Oktober'   => '10',
            'November'  => '11',
            'Desember'  => '12',
        ];

        $pecah = explode(' ', $tanggal);

        $hari = str_pad($pecah[0], 2, '0', STR_PAD_LEFT);
        $bulanAngka = $bulan[$pecah[1]];
        $tahun = $pecah[2];

        return $tahun . '-' . $bulanAngka . '-' . $hari;
    }
}