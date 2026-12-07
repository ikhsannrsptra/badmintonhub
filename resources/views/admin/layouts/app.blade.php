<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Narasa Badminton</title>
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

        .content-wrapper {
            margin-left: 260px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        .topbar {
            height: 58px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }

        .main-content {
            padding: 28px;
            background: #12bd7a;
            min-height: calc(100vh - 58px);
        }

        .card-custom {
            border: none;
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
            background: #fff;
        }

        .stat-card {
            height: 120px;
        }

        .icon-box {
            width: 44px;
            height: 44px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .chart-box {
            height: 340px;
        }

        .chart-wrapper {
            position: relative;
            height: 250px;
        }

        .small-text {
            font-size: 12px;
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .content-wrapper {
                margin-left: 0;
            }

            .logout-box {
                position: relative;
                bottom: auto;
            }
        }
    </style>
</head>
<body>

@include('admin.layouts.sidebar')

<div class="content-wrapper">
    <div class="topbar">
        <h6 class="fw-bold mb-0">@yield('page-title', 'Dashboard')</h6>

        <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-pill" style="background:#eafff4;">
            <span class="badge rounded-circle bg-success">A</span>
            <small>Admin</small>
        </div>
    </div>

    <main class="main-content">
        @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: "{{ session('success') }}",
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true,
                        background: '#ffffff',
                        iconColor: '#12bd7a',
                        customClass: {
                            popup: 'rounded-4 border-0 shadow-lg',
                            title: 'fw-bold text-dark',
                        }
                    });
                });
            </script>
        @endif

        @if(session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: "{{ session('error') }}",
                        confirmButtonColor: '#12bd7a',
                        customClass: {
                            popup: 'rounded-4 border-0 shadow-lg',
                            title: 'fw-bold text-dark',
                            confirmButton: 'rounded-pill px-4'
                        }
                    });
                });
            </script>
        @endif

        @yield('content')
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>