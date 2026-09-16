@extends('user.layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1">Riwayat Booking</h3>
        <p class="mb-0 text-muted">
            Lihat semua booking yang pernah Anda lakukan
        </p>
    </div>

    <div class="bg-white px-3 py-2 rounded-pill shadow-sm">
        <i class="bi bi-person-circle text-success me-1"></i>
        {{ Auth::user()->name }}
    </div>
</div>

<div class="card card-custom border-0 rounded-4 shadow-sm p-4">

    <!-- FILTER -->
    <div class="row mb-4 g-3">

        <div class="col-md-6">
            <div class="position-relative">
                <i class="bi bi-search position-absolute"
                   style="top:12px;left:14px;color:#999;"></i>

                <input type="text"
                       id="searchBooking"
                       class="form-control rounded-3 ps-5"
                       placeholder="Cari kode booking / lapangan...">
            </div>
        </div>

        <div class="col-md-3">
            <select id="filterStatus"
                    class="form-select rounded-3">
                <option value="">Semua Status</option>
                <option value="Pending">Pending</option>
                <option value="Terkonfirmasi">Terkonfirmasi</option>
                <option value="Selesai">Selesai</option>
                <option value="Dibatalkan">Ditolak</option>
            </select>
        </div>

        <div class="col-md-3">
            <div class="bg-light rounded-3 px-3 py-2 text-center">
                <small class="text-muted">Total Booking</small>
                <h5 class="fw-bold mb-0 text-success">
                    {{ $bookings->total() }}
                </h5>
            </div>
        </div>

    </div>

    <!-- TABLE -->
    <div class="table-responsive">

        <table class="table align-middle" id="bookingTable">

            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Lapangan</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($bookings as $booking)

                <tr class="booking-row"
                    data-status="{{ $booking->status }}">

                    <td>
                        <strong>{{ $booking->kode_booking }}</strong>
                    </td>

                    <td>
                        {{ $booking->lapangan->nama_lapangan ?? '-' }}
                    </td>

                    <td>{{ $booking->tanggal }}</td>

                    <td>
                        {{ $booking->jam_mulai }}
                        -
                        {{ $booking->jam_selesai }}
                    </td>

                    <td>
                        Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                    </td>

                    <!-- STATUS -->
                    <td>

                        @if($booking->status == 'Terkonfirmasi')

                            <span class="badge bg-success px-3 py-2 rounded-pill">
                                Terkonfirmasi
                            </span>

                        @elseif($booking->status == 'Selesai')

                            <span class="badge bg-primary px-3 py-2 rounded-pill">
                                Selesai
                            </span>

                        @elseif($booking->status == 'Ditolak' || $booking->status == 'Dibatalkan')

                            <span class="badge bg-danger px-3 py-2 rounded-pill">
                                Ditolak
                            </span>

                        @else

                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                Pending
                            </span>

                        @endif

                    </td>

                    <!-- PEMBAYARAN -->
                    <td>

                        @if($booking->pembayaran && $booking->pembayaran->status == 'Verified')

                            <span class="badge bg-success px-3 py-2 rounded-pill">
                                Lunas
                            </span>

                        @elseif($booking->pembayaran && $booking->pembayaran->status == 'Rejected')

                            <span class="badge bg-danger px-3 py-2 rounded-pill">
                                Gagal
                            </span>

                        @else

                            <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                Diproses
                            </span>

                        @endif

                    </td>

                    <!-- AKSI -->
                    <td>

                        <div class="d-flex gap-2 flex-wrap">

                            <!-- KARTU -->
                            <button class="btn btn-success btn-sm rounded-pill px-3"
                                    data-bs-toggle="modal"
                                    data-bs-target="#booking{{ $booking->id }}">

                                <i class="bi bi-credit-card me-1"></i>
                                Kartu
                            </button>

                            <!-- PDF -->
                            <a href="{{ route('user.booking.pdf', $booking->id) }}"
                               class="btn btn-outline-success btn-sm rounded-pill px-3">

                                <i class="bi bi-file-earmark-pdf"></i>
                            </a>

                            <!-- BATAL -->
                            @if($booking->status == 'Pending')

                            <button class="btn btn-outline-danger btn-sm rounded-pill px-3">
                                <i class="bi bi-x-circle"></i>
                            </button>

                            @endif

                        </div>

                    </td>

                </tr>

                <!-- MODAL -->
                <div class="modal fade"
                     id="booking{{ $booking->id }}"
                     tabindex="-1">

                    <div class="modal-dialog modal-dialog-centered">

                        <div class="modal-content border-0 rounded-4">

                            <div class="modal-body p-4">

                                <div class="text-center mb-3">

                                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                         style="width:70px;height:70px;">

                                        <i class="bi bi-ticket-perforated text-success fs-2"></i>

                                    </div>

                                    <h4 class="fw-bold text-success">
                                        Kartu Booking
                                    </h4>

                                    <small class="text-muted">
                                        Tunjukkan ke petugas lapangan
                                    </small>

                                </div>

                                <!-- CARD -->
                                <div class="p-4 rounded-4 border"
                                     style="background:#f6fff9;">

                                    <div class="text-center mb-3">

                                        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data={{ $booking->kode_booking }}"
                                             class="mb-2">

                                        <h4 class="fw-bold text-success">
                                            {{ $booking->kode_booking }}
                                        </h4>

                                        <small class="text-muted">
                                            Scan / tunjukkan ke petugas
                                        </small>

                                    </div>

                                    <hr>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Nama</span>
                                        <strong>{{ $booking->nama_customer }}</strong>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Lapangan</span>
                                        <strong>{{ $booking->lapangan->nama_lapangan }}</strong>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Tanggal</span>
                                        <strong>{{ $booking->tanggal }}</strong>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Jam</span>
                                        <strong>
                                            {{ $booking->jam_mulai }}
                                            -
                                            {{ $booking->jam_selesai }}
                                        </strong>
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Status</span>

                                        @if($booking->status == 'Terkonfirmasi' || $booking->status == 'Selesai')
                                            <strong class="text-success">{{ $booking->status }}</strong>
                                        @elseif($booking->status == 'Ditolak' || $booking->status == 'Dibatalkan')
                                            <strong class="text-danger">Ditolak</strong>
                                        @else
                                            <strong class="text-warning">{{ $booking->status }}</strong>
                                        @endif
                                    </div>

                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Pembayaran</span>

                                        @if($booking->pembayaran && $booking->pembayaran->status == 'Verified')

                                            <strong class="text-success">
                                                Lunas
                                            </strong>

                                        @elseif($booking->pembayaran && $booking->pembayaran->status == 'Rejected')

                                            <strong class="text-danger">
                                                Gagal
                                            </strong>

                                        @else

                                            <strong class="text-warning">
                                                Diproses
                                            </strong>

                                        @endif

                                    </div>

                                    <hr>

                                    <div class="d-flex justify-content-between">

                                        <strong>Total</strong>

                                        <strong class="text-success">
                                            Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                                        </strong>

                                    </div>

                                </div>

                                <!-- BUTTON -->
                                <div class="d-flex gap-2 mt-3">

                                    <a href="{{ route('user.booking.pdf', $booking->id) }}"
                                       class="btn btn-success w-50 rounded-3">

                                        <i class="bi bi-file-earmark-pdf me-1"></i>
                                        Cetak PDF

                                    </a>

                                    <button class="btn btn-light w-50 rounded-3"
                                            data-bs-dismiss="modal">

                                        Tutup

                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <tr>
                    <td colspan="8" class="text-center py-5">

                        <div class="text-muted">

                            <i class="bi bi-calendar-x fs-1 d-block mb-3"></i>

                            <h5 class="fw-bold">
                                Belum Ada Booking
                            </h5>

                            <p class="mb-0">
                                Booking lapangan pertama Anda sekarang 🚀
                            </p>

                        </div>

                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

    <!-- PAGINATION -->
    <div class="mt-4 d-flex justify-content-end">
        {{ $bookings->links('pagination::bootstrap-5') }}
    </div>

</div>

<!-- SEARCH + FILTER -->
<script>

    const searchInput = document.getElementById('searchBooking');
    const filterStatus = document.getElementById('filterStatus');

    function filterTable() {

        const keyword = searchInput.value.toLowerCase();
        const status = filterStatus.value.toLowerCase();

        document.querySelectorAll('.booking-row').forEach(row => {

            const text = row.innerText.toLowerCase();
            const rowStatus = row.dataset.status.toLowerCase();

            const cocokKeyword = text.includes(keyword);
            const cocokStatus = status === '' || rowStatus === status;

            if (cocokKeyword && cocokStatus) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }

        });

    }

    searchInput.addEventListener('keyup', filterTable);
    filterStatus.addEventListener('change', filterTable);

</script>

@endsection