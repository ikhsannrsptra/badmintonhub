<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Booking - Narasa Badminton</title>
    <style>
        body { 
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
            font-size: 13px; 
            color: #333;
        }
        .kop-surat {
            width: 100%;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 25px;
        }
        .kop-table { width: 100%; border: none; }
        .kop-table td { border: none; padding: 0; text-align: center; }
        .logo-box {
            width: 70px; 
            height: 70px; 
            margin: 0 auto;
        }
        .logo-box img {
            width: 70px; 
            height: 70px; 
            object-fit: contain;
        }
        .kop-title { font-size: 26px; font-weight: bold; margin: 0 0 5px; color: #16a34a; text-transform: uppercase; }
        .kop-address { font-size: 14px; margin: 0 0 4px; color: #333; }
        .kop-contact { font-size: 12px; margin: 0; color: #555; }
        .tgl-cetak { position: absolute; top: 0; right: 0; font-size: 10px; color: #777; }
        
        .report-title { 
            text-align: center; 
            font-size: 18px; 
            font-weight: bold; 
            margin-bottom: 20px; 
            text-transform: uppercase; 
            text-decoration: underline; 
        }
        
        table.data-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }
        table.data-table th, table.data-table td {
            border: 1px solid #444;
            padding: 8px;
            font-size: 12px;
            text-align: center;
        }
        table.data-table th { 
            background: #16a34a; 
            color: #fff; 
            text-transform: uppercase; 
        }
        table.data-table tr:nth-child(even) { background-color: #f9f9f9; }
        
        .footer { 
            margin-top: 50px;
            width: 100%;
        }
        .footer-table { width: 100%; border: none; }
        .footer-table td { border: none; text-align: right; padding-right: 30px; }
        .footer-date { margin-bottom: 70px; font-size: 13px; }
        .footer-name { font-weight: bold; text-decoration: underline; font-size: 14px; }
        .footer-role { font-size: 13px; margin-top: 5px; }
    </style>
</head>
<body>
<div class="tgl-cetak">Dicetak pada: {{ now()->timezone('Asia/Jakarta')->format('d M Y H:i') }} WIB</div>

<div class="kop-surat">
    <table class="kop-table">
        <tr>
            <td width="20%">
                <div class="logo-box">
                    <img src="{{ public_path('images/Logo Narasa Badminton.png') }}" alt="Logo Narasa Badminton">
                </div>
            </td>
            <td width="80%" style="text-align: left;">
                <h1 class="kop-title">Narasa Badminton</h1>
                <p class="kop-address">Jl. Gotong Royong II Purwodadi,Kecamatan Sukarami Kelurahan Sukodadi, Palembang</p>
                <p class="kop-contact">Telp: 0812-3456-7890 | Email: narasabadminton@gmail.com | Web: www.narasabadminton.com</p>
            </td>
        </tr>
    </table>
</div>

<div class="report-title">Laporan Booking Lapangan</div>

<table class="data-table">
    <thead>
        <tr>
            <th width="5%">No</th>
            <th width="15%">Tanggal</th>
            <th width="20%">Customer</th>
            <th width="20%">Lapangan</th>
            <th width="20%">Total Bayar</th>
            <th width="20%">Status</th>
        </tr>
    </thead>
    <tbody>
        @php $totalSemua = 0; @endphp
        @forelse($bookings as $index => $b)
            @php 
                if($b->status == 'Terkonfirmasi' || $b->status == 'Selesai') {
                    $totalSemua += $b->total_harga; 
                }
            @endphp
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ \Carbon\Carbon::parse($b->tanggal)->format('d/m/Y') }}</td>
            <td>{{ $b->nama_customer }}</td>
            <td>{{ $b->lapangan->nama_lapangan ?? '-' }}</td>
            <td>Rp {{ number_format($b->total_harga, 0, ',', '.') }}</td>
            <td>{{ $b->status }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="padding: 20px;">Belum ada data booking.</td>
        </tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <th colspan="4" style="text-align: right; background: #eafff4; color: #333;">Total Pendapatan (Terkonfirmasi/Selesai):</th>
            <th colspan="2" style="text-align: left; background: #eafff4; color: #16a34a; font-size: 14px;">Rp {{ number_format($totalSemua, 0, ',', '.') }}</th>
        </tr>
    </tfoot>
</table>

<div class="footer">
    <table class="footer-table">
        <tr>
            <td>
                <div class="footer-date">Palembang, {{ now()->timezone('Asia/Jakarta')->format('d F Y') }}</div>
                <div class="footer-name">{{ auth()->user()->name ?? 'Administrator' }}</div>
                <div class="footer-role">Admin Narasa Badminton</div>
            </td>
        </tr>
    </table>
</div>

</body>
</html>