<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kartu Booking</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #162033;
        }

        .title {
            text-align: center;
            color: #168a55;
            font-size: 22px;
            font-weight: bold;
        }

        .subtitle {
            text-align: center;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .card {
            border: 1px solid #d9eee5;
            border-radius: 12px;
            padding: 20px;
            background: #f6fff9;
        }

        .kode {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            color: #168a55;
            margin-top: 10px;
        }

        table {
            width: 100%;
            margin-top: 15px;
        }

        td {
            padding: 6px 0;
        }

        .label {
            color: #555;
        }

        .value {
            text-align: right;
            font-weight: bold;
        }

        .success {
            color: #168a55;
        }

        .total {
            border-top: 1px solid #ccc;
            margin-top: 15px;
            padding-top: 10px;
        }
    </style>
</head>

<body>

<div class="title">Kartu Booking Lapangan</div>
<div class="subtitle">Tunjukkan kartu ini ke petugas</div>

<div class="card">

    <!--  QR CODE -->
    <div style="text-align:center;">
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=140x140&data={{ urlencode($booking->kode_booking) }}"
             style="width:140px;height:140px;">
    </div>

    <!-- KODE -->
    <div class="kode">{{ $booking->kode_booking }}</div>

    <table>
        <tr>
            <td class="label">Nama</td>
            <td class="value">{{ $booking->nama_customer }}</td>
        </tr>
        <tr>
            <td class="label">Lapangan</td>
            <td class="value">{{ $booking->lapangan->nama_lapangan ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal</td>
            <td class="value">{{ $booking->tanggal }}</td>
        </tr>
        <tr>
            <td class="label">Jam</td>
            <td class="value">{{ $booking->jam_mulai }} - {{ $booking->jam_selesai }}</td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td class="value success">{{ $booking->status }}</td>
        </tr>
        <tr>
            <td class="label">Pembayaran</td>
            <td class="value success">
                {{ $booking->pembayaran && $booking->pembayaran->status == 'Verified' ? 'Lunas' : 'Belum Lunas' }}
            </td>
        </tr>
    </table>

    <div class="total">
        <table>
            <tr>
                <td><strong>Total Bayar</strong></td>
                <td class="value success">
                    Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                </td>
            </tr>
        </table>
    </div>

</div>

</body>
</html>