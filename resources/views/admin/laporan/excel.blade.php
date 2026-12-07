<table>
    <tr>
        <td colspan="6" style="text-align: right; font-size: 10px; color: #777;">Dicetak pada: {{ now()->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</td>
    </tr>
    <tr>
        <td colspan="6" style="text-align: center; font-size: 20px; font-weight: bold; color: #16a34a;">Narasa Badminton</td>
    </tr>
    <tr>
        <td colspan="6" style="text-align: center; font-size: 12px; color: #333;">Jl. Gotong Royong II Purwodadi,Kecamatan Sukarami Kelurahan Sukodadi, Palembang</td>
    </tr>
    <tr>
        <td colspan="6" style="text-align: center; font-size: 11px; color: #555;">Telp: 0812-3456-7890 | Email: narasabadminton@gmail.com | Web: www.narasabadminton.com</td>
    </tr>
    <tr>
        <td colspan="6"></td>
    </tr>
    <tr>
        <td colspan="6" style="text-align: center; font-size: 16px; font-weight: bold; text-decoration: underline;">LAPORAN BOOKING LAPANGAN</td>
    </tr>
    <tr>
        <td colspan="6"></td>
    </tr>
    <tr>
        <th style="font-weight: bold; border: 1px solid #000; text-align: center; background-color: #16a34a; color: #ffffff;">No</th>
        <th style="font-weight: bold; border: 1px solid #000; text-align: center; background-color: #16a34a; color: #ffffff;">Tanggal</th>
        <th style="font-weight: bold; border: 1px solid #000; text-align: center; background-color: #16a34a; color: #ffffff;">Customer</th>
        <th style="font-weight: bold; border: 1px solid #000; text-align: center; background-color: #16a34a; color: #ffffff;">Lapangan</th>
        <th style="font-weight: bold; border: 1px solid #000; text-align: center; background-color: #16a34a; color: #ffffff;">Total Bayar</th>
        <th style="font-weight: bold; border: 1px solid #000; text-align: center; background-color: #16a34a; color: #ffffff;">Status</th>
    </tr>
    @php $totalSemua = 0; @endphp
    @forelse($bookings as $index => $b)
        @php 
            if($b->status == 'Terkonfirmasi' || $b->status == 'Selesai') {
                $totalSemua += $b->total_harga; 
            }
        @endphp
    <tr>
        <td style="border: 1px solid #000; text-align: center;">{{ $index + 1 }}</td>
        <td style="border: 1px solid #000; text-align: center;">{{ \Carbon\Carbon::parse($b->tanggal)->format('d/m/Y') }}</td>
        <td style="border: 1px solid #000; text-align: center;">{{ $b->nama_customer }}</td>
        <td style="border: 1px solid #000; text-align: center;">{{ $b->lapangan->nama_lapangan ?? '-' }}</td>
        <td style="border: 1px solid #000; text-align: left;">Rp {{ number_format($b->total_harga, 0, ',', '.') }}</td>
        <td style="border: 1px solid #000; text-align: center;">{{ $b->status }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="6" style="border: 1px solid #000; text-align: center;">Belum ada data booking.</td>
    </tr>
    @endforelse
    <tr>
        <th colspan="4" style="text-align: right; background-color: #eafff4; color: #333; font-weight: bold; border: 1px solid #000;">Total Pendapatan (Terkonfirmasi/Selesai):</th>
        <th colspan="2" style="text-align: left; background-color: #eafff4; color: #16a34a; font-weight: bold; border: 1px solid #000;">Rp {{ number_format($totalSemua, 0, ',', '.') }}</th>
    </tr>
    <tr>
        <td colspan="6"></td>
    </tr>
    <tr>
        <td colspan="4"></td>
        <td colspan="2" style="text-align: right;">Pekanbaru, {{ now()->timezone('Asia/Jakarta')->format('d F Y') }}</td>
    </tr>
    <tr>
        <td colspan="4"></td>
        <td colspan="2" style="text-align: right; font-weight: bold; text-decoration: underline;">{{ auth()->user()->name ?? 'Administrator' }}</td>
    </tr>
    <tr>
        <td colspan="4"></td>
        <td colspan="2" style="text-align: right;">Admin Narasa Badminton</td>
    </tr>
</table>
