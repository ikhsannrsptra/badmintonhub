@extends('user.layouts.app')

@section('content')

<style>
    .dashboard-card {
        border: none;
        border-radius: 24px;
        overflow: hidden;
        transition: .3s;
        box-shadow: 0 10px 30px rgba(0,0,0,.07);
        background: white;
    }

    .dashboard-card:hover {
        transform: translateY(-4px);
    }

    .icon-circle {
        width: 58px;
        height: 58px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }

    .lapangan-card {
        transition: .3s;
    }

    .lapangan-card:hover {
        transform: translateY(-5px);
    }

    .welcome-box {
        background: #ffffff;
        border-radius: 28px;
        color: #1f2937;
        overflow: hidden;
        position: relative;
        box-shadow: 0 10px 30px rgba(0,0,0,.05);
    }

    .welcome-box::before {
        content: '';
        position: absolute;
        right: -60px;
        top: -60px;
        width: 220px;
        height: 220px;
        background: rgba(18, 189, 122, 0.05);
        border-radius: 50%;
    }

    .welcome-box::after {
        content: '';
        position: absolute;
        right: 40px;
        bottom: -70px;
        width: 180px;
        height: 180px;
        background: rgba(18, 189, 122, 0.05);
        border-radius: 50%;
    }

    .mini-badge {
        font-weight: 600;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        border: none;
    }

    .mini-badge.aktif {
        background: #ffc107; /* Kuning/Warning */
        color: #000000 !important; 
    }

    .mini-badge.selesai {
        background: #0d6efd; /* Biru/Primary */
        color: #ffffff !important; 
    }
</style>

<!-- HEADER -->
<div class="welcome-box p-4 mb-5">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>
            <h2 class="fw-bold mb-2">
                Halo, {{ Auth::user()->name }} 👋
            </h2>

            <p class="mb-3 text-muted">
                Selamat datang kembali di Narasa Badminton.
                Yuk booking lapangan favoritmu hari ini 🏸
            </p>

            <div class="d-flex gap-2 flex-wrap">

                <span class="badge mini-badge aktif px-3 py-2 rounded-pill">
                    <i class="bi bi-calendar-check me-1"></i>
                    {{ $bookingAktif }} Booking Aktif
                </span>

                <span class="badge mini-badge selesai px-3 py-2 rounded-pill">
                    <i class="bi bi-check-circle me-1"></i>
                    {{ $bookingSelesai }} Booking Selesai
                </span>

            </div>
        </div>

        <div class="text-success px-4 py-3 rounded-4" style="background: rgba(18, 189, 122, 0.1);">
            <div class="fw-semibold small mb-1">
                Total Pengeluaran
            </div>

            <h4 class="fw-bold mb-0">
                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
            </h4>
        </div>

    </div>

</div>

<!-- CARD STATISTIK -->
<div class="row g-4 mb-5">

    <!-- BOOKING AKTIF -->
    <div class="col-md-4">

        <div class="dashboard-card p-4 h-100">

            <div class="d-flex justify-content-between align-items-start">

                <div>

                    <small class="text-muted">
                        Booking Aktif
                    </small>

                    <h2 class="fw-bold mt-2 mb-1">
                        {{ $bookingAktif }}
                    </h2>

                    <small class="text-muted">
                        Jadwal yang sedang berjalan
                    </small>

                </div>

                <div class="icon-circle bg-warning-subtle text-warning">
                    <i class="bi bi-calendar-check"></i>
                </div>

            </div>

        </div>

    </div>

    <!-- BOOKING SELESAI -->
    <div class="col-md-4">

        <div class="dashboard-card p-4 h-100">

            <div class="d-flex justify-content-between align-items-start">

                <div>

                    <small class="text-muted">
                        Booking Selesai
                    </small>

                    <h2 class="fw-bold mt-2 mb-1">
                        {{ $bookingSelesai }}
                    </h2>

                    <small class="text-muted">
                        Total booking selesai
                    </small>

                </div>

                <div class="icon-circle bg-primary-subtle text-primary">
                    <i class="bi bi-check-circle"></i>
                </div>

            </div>

        </div>

    </div>

    <!-- TOTAL -->
    <div class="col-md-4">

        <div class="dashboard-card p-4 h-100">

            <div class="d-flex justify-content-between align-items-start">

                <div>

                    <small class="text-muted">
                        Total Pengeluaran
                    </small>

                    <h4 class="fw-bold mt-2 mb-1 text-success">
                        Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
                    </h4>

                    <small class="text-muted">
                        Pembayaran yang sudah lunas
                    </small>

                </div>

                <div class="icon-circle bg-warning-subtle text-warning">
                    <i class="bi bi-credit-card"></i>
                </div>

            </div>

        </div>

    </div>

</div>

<!-- TITLE -->
<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h4 class="fw-bold mb-1">
            Lapangan Tersedia
        </h4>

        <small class="text-muted">
            Rekomendasi lapangan terbaik untuk Anda
        </small>
    </div>

    <a href="{{ route('user.lapangan') }}"
       class="btn btn-success rounded-pill px-4">

        Lihat Semua

    </a>

</div>

<!-- LAPANGAN -->
<div class="row g-4">

    @forelse($lapangans as $lapangan)

        <div class="col-md-4">

            <div class="card lapangan-card border-0 rounded-4 shadow-sm overflow-hidden h-100">

                <!-- IMAGE -->
                <div class="position-relative">

                    <img src="{{ $lapangan->gambar ? asset('storage/' . $lapangan->gambar) : 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=900&q=80' }}"
                         style="height:220px;width:100%;object-fit:cover;">

                    <span class="badge bg-success position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill">
                        Tersedia
                    </span>

                </div>

                <!-- CONTENT -->
                <div class="p-4">

                    <div class="d-flex justify-content-between align-items-center mb-2">

                        <h5 class="fw-bold mb-0">
                            {{ $lapangan->nama_lapangan }}
                        </h5>

                    </div>

                    <small class="text-muted d-block mb-3">
                        <i class="bi bi-people me-1"></i>
                        {{ $lapangan->kapasitas ?? '2-4' }} pemain
                    </small>

                    <!-- FASILITAS -->
                    <div class="mb-4">

                        @if($lapangan->fasilitas)

                            @foreach(explode(',', $lapangan->fasilitas) as $fasilitas)

                                <span class="badge bg-light text-muted border mb-1">
                                    {{ trim($fasilitas) }}
                                </span>

                            @endforeach

                        @else

                            <span class="badge bg-light text-muted border">
                                Belum ada fasilitas
                            </span>

                        @endif

                    </div>

                    <hr>

                    <!-- FOOTER -->
                    <div class="d-flex justify-content-between align-items-center">

                        <div>

                            <small class="text-muted">
                                Harga per jam
                            </small>

                            <h5 class="text-success fw-bold mb-0">
                                Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}
                            </h5>

                        </div>

                        <a href="{{ route('user.booking', $lapangan->id) }}"
                           class="btn btn-success rounded-pill px-4">

                            Booking

                        </a>

                    </div>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">

            <div class="card border-0 rounded-4 shadow-sm p-5 text-center">

                <div class="mb-3">

                    <i class="bi bi-calendar-x text-muted"
                       style="font-size:70px;"></i>

                </div>

                <h4 class="fw-bold">
                    Belum Ada Lapangan
                </h4>

                <p class="text-muted mb-0">
                    Lapangan akan muncul setelah admin menambahkan data.
                </p>

            </div>

        </div>

    @endforelse

</div>

@endsection