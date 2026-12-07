<div class="sidebar">
    <div class="brand-box">
        <div class="d-flex align-items-center gap-2">
            <span class="brand-logo">
                <img src="{{ asset('images/Logo Narasa Badminton.png') }}" alt="Logo Narasa Badminton" style="width: 36px; height: 36px; object-fit: contain;">
            </span>

            <div>
                <h6 class="fw-bold mb-0">Narasa Badminton</h6>
                <small class="text-muted">Admin Panel</small>
            </div>
        </div>
    </div>

    <a href="{{ route('admin.dashboard') }}" class="menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="{{ route('lapangan.index') }}" class="menu-link {{ request()->routeIs('lapangan.*') ? 'active' : '' }}">
        <i class="bi bi-geo-alt"></i> Kelola Lapangan
    </a>

    <a href="{{ route('booking.index') }}" class="menu-link {{ request()->routeIs('booking.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-check"></i> Kelola Booking
    </a>

    <a href="{{ route('pembayaran.index') }}" class="menu-link {{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
        <i class="bi bi-check2-circle"></i> Verifikasi Pembayaran
    </a>

    <a href="{{ route('promo.index') }}" class="menu-link {{ request()->routeIs('promo.*') ? 'active' : '' }}">
        <i class="bi bi-gift"></i> Promo & Membership
    </a>

    <a href="{{ route('laporan.index') }}" class="menu-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-text"></i> Laporan
    </a>

    <div class="logout-box">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-link text-danger text-decoration-none small-text">
                <i class="bi bi-box-arrow-left"></i> Keluar
            </button>
        </form>
    </div>
</div>