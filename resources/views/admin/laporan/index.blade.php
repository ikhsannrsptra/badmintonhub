@extends('admin.layouts.app')

@section('page-title', 'Laporan')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Laporan</h4>
    <small class="text-dark">Export dan analisis data sistem</small>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-5">
        <div class="card card-custom p-4 h-100">
            <h6 class="fw-bold mb-3">Filter Laporan</h6>

            <form action="{{ route('laporan.index') }}" method="GET">
                <div class="mb-3">
                    <label class="small-text text-muted mb-1">Tanggal Mulai</label>
                    <input type="date"
                           name="tanggal_mulai"
                           value="{{ request('tanggal_mulai') }}"
                           class="form-control"
                           style="height:46px; border-radius:12px;">
                </div>

                <div class="mb-3">
                    <label class="small-text text-muted mb-1">Tanggal Akhir</label>
                    <input type="date"
                           name="tanggal_akhir"
                           value="{{ request('tanggal_akhir') }}"
                           class="form-control"
                           style="height:46px; border-radius:12px;">
                </div>

                <div class="mb-3">
                    <label class="small-text text-muted mb-1">Jenis Laporan</label>
                    <select name="jenis_laporan"
                            class="form-control"
                            style="height:46px; border-radius:12px;">
                        <option value="pendapatan">Pendapatan</option>
                    </select>
                </div>

                <button type="submit"
                        class="btn btn-success w-100"
                        style="height:46px; border-radius:12px;">
                    Tampilkan Laporan
                </button>

                @if(request('tanggal_mulai') || request('tanggal_akhir'))
                    <a href="{{ route('laporan.index') }}"
                       class="btn btn-light w-100 mt-2"
                       style="height:46px; border-radius:12px;">
                        Reset Filter
                    </a>
                @endif
            </form>
        </div>
    </div>

    <div class="col-md-7">
        <div class="card card-custom p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h6 class="fw-bold mb-0">Ringkasan Periode</h6>

                @if(request('tanggal_mulai') && request('tanggal_akhir'))
                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill">
                        {{ request('tanggal_mulai') }} s/d {{ request('tanggal_akhir') }}
                    </span>
                @else
                    <span class="badge bg-light text-muted px-3 py-2 rounded-pill">
                        Semua Data
                    </span>
                @endif
            </div>

            <div class="p-3 rounded-4 mb-3" style="background:#f3f4f6;">
                <small class="text-muted">Total Booking</small>
                <h5 class="fw-bold mb-0">{{ $totalBooking }}</h5>
            </div>

            <div class="p-3 rounded-4 mb-3" style="background:#f3f4f6;">
                <small class="text-muted">Total Pendapatan</small>
                <h5 class="fw-bold mb-0 text-success">
                    Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                </h5>
            </div>

            <div class="p-3 rounded-4" style="background:#f3f4f6;">
                <small class="text-muted">Booking Terkonfirmasi</small>
                <h5 class="fw-bold mb-0">{{ $bookingSelesai }}</h5>
            </div>
        </div>
    </div>
</div>

<div class="card card-custom p-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h6 class="fw-bold mb-0">Data Laporan</h6>

        <div class="d-flex gap-2">
            <a href="{{ route('laporan.excel', request()->query()) }}"
               class="btn btn-sm text-primary"
               style="background:#dbeafe; border-radius:10px;">
                <i class="bi bi-file-earmark-excel"></i> Export Excel
            </a>

            <a href="{{ route('laporan.pdf', request()->query()) }}"
               class="btn btn-sm text-danger"
               style="background:#ffe4e6; border-radius:10px;">
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead style="background:#f3f4f6;">
                <tr>
                    <th>Tanggal</th>
                    <th>Total Booking</th>
                    <th>Pendapatan</th>
                    <th>Lapangan</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>{{ $booking->tanggal }}</td>
                        <td>1</td>
                        <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                        <td>{{ $booking->lapangan->nama_lapangan ?? '-' }}</td>
                        <td>
                            @if($booking->status == 'Terkonfirmasi')
                                <span class="badge bg-success-subtle text-success">Terkonfirmasi</span>
                            @elseif($booking->status == 'Selesai')
                                <span class="badge bg-primary-subtle text-primary">Selesai</span>
                            @elseif($booking->status == 'Pending')
                                <span class="badge bg-warning-subtle text-warning">Pending</span>
                            @else
                                <span class="badge bg-danger-subtle text-danger">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            Belum ada data laporan pada periode ini
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($bookings->hasPages())
        <div class="mt-4">
            {{ $bookings->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection