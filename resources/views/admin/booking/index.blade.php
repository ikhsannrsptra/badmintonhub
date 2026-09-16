@extends('admin.layouts.app')

@section('page-title', 'Manajemen Booking')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold mb-0">Manajemen Booking</h4>
    <small class="text-dark">Kelola semua booking lapangan</small>
</div>

<div class="card card-custom p-4">
    <div class="row g-3 mb-3">
        <div class="col-md-8">
            <input type="text" id="searchInput" class="form-control" placeholder="Cari booking ID atau nama customer..." style="height:46px; border-radius:12px;">
        </div>

        <div class="col-md-4">
            <select id="statusFilter" class="form-control" style="height:46px; border-radius:12px;">
                <option value="">Semua Status</option>
                <option value="Pending">Pending</option>
                <option value="Terkonfirmasi">Terkonfirmasi</option>
                <option value="Dibatalkan">Dibatalkan</option>
            </select>
        </div>
    </div>

    <div class="mb-3">
        <span class="badge bg-success-subtle text-success px-3 py-2">
            Total: {{ $totalBookings }}
        </span>

        <span class="badge bg-primary-subtle text-primary px-3 py-2">
            Pending: {{ $totalPending }}
        </span>

        <span class="badge bg-warning-subtle text-warning px-3 py-2">
            Confirmed: {{ $totalConfirmed }}
        </span>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0" id="dataTable">
            <thead style="background:#eafff4;">
                <tr>
                    <th>Booking ID</th>
                    <th>Customer</th>
                    <th>Lapangan</th>
                    <th>Tanggal & Waktu</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th width="120">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td class="fw-semibold">
                            {{ $booking->kode_booking }}
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px;">
                                    {{ strtoupper(substr($booking->nama_customer, 0, 1)) }}
                                </span>

                                <div>
                                    <strong>{{ $booking->nama_customer }}</strong><br>
                                    <small class="text-muted">{{ $booking->email ?? '-' }}</small>
                                </div>
                            </div>
                        </td>

                        <td>
                            <i class="bi bi-geo-alt text-muted me-1"></i>
                            {{ $booking->lapangan->nama_lapangan ?? '-' }}
                        </td>

                        <td>
                            <div>
                                <i class="bi bi-calendar text-muted me-1"></i>
                                {{ $booking->tanggal }}
                            </div>
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                {{ $booking->jam_mulai }} - {{ $booking->jam_selesai }}
                            </small>
                        </td>

                        <td class="fw-bold">
                            Rp {{ number_format($booking->total_harga, 0, ',', '.') }}
                        </td>

                        <td>
                            @if($booking->status == 'Terkonfirmasi')
                                <span class="badge rounded-pill bg-success-subtle text-success">
                                    Terkonfirmasi
                                </span>
                            @elseif($booking->status == 'Pending')
                                <span class="badge rounded-pill bg-warning-subtle text-warning">
                                    Pending
                                </span>
                            @else
                                <span class="badge rounded-pill bg-danger-subtle text-danger">
                                    Dibatalkan
                                </span>
                            @endif
                        </td>

                        <td>
                            @if($booking->pembayaran && $booking->pembayaran->status == 'Verified')
                                <span class="badge rounded-pill bg-success-subtle text-success">Lunas</span>
                            @elseif($booking->pembayaran && $booking->pembayaran->status == 'Rejected')
                                <span class="badge rounded-pill bg-secondary-subtle text-secondary">Refund</span>
                            @else
                                <span class="badge rounded-pill bg-warning-subtle text-warning">Pending</span>
                            @endif
                        </td>

                        <td>
                            <form action="{{ route('booking.status', $booking->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="Terkonfirmasi">
                                <button type="button" class="btn btn-sm btn-link text-success btn-confirm-konfirmasi" title="Konfirmasi">
                                    <i class="bi bi-check-circle"></i>
                                </button>
                            </form>

                            <form action="{{ route('booking.status', $booking->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="Dibatalkan">
                                <button type="button" class="btn btn-sm btn-link text-warning btn-confirm-batalkan" title="Batalkan">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                            </form>

                            <form action="{{ route('booking.destroy', $booking->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-link text-danger btn-confirm-hapus" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">
                            Belum ada data booking
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex justify-content-end">
        {{ $bookings->links('pagination::bootstrap-5') }}
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        const table = document.getElementById('dataTable');
        
        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusTerm = statusFilter.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                const statusCell = row.querySelector('td:nth-child(6)') ? row.querySelector('td:nth-child(6)').textContent.toLowerCase() : '';
                
                const matchSearch = text.includes(searchTerm);
                const matchStatus = statusTerm === '' || statusCell.includes(statusTerm);
                
                if (matchSearch && matchStatus) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        }

        if (searchInput) searchInput.addEventListener('keyup', filterTable);
        if (statusFilter) statusFilter.addEventListener('change', filterTable);

        // SweetAlert2 for Konfirmasi
        document.querySelectorAll('.btn-confirm-konfirmasi').forEach(button => {
            button.addEventListener('click', function() {
                const form = this.closest('form');
                Swal.fire({
                    title: 'Konfirmasi Booking',
                    text: "Yakin ingin mengonfirmasi booking ini?",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#12bd7a',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Konfirmasi!',
                    cancelButtonText: 'Batal',
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-4 border-0 shadow-lg',
                        title: 'fw-bold text-dark',
                        confirmButton: 'rounded-pill px-4',
                        cancelButton: 'rounded-pill px-4'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // SweetAlert2 for Batalkan
        document.querySelectorAll('.btn-confirm-batalkan').forEach(button => {
            button.addEventListener('click', function() {
                const form = this.closest('form');
                Swal.fire({
                    title: 'Batalkan Booking',
                    text: "Yakin ingin membatalkan booking ini?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#f1a108',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Batalkan!',
                    cancelButtonText: 'Batal',
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-4 border-0 shadow-lg',
                        title: 'fw-bold text-dark',
                        confirmButton: 'rounded-pill px-4',
                        cancelButton: 'rounded-pill px-4'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // SweetAlert2 for Hapus
        document.querySelectorAll('.btn-confirm-hapus').forEach(button => {
            button.addEventListener('click', function() {
                const form = this.closest('form');
                Swal.fire({
                    title: 'Hapus Data',
                    text: "Data yang dihapus tidak bisa dikembalikan!",
                    icon: 'error',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    background: '#ffffff',
                    customClass: {
                        popup: 'rounded-4 border-0 shadow-lg',
                        title: 'fw-bold text-dark',
                        confirmButton: 'rounded-pill px-4',
                        cancelButton: 'rounded-pill px-4'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    });
</script>
@endsection