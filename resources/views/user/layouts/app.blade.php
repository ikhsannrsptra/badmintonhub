<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>User - Narasa Badminton</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #12bd7a;
            font-family: 'Segoe UI', sans-serif;
            color: #162033;
        }

        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: #0f172a;
            position: fixed;
            left: 0;
            top: 0;
            border-right: 1px solid rgba(255,255,255,0.05);
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .brand-box {
            padding: 24px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 10px;
        }

        .brand-box h6 {
            color: #fff !important;
        }

        .brand-box small {
            color: rgba(255,255,255,0.5) !important;
        }

        .brand-logo {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .user-mini {
            padding: 14px;
            margin: 10px 16px;
            border-radius: 14px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
        }

        .user-mini small.fw-bold {
            color: #fff;
        }

        .user-mini small.text-muted {
            color: rgba(255,255,255,0.4) !important;
        }

        .menu-link {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            padding: 12px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 4px 16px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .menu-link:hover {
            background: rgba(18, 189, 122, 0.1);
            color: #12bd7a;
        }

        .menu-link.active {
            background: #12bd7a;
            color: white;
            box-shadow: 0 4px 15px rgba(18, 189, 122, 0.3);
        }

        .logout-box {
            position: absolute;
            bottom: 24px;
            left: 16px;
            right: 16px;
        }

        .logout-box .btn-link {
            width: 100%;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            border-radius: 12px;
            background: rgba(220, 38, 38, 0.1);
            color: #ef4444 !important;
            text-decoration: none;
        }

        .content {
            margin-left: 260px;
            min-height: 100vh;
            padding: 28px 38px;
            transition: all 0.3s ease;
        }

        .card-custom {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
            background: white;
        }

        .small-text {
            font-size: 12px;
        }

        .export-btn {
            transition: all 0.2s ease;
        }

        .export-btn:hover {
            transform: translateY(-2px);
            opacity: 0.9;
        }

        .avatar-mini {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
        }

        .avatar-default {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: #12bd7a;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="sidebar">

    <div class="brand-box">
        <div class="d-flex align-items-center gap-2">
            <span class="brand-logo">
                <img src="{{ asset('images/Logo Narasa Badminton.png') }}" alt="Logo Narasa Badminton">
            </span>

            <div>
                <h6 class="fw-bold mb-0">Narasa Badminton</h6>
                <small class="text-muted">User Portal</small>
            </div>
        </div>
    </div>

    {{-- USER MINI PROFILE --}}
    <div class="user-mini d-flex align-items-center gap-2">

        @if(Auth::user()->photo)
            <img src="{{ asset('storage/' . Auth::user()->photo) }}" class="avatar-mini">
        @else
            <div class="avatar-default">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
        @endif

        <div>
            <small class="fw-bold d-block">{{ Auth::user()->name }}</small>
            <small class="text-muted">User</small>
        </div>
    </div>

    <a href="{{ route('user.dashboard') }}" class="menu-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="{{ route('user.lapangan') }}" class="menu-link {{ request()->routeIs('user.lapangan') ? 'active' : '' }}">
        <i class="bi bi-geo-alt"></i> Booking Lapangan
    </a>

    <a href="{{ route('user.riwayat') }}" class="menu-link {{ request()->routeIs('user.riwayat') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i> Riwayat Booking
    </a>

    <a href="{{ route('user.profil') }}" class="menu-link {{ request()->routeIs('user.profil') ? 'active' : '' }}">
        <i class="bi bi-person"></i> Profil Saya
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

<div class="content">
    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>