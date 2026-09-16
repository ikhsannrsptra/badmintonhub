@extends('admin.layouts.app')

@section('page-title', 'Dashboard')

@section('content')

<div class="row g-4 mb-4">

    <!-- Total Pendapatan -->
    <div class="col-md-3">
        <div class="card card-custom stat-card p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted small-text mb-2">Total Pendapatan</p>
                    <h4 class="fw-bold mb-2">
                        Rp {{ number_format($totalPembayaran, 0, ',', '.') }}
                    </h4>
                </div>
                <div class="icon-box bg-success">
                    <i class="bi bi-currency-dollar"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Booking -->
    <div class="col-md-3">
        <div class="card card-custom stat-card p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted small-text mb-2">Total Booking</p>
                    <h4 class="fw-bold mb-2">{{ $totalBooking }}</h4>
                </div>
                <div class="icon-box bg-primary">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Member Aktif -->
    <div class="col-md-3">
        <div class="card card-custom stat-card p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted small-text mb-2">Member Aktif</p>
                    <h4 class="fw-bold mb-2">{{ $memberAktif }}</h4>
                </div>
                <div class="icon-box" style="background:#d633d6;">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Lapangan Aktif -->
    <div class="col-md-3">
        <div class="card card-custom stat-card p-4">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted small-text mb-2">Lapangan Aktif</p>
                    <h4 class="fw-bold mb-2">{{ $lapanganAktif }}</h4>
                </div>
                <div class="icon-box" style="background:#f59f00;">
                    <i class="bi bi-geo-alt"></i>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- CHART -->
<div class="row g-4 mb-4">

    <div class="col-md-6">
        <div class="card card-custom p-4 chart-box">
            <h6 class="fw-bold mb-3">Pendapatan Bulanan</h6>

            <div class="chart-wrapper">
                <canvas id="chartPendapatan"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card card-custom p-4 chart-box">
            <h6 class="fw-bold mb-3">Booking Mingguan</h6>

            <div class="chart-wrapper">
                <canvas id="chartBooking"></canvas>
            </div>
        </div>
    </div>

</div>

<!-- BOTTOM -->
<div class="row g-4">

    <!-- Penggunaan Lapangan -->
    <div class="col-md-6">
        <div class="card card-custom p-4" style="height:300px;">
            <h6 class="fw-bold mb-3">Penggunaan Lapangan</h6>

            <div style="height:200px;">
                <canvas id="chartLapangan"></canvas>
            </div>
        </div>
    </div>

    <!-- Booking Terbaru -->
    <div class="col-md-6">
        <div class="card card-custom p-4" style="height:300px; overflow:auto;">
            <div class="d-flex justify-content-between mb-3">
                <h6 class="fw-bold mb-0">Booking Terbaru</h6>
                <a href="{{ route('booking.index') }}" class="text-success small-text text-decoration-none">
                    Lihat Semua
                </a>
            </div>

            @forelse($bookingTerbaru as $booking)
                <div class="d-flex justify-content-between align-items-center p-3 mb-3 rounded-4" style="background:#eafff4;">
                    <div class="d-flex align-items-center">
                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width:38px;height:38px;">
                            {{ strtoupper(substr($booking->nama_customer, 0, 1)) }}
                        </div>

                        <div>
                            <strong>{{ $booking->nama_customer }}</strong><br>
                            <small class="text-muted">
                                {{ $booking->lapangan->nama_lapangan ?? '-' }}
                            </small>
                        </div>
                    </div>

                    @if($booking->status == 'Terkonfirmasi')
                        <span class="badge bg-success">Terkonfirmasi</span>
                    @elseif($booking->status == 'Pending')
                        <span class="badge bg-warning text-dark">Pending</span>
                    @else
                        <span class="badge bg-danger">Dibatalkan</span>
                    @endif
                </div>
            @empty
                <p class="text-center text-muted">Belum ada booking</p>
            @endforelse

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const bulanLabels = @json($bulanLabels);
const pendapatanBulanan = @json($pendapatanBulanan);

const hariLabels = @json($hariLabels);
const bookingMingguan = @json($bookingMingguan);

const lapanganLabels = @json($lapanganLabels);
const lapanganValues = @json($lapanganValues);

// Pendapatan
new Chart(document.getElementById('chartPendapatan'), {
    type: 'line',
    data: {
        labels: bulanLabels,
        datasets: [{
            data: pendapatanBulanan,
            borderColor: '#12bd7a',
            backgroundColor: 'rgba(18,189,122,.12)',
            fill: true,
            tension: .4
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } }
    }
});

// Booking
new Chart(document.getElementById('chartBooking'), {
    type: 'bar',
    data: {
        labels: hariLabels,
        datasets: [{
            data: bookingMingguan,
            backgroundColor: '#12bd7a',
            borderRadius: 10
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: { legend: { display: false } }
    }
});

// Lapangan
new Chart(document.getElementById('chartLapangan'), {
    type: 'doughnut',
    data: {
        labels: lapanganLabels,
        datasets: [{
            data: lapanganValues,
            backgroundColor: ['#12bd7a','#3b82f6','#7950f2','#f59f00','#ef4444']
        }]
    },
    options: {
        maintainAspectRatio: false,
        cutout: '65%',
        plugins: { legend: { display: false } }
    }
});
</script>

@endsection