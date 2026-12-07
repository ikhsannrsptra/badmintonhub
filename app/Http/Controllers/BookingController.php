<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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
        $request->validate([
            'lapangan_id'  => 'required',
            'tanggal'      => 'required|date',
            'jam_mulai'    => 'required',
            'jam_selesai'  => 'required',
            'total_harga'  => 'required|numeric',
            'nama_customer'=> 'required',
            'email'        => 'required|email',
        ]);

        // Format jam agar konsisten HH:MM:SS
        $jamMulai = strlen($request->jam_mulai) === 5
            ? $request->jam_mulai . ':00'
            : $request->jam_mulai;

        $jamSelesai = strlen($request->jam_selesai) === 5
            ? $request->jam_selesai . ':00'
            : $request->jam_selesai;

        // Validasi jam mulai < jam selesai
        if ($jamMulai >= $jamSelesai) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Jam mulai harus lebih awal dari jam selesai.');
        }

        // CEK JADWAL BENTROK (admin booking)
        $cekBentrok = Booking::where('lapangan_id', $request->lapangan_id)
            ->where('tanggal', $request->tanggal)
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
                ->with('error', 'Lapangan sudah dibooking pada jam tersebut. Silakan pilih jam lain.');
        }

        Booking::create([
            'user_id'       => auth()->id(),
            'kode_booking'  => 'BK-' . time(),
            'nama_customer' => $request->nama_customer,
            'email'         => $request->email,
            'lapangan_id'   => $request->lapangan_id,
            'tanggal'       => $request->tanggal,
            'jam_mulai'     => $jamMulai,
            'jam_selesai'   => $jamSelesai,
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
            'jam_mulai'         => 'required',
            'jam_selesai'       => 'required',
            'durasi'            => 'required|in:1,2,3',
            'total_harga'       => 'required|numeric',
            'bukti_pembayaran'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'metode_pembayaran' => 'required',
        ]);

        // Gunakan tanggal hari ini dari server (lebih aman)
        $now = Carbon::now('Asia/Jakarta');
        $tanggalDatabase = $now->toDateString();

        // CEK JAM OPERASIONAL (06:00 - 22:00)
        $jamBuka = 6;
        $jamTutup = 22;
        $currentHour = $now->hour;

        if ($currentHour < $jamBuka || $currentHour >= $jamTutup) {
            return redirect()
                ->back()
                ->with('error', 'Booking hanya bisa dilakukan pada jam operasional (06:00 - 22:00).');
        }

        // FORMAT JAM DARI WAKTU SERVER (bukan dari form — lebih aman)
        $jamMulai = $now->format('H:i:s');
        $durasi   = (int) $request->durasi;
        $endTime  = $now->copy()->addHours($durasi);
        $jamSelesai = $endTime->format('H:i:s');

        // CEK APAKAH JAM SELESAI MELEBIHI JAM TUTUP
        $closingTime = Carbon::parse($tanggalDatabase . ' ' . $jamTutup . ':00:00', 'Asia/Jakarta');

        if ($endTime->greaterThan($closingTime)) {
            return redirect()
                ->back()
                ->with('error', 'Durasi booking melebihi jam tutup (22:00). Silakan pilih durasi yang lebih pendek.');
        }

        // CEK JADWAL BENTROK — gunakan DB::transaction + lockForUpdate untuk cegah race condition
        try {
            $result = DB::transaction(function () use ($request, $tanggalDatabase, $jamMulai, $jamSelesai, $now) {
                // Lock rows yang overlap agar tidak ada dua transaksi bersamaan lolos
                $cekBentrok = Booking::where('lapangan_id', $request->lapangan_id)
                    ->where('tanggal', $tanggalDatabase)
                    ->whereIn('status', ['Pending', 'Terkonfirmasi'])
                    ->where(function ($query) use ($jamMulai, $jamSelesai) {
                        $query->where('jam_mulai', '<', $jamSelesai)
                              ->where('jam_selesai', '>', $jamMulai);
                    })
                    ->lockForUpdate()
                    ->exists();

                if ($cekBentrok) {
                    return ['error' => 'Lapangan sudah dibooking pada jam tersebut. Silakan coba jam lain.'];
                }

                $bukti = request()->file('bukti_pembayaran')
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

                return ['success' => true];
            });

            if (isset($result['error'])) {
                return redirect()
                    ->back()
                    ->with('error', $result['error']);
            }

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan saat memproses booking. Silakan coba lagi.');
        }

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