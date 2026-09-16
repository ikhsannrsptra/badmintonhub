@extends('admin.layouts.app')

@section('page-title', 'Verifikasi Pembayaran')

@section('content')

<style>

    .payment-card{
        transition:.3s;
    }

    .payment-card:hover{
        transform:translateY(-5px);
    }

    /* PAGINATION */

    .pagination-custom .page-link{
        width:48px;
        height:48px;
        border-radius:16px !important;
        border:none;
        margin:0 5px;
        display:flex;
        align-items:center;
        justify-content:center;
        font-weight:700;
        color:#12bd7a;
        background:#f0fdf7;
        transition:.25s;
        box-shadow:0 5px 15px rgba(18,189,122,.08);
    }

    .pagination-custom .page-link:hover{
        background:#12bd7a;
        color:white;
        transform:translateY(-2px);
    }

    .pagination-custom .page-item.active .page-link{
        background:linear-gradient(135deg,#12bd7a,#0ea766);
        color:white;
        box-shadow:0 10px 20px rgba(18,189,122,.25);
    }

    .pagination-custom .page-item.disabled .page-link{
        opacity:.4;
    }

    .pagination-info{
        background:#f0fdf7;
        color:#12bd7a;
        padding:12px 20px;
        border-radius:18px;
        font-weight:600;
    }

</style>

<div class="mb-4">

    <h4 class="fw-bold mb-0">
        Verifikasi Pembayaran
    </h4>

    <small class="text-dark">
        Verifikasi bukti pembayaran customer
    </small>

</div>

<div class="card card-custom border-0 rounded-4 p-4">

    <!-- SEARCH -->
    <form method="GET"
          action="{{ route('pembayaran.index') }}">

        <div class="row g-3 mb-4">

            <div class="col-md-8">

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Cari payment ID atau nama customer..."
                       value="{{ request('search') }}"
                       style="height:50px;border-radius:16px;">

            </div>

            <div class="col-md-3">

                <select name="status"
                        class="form-control"
                        style="height:50px;border-radius:16px;">

                    <option value="">
                        Semua Status
                    </option>

                    <option value="Pending"
                        {{ request('status') == 'Pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="Verified"
                        {{ request('status') == 'Verified' ? 'selected' : '' }}>
                        Verified
                    </option>

                    <option value="Rejected"
                        {{ request('status') == 'Rejected' ? 'selected' : '' }}>
                        Rejected
                    </option>

                </select>

            </div>

            <div class="col-md-1">

                <button class="btn btn-success w-100"
                        style="height:50px;border-radius:16px;">

                    <i class="bi bi-search"></i>

                </button>

            </div>

        </div>

    </form>

    <!-- BADGE -->
    <div class="mb-4 d-flex gap-2 flex-wrap">

        <span class="badge bg-warning-subtle text-warning px-3 py-2">
            Pending:
            {{ $totalPending }}
        </span>

        <span class="badge bg-success-subtle text-success px-3 py-2">
            Verified:
            {{ $totalVerified }}
        </span>

        <span class="badge bg-danger-subtle text-danger px-3 py-2">
            Rejected:
            {{ $totalRejected }}
        </span>

    </div>

    <!-- CARD -->
    <div class="row g-4">

        @forelse($pembayarans as $p)

        <div class="col-md-6 col-lg-4">

            <div class="card payment-card border-0 shadow-sm rounded-4 overflow-hidden h-100">

                <!-- IMAGE -->
                <img src="{{ $p->bukti_pembayaran ? asset('storage/' . $p->bukti_pembayaran) : 'https://via.placeholder.com/400x200' }}"
                     class="w-100"
                     style="height:190px;object-fit:cover;cursor:pointer;"
                     onclick="showPreview('{{ $p->bukti_pembayaran ? asset('storage/' . $p->bukti_pembayaran) : 'https://via.placeholder.com/400x200' }}')"
                     title="Klik untuk memperbesar bukti pembayaran">

                <!-- BODY -->
                <div class="p-3 d-flex flex-column justify-content-between"
                     style="min-height:250px;">

                    <div>

                        <div class="d-flex justify-content-between mb-2">

                            <small class="text-muted">
                                PAY{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}
                            </small>

                            @if($p->status == 'Pending')

                                <span class="badge bg-warning-subtle text-warning">
                                    Pending
                                </span>

                            @elseif($p->status == 'Verified')

                                <span class="badge bg-success-subtle text-success">
                                    Verified
                                </span>

                            @else

                                <span class="badge bg-danger-subtle text-danger">
                                    Rejected
                                </span>

                            @endif

                        </div>

                        <h5 class="fw-bold">
                            {{ $p->booking->nama_customer ?? '-' }}
                        </h5>

                        <small class="text-muted d-block mb-1">
                            <i class="bi bi-calendar"></i>
                            {{ $p->booking->tanggal ?? '-' }}
                        </small>

                        <small class="text-muted d-block mb-1">
                            Lapangan:
                            {{ $p->booking->lapangan->nama_lapangan ?? '-' }}
                        </small>

                        <small class="text-muted d-block mb-2">
                            Metode:
                            {{ $p->metode_pembayaran ?? '-' }}
                        </small>

                        <h4 class="fw-bold text-success">
                            Rp {{ number_format($p->jumlah_bayar, 0, ',', '.') }}
                        </h4>

                    </div>

                    <!-- BUTTON -->
                    @if($p->status == 'Pending')
                    <div class="d-flex gap-2 mt-3">

                        <form action="{{ route('pembayaran.tolak', $p->id) }}"
                              method="POST"
                              class="w-50">

                            @csrf
                            @method('PUT')

                            <button type="button" class="btn btn-danger w-100 rounded-pill btn-confirm-tolak">
                                ✖ Tolak
                            </button>

                        </form>

                        <form action="{{ route('pembayaran.verifikasi', $p->id) }}"
                              method="POST"
                              class="w-50">

                            @csrf
                            @method('PUT')

                            <button type="button" class="btn btn-success w-100 rounded-pill btn-confirm-verifikasi">
                                ✔ Verifikasi
                            </button>

                        </form>

                    </div>
                    @else
                    <div class="mt-3 text-center p-2 rounded-3" style="background: #f8f9fa;">
                        <small class="text-muted fw-bold">Tidak ada aksi tersedia (Sudah {{ $p->status }})</small>
                    </div>
                    @endif

                </div>

            </div>

        </div>

        @empty

        <div class="text-center py-5 text-muted">

            <i class="bi bi-receipt fs-1 d-block mb-3"></i>

            <h5 class="fw-bold">
                Belum Ada Data Pembayaran
            </h5>

        </div>

        @endforelse

    </div>

    <!-- PAGINATION -->
    <div class="d-flex justify-content-between align-items-center flex-wrap mt-5 gap-3">

        <div class="pagination-info">

            Halaman
            {{ $pembayarans->currentPage() }}

            dari
            {{ $pembayarans->lastPage() }}

            •

            {{ $pembayarans->total() }}
            Total Data

        </div>

        <div>

            {{ $pembayarans->links('pagination::bootstrap-5') }}

        </div>

    </div>

</div>

<!-- Modal Preview Gambar -->
<div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="modal" aria-label="Close" style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
            </div>
            <div class="modal-body text-center">
                <img src="" id="previewImage" class="img-fluid rounded-4 shadow-lg" alt="Bukti Pembayaran">
            </div>
        </div>
    </div>
</div>

<script>
    function showPreview(url) {
        document.getElementById('previewImage').src = url;
        new bootstrap.Modal(document.getElementById('previewModal')).show();
    }

    // SweetAlert2 Confirmation for Verification
    document.querySelectorAll('.btn-confirm-verifikasi').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            Swal.fire({
                title: 'Konfirmasi Verifikasi',
                text: "Yakin ingin memverifikasi pembayaran ini?",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#12bd7a',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Verifikasi!',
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

    // SweetAlert2 Confirmation for Rejection
    document.querySelectorAll('.btn-confirm-tolak').forEach(button => {
        button.addEventListener('click', function() {
            const form = this.closest('form');
            Swal.fire({
                title: 'Konfirmasi Penolakan',
                text: "Yakin ingin menolak pembayaran ini?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Tolak!',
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
</script>

@endsection