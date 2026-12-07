<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar - Narasa Badminton</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background: #0d9e4a;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', sans-serif;
            color: #fff;
            overflow-x: hidden;
            position: relative;
        }

        /* ── Animated background layer ── */
        .bg-canvas {
            position: fixed;
            inset: 0;
            z-index: 0;
            overflow: hidden;
            pointer-events: none;
        }

        /* Base gradient that shifts hue */
        .bg-canvas::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #1db954 0%, #0a9e47 45%, #006b30 100%);
            animation: bgShift 8s ease-in-out infinite alternate;
        }
        @keyframes bgShift {
            0%   { filter: hue-rotate(0deg) brightness(1); }
            50%  { filter: hue-rotate(8deg)  brightness(1.06); }
            100% { filter: hue-rotate(-6deg) brightness(0.95); }
        }

        /* Blob 1 — top-left, large, slow drift */
        .blob { position: absolute; border-radius: 50%; will-change: transform; }

        .blob-1 {
            width: 600px; height: 600px;
            top: -200px; left: -180px;
            background: radial-gradient(circle, rgba(255,255,255,0.13) 0%, transparent 70%);
            animation: blobDrift1 12s ease-in-out infinite;
        }
        @keyframes blobDrift1 {
            0%,100% { transform: translate(0, 0)   scale(1); }
            33%      { transform: translate(60px, 40px)  scale(1.08); }
            66%      { transform: translate(-30px, 80px) scale(0.94); }
        }

        /* Blob 2 — bottom-right, medium */
        .blob-2 {
            width: 500px; height: 500px;
            bottom: -160px; right: -140px;
            background: radial-gradient(circle, rgba(0,0,0,0.12) 0%, transparent 70%);
            animation: blobDrift2 10s ease-in-out infinite;
        }
        @keyframes blobDrift2 {
            0%,100% { transform: translate(0, 0)    scale(1); }
            40%      { transform: translate(-50px,-40px) scale(1.1); }
            70%      { transform: translate(30px, 20px)  scale(0.9); }
        }

        /* Blob 3 — center-right, small accent */
        .blob-3 {
            width: 300px; height: 300px;
            top: 35%; right: 10%;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
            animation: blobDrift3 14s ease-in-out infinite;
        }
        @keyframes blobDrift3 {
            0%,100% { transform: translate(0, 0);   }
            50%      { transform: translate(-40px, 60px); }
        }

        /* Blob 4 — bottom-left, accent */
        .blob-4 {
            width: 260px; height: 260px;
            bottom: 8%; left: 6%;
            background: radial-gradient(circle, rgba(255,255,255,0.07) 0%, transparent 70%);
            animation: blobDrift4 9s ease-in-out infinite;
        }
        @keyframes blobDrift4 {
            0%,100% { transform: translate(0, 0); }
            50%      { transform: translate(50px,-30px); }
        }

        /* SVG wave at bottom */
        .wave-wrap {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            line-height: 0;
            pointer-events: none;
        }
        .wave-wrap svg { display: block; width: 100%; }
        .wave-1 { animation: waveMove1 6s linear infinite; }
        .wave-2 { animation: waveMove2 9s linear infinite; opacity: .5; }
        @keyframes waveMove1 {
            0%   { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        @keyframes waveMove2 {
            0%   { transform: translateX(-50%); }
            100% { transform: translateX(0); }
        }

        /* Floating sparkle dots */
        .sparks { position: fixed; inset: 0; pointer-events: none; }
        .spark {
            position: absolute;
            width: 4px; height: 4px;
            border-radius: 50%;
            background: rgba(255,255,255,0.45);
            animation: sparkFloat linear infinite;
        }
        @keyframes sparkFloat {
            0%   { transform: translateY(0) scale(1);   opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: .6; }
            100% { transform: translateY(-100vh) scale(.4); opacity: 0; }
        }

        .page-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
            position: relative;
            z-index: 2;
        }

        /* === LEFT SIDE === */
        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 28px;
        }

        .brand-logo {
            width: 62px; height: 62px;
            border-radius: 16px;
            overflow: hidden;
            border: 2.5px solid rgba(255,255,255,0.35);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 6px 20px rgba(0,0,0,0.3);
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .brand-name {
            font-size: 22px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.3px;
        }

        .hero-title {
            font-size: 40px;
            font-weight: 800;
            line-height: 1.18;
            color: #fff;
            letter-spacing: -0.8px;
            margin-bottom: 14px;
        }

        .hero-title span {
            color: rgba(255,255,255,0.75);
        }

        .hero-sub {
            font-size: 15px;
            color: rgba(255,255,255,0.75);
            line-height: 1.6;
            margin-bottom: 28px;
            max-width: 390px;
        }

        /* Photo card */
        .photo-card {
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 20px 60px rgba(0,0,0,0.28);
            margin-bottom: 24px;
        }

        .photo-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }

        .photo-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(0,100,40,0.7) 0%, transparent 60%);
        }

        .photo-badge {
            position: absolute;
            bottom: 14px; left: 14px;
            background: rgba(255,255,255,0.18);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 10px;
            padding: 6px 14px;
            font-size: 13px;
            font-weight: 600;
            color: #fff;
        }

        /* ============================
           KEYFRAME ANIMATIONS
        ============================= */
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeSlideLeft {
            from { opacity: 0; transform: translateX(-36px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeSlideRight {
            from { opacity: 0; transform: translateX(36px); }
            to   { opacity: 1; transform: translateX(0); }
        }
        @keyframes statRise {
            from { opacity: 0; transform: translateY(28px) scale(.94); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        @keyframes numPop {
            0%   { opacity: 0; transform: scale(.5); }
            65%  { transform: scale(1.18); }
            100% { opacity: 1; transform: scale(1); }
        }
        @keyframes shimmer {
            0%   { background-position: -200% center; }
            100% { background-position:  200% center; }
        }
        @keyframes floatY {
            0%, 100% { transform: translateY(0); }
            50%       { transform: translateY(-5px); }
        }

        /* Entrance animations on page load */
        .brand-wrap  { animation: fadeDown      .5s cubic-bezier(.22,1,.36,1) .0s  both; }
        .hero-title  { animation: fadeSlideLeft .55s cubic-bezier(.22,1,.36,1) .08s both; }
        .hero-sub    { animation: fadeSlideLeft .55s cubic-bezier(.22,1,.36,1) .16s both; }
        .photo-card  { animation: fadeSlideLeft .6s  cubic-bezier(.22,1,.36,1) .22s both; }
        .form-card   { animation: fadeSlideRight .6s cubic-bezier(.22,1,.36,1) .1s  both; }

        /* Stats strip */
        .stats-strip {
            display: flex;
            gap: 10px;
        }

        .stat-pill {
            flex: 1;
            border-radius: 18px;
            padding: 16px 10px 14px;
            text-align: center;
            position: relative;
            overflow: hidden;
            cursor: default;
            border: 1px solid rgba(255,255,255,0.18);
            transition: transform .3s cubic-bezier(.34,1.56,.64,1),
                        box-shadow .3s ease,
                        border-color .3s;
            animation: statRise .55s cubic-bezier(.22,1,.36,1) both;
        }

        /* Soft green-tinted glass — matching background palette */
        .stat-pill:nth-child(1) {
            animation-delay: .32s;
            background: linear-gradient(145deg, rgba(255,255,255,0.22) 0%, rgba(255,255,255,0.10) 100%);
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12), inset 0 1px 0 rgba(255,255,255,0.3);
        }
        .stat-pill:nth-child(2) {
            animation-delay: .44s;
            background: linear-gradient(145deg, rgba(255,255,255,0.28) 0%, rgba(255,255,255,0.13) 100%);
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12), inset 0 1px 0 rgba(255,255,255,0.35);
        }
        .stat-pill:nth-child(3) {
            animation-delay: .56s;
            background: linear-gradient(145deg, rgba(255,255,255,0.22) 0%, rgba(255,255,255,0.10) 100%);
            backdrop-filter: blur(12px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.12), inset 0 1px 0 rgba(255,255,255,0.3);
        }

        /* Subtle top highlight stripe */
        .stat-pill::before {
            content: '';
            position: absolute;
            top: 0; left: 10%; right: 10%;
            height: 1px;
            background: rgba(255,255,255,0.55);
            border-radius: 1px;
        }

        /* Shimmer sweep on hover */
        .stat-pill::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(105deg,
                transparent 30%,
                rgba(255,255,255,0.18) 50%,
                transparent 70%);
            background-size: 200% 100%;
            opacity: 0;
            transition: opacity .3s;
        }

        .stat-pill:hover {
            transform: translateY(-6px) scale(1.05);
            border-color: rgba(255,255,255,0.38);
            box-shadow: 0 18px 40px rgba(0,0,0,0.18),
                        inset 0 1px 0 rgba(255,255,255,0.45);
        }
        .stat-pill:hover::after {
            opacity: 1;
            animation: shimmer .65s linear forwards;
        }

        /* Icon float loop */
        .stat-pill .stat-icon {
            animation: floatY 3s ease-in-out infinite;
        }
        .stat-pill:nth-child(2) .stat-icon { animation-delay: .6s; }
        .stat-pill:nth-child(3) .stat-icon { animation-delay: 1.2s; }

        .stat-icon {
            font-size: 20px;
            color: rgba(255,255,255,0.9);
            display: block;
            margin-bottom: 6px;
        }

        .stat-num {
            font-size: 24px;
            font-weight: 800;
            color: #fff;
            display: block;
            line-height: 1.1;
            letter-spacing: -0.5px;
            text-shadow: 0 2px 8px rgba(0,0,0,0.15);
            animation: numPop .5s cubic-bezier(.34,1.56,.64,1) both;
        }
        .stat-pill:nth-child(1) .stat-num { animation-delay: .55s; }
        .stat-pill:nth-child(2) .stat-num { animation-delay: .68s; }
        .stat-pill:nth-child(3) .stat-num { animation-delay: .81s; }

        .stat-lbl {
            font-size: 10px;
            color: rgba(255,255,255,0.75);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 3px;
            display: block;
        }

        /* === RIGHT SIDE — FORM CARD === */
        .form-card {
            background: #fff;
            border-radius: 26px;
            padding: 36px 32px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.22);
            color: #1a2a1d;
        }

        .form-card h3 {
            font-size: 24px;
            font-weight: 800;
            color: #0f1f13;
            letter-spacing: -0.4px;
            margin-bottom: 4px;
        }

        .form-card .sub {
            font-size: 14px;
            color: #7a9082;
            margin-bottom: 26px;
        }

        /* Input groups */
        .field-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #3a5240;
            margin-bottom: 6px;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap .icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0b8a6;
            font-size: 16px;
            pointer-events: none;
        }

        .input-wrap input {
            width: 100%;
            height: 44px;
            padding: 0 14px 0 40px;
            border: 1.5px solid #dde8e0;
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            color: #1a2a1d;
            background: #f7fbf8;
            transition: border-color .2s, box-shadow .2s, background .2s;
            outline: none;
        }

        .input-wrap input::placeholder { color: #b0c4b5; }

        .input-wrap input:focus {
            border-color: #00a859;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(0,168,89,.12);
        }

        .input-wrap .toggle-pass {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #b0c4b5;
            cursor: pointer;
            font-size: 16px;
            background: none;
            border: none;
            padding: 0;
            line-height: 1;
        }

        .input-wrap .toggle-pass:hover { color: #00a859; }

        /* Two-col row */
        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        /* Submit button */
        .btn-daftar {
            width: 100%;
            height: 48px;
            background: linear-gradient(135deg, #00c467, #00a859);
            border: none;
            border-radius: 14px;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            letter-spacing: 0.1px;
            transition: all .2s;
            display: flex; align-items: center; justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 20px rgba(0,168,89,.35);
        }

        .btn-daftar:hover {
            background: linear-gradient(135deg, #00d470, #009e52);
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(0,168,89,.4);
        }

        .btn-daftar:active { transform: translateY(0); }

        .divider {
            display: flex; align-items: center; gap: 12px;
            margin: 20px 0;
            font-size: 13px;
            color: #b0c4b5;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5ede8;
        }

        .login-link-wrap {
            text-align: center;
            font-size: 14px;
            color: #7a9082;
        }
        .login-link-wrap a {
            color: #00a859;
            font-weight: 700;
            text-decoration: none;
        }
        .login-link-wrap a:hover { text-decoration: underline; }

        /* Alert */
        .alert-custom {
            background: #fff0f0;
            border: 1px solid #f5c6c6;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
            color: #c0392b;
            margin-bottom: 18px;
        }

        /* Responsive */
        @media(max-width: 991px) {
            .page-wrapper { padding: 32px 0; }
            .hero-title { font-size: 32px; }
            .left-col { margin-bottom: 28px; }
        }

        @media(max-width: 576px) {
            .form-card { padding: 28px 20px; }
            .two-col { grid-template-columns: 1fr; }
            .hero-title { font-size: 28px; }
            .stats-strip { gap: 8px; }
        }
    </style>
</head>

<body>

<!-- ── Animated Background ── -->
<div class="bg-canvas">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
    <div class="blob blob-4"></div>
</div>

<!-- Floating sparkle dots (JS-generated below) -->
<div class="sparks" id="sparks"></div>

<!-- Wave SVG bottom -->
<div class="wave-wrap">
    <svg viewBox="0 0 1440 80" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" height="80">
        <g class="wave-1">
            <path d="M0,40 C180,80 360,0 540,40 C720,80 900,0 1080,40 C1260,80 1440,0 1440,40 L1440,80 L0,80 Z M1440,40 C1620,80 1800,0 1980,40 C2160,80 2340,0 2520,40 C2700,80 2880,0 2880,40 L2880,80 L1440,80 Z" fill="rgba(0,0,0,0.08)"/>
        </g>
        <g class="wave-2">
            <path d="M0,55 C240,20 480,70 720,45 C960,20 1200,65 1440,50 L1440,80 L0,80 Z M1440,55 C1680,20 1920,70 2160,45 C2400,20 2640,65 2880,50 L2880,80 L1440,80 Z" fill="rgba(255,255,255,0.06)"/>
        </g>
    </svg>
</div>
<div class="container page-wrapper">
    <div class="row align-items-center w-100 g-5">

        <!-- LEFT: Branding + Photo -->
        <div class="col-lg-6 left-col">

            <div class="brand-wrap">
                <div class="brand-logo">
                    <img src="{{ asset('images/Logo Narasa Badminton.png') }}" alt="Narasa Badminton Logo">
                </div>
                <span class="brand-name">Narasa Badminton</span>
            </div>

            <h1 class="hero-title">
                Daftar &amp; Nikmati<br>
                <span>Kemudahan Booking</span><br>
                Lapangan Badminton 🏸
            </h1>

            <p class="hero-sub">
                Buat akun baru dan mulai pesan lapangan favoritmu
                dengan cepat, aman, dan praktis kapan saja.
            </p>

            <!-- Photo -->
            <div class="photo-card">
                <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?w=700&q=80"
                     alt="Badminton court"
                     onerror="this.src='https://placehold.co/700x200/006030/ffffff?text=Narasa+Badminton'">
                <div class="photo-overlay"></div>
                <span class="photo-badge">
                    <i class="bi bi-geo-alt-fill me-1"></i>Lapangan Tersedia
                </span>
            </div>

            <!-- Stats -->
            <div class="stats-strip">
                <div class="stat-pill">
                    <i class="bi bi-geo-alt-fill stat-icon"></i>
                    <span class="stat-num">10+</span>
                    <span class="stat-lbl">Lapangan</span>
                </div>
                <div class="stat-pill">
                    <i class="bi bi-people-fill stat-icon"></i>
                    <span class="stat-num">500+</span>
                    <span class="stat-lbl">Member</span>
                </div>
                <div class="stat-pill">
                    <i class="bi bi-clock-fill stat-icon"></i>
                    <span class="stat-num">24/7</span>
                    <span class="stat-lbl">Booking</span>
                </div>
            </div>

        </div>

        <!-- RIGHT: Register Form -->
        <div class="col-lg-5 offset-lg-1">
            <div class="form-card">

                <h3>Buat Akun Baru</h3>
                <p class="sub">Lengkapi data di bawah untuk mendaftar</p>

                @if($errors->any())
                    <div class="alert-custom">
                        <i class="bi bi-exclamation-circle me-1"></i>
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('register.proses') }}">
                    @csrf

                    <!-- Nama -->
                    <div class="mb-3">
                        <label class="field-label">Nama Lengkap</label>
                        <div class="input-wrap">
                            <i class="bi bi-person icon"></i>
                            <input type="text" name="name" placeholder="Masukkan nama lengkap"
                                   value="{{ old('name') }}" required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="field-label">Email</label>
                        <div class="input-wrap">
                            <i class="bi bi-envelope icon"></i>
                            <input type="email" name="email" placeholder="nama@email.com"
                                   value="{{ old('email') }}" required>
                        </div>
                    </div>

                    <!-- No Telepon -->
                    <div class="mb-3">
                        <label class="field-label">Nomor Telepon</label>
                        <div class="input-wrap">
                            <i class="bi bi-telephone icon"></i>
                            <input type="text" name="no_telepon" placeholder="08xxxxxxxxxx"
                                   value="{{ old('no_telepon') }}">
                        </div>
                    </div>

                    <!-- Password row -->
                    <div class="two-col mb-3">
                        <div>
                            <label class="field-label">Password</label>
                            <div class="input-wrap">
                                <i class="bi bi-lock icon"></i>
                                <input type="password" name="password" id="pwd"
                                       placeholder="Min. 6 karakter" required>
                                <button type="button" class="toggle-pass" onclick="togglePass('pwd','eyePwd')">
                                    <i class="bi bi-eye" id="eyePwd"></i>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="field-label">Konfirmasi</label>
                            <div class="input-wrap">
                                <i class="bi bi-lock-fill icon"></i>
                                <input type="password" name="password_confirmation" id="cpwd"
                                       placeholder="Ulangi password" required>
                                <button type="button" class="toggle-pass" onclick="togglePass('cpwd','eyeCpwd')">
                                    <i class="bi bi-eye" id="eyeCpwd"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn-daftar mt-1">
                        Daftar Sekarang
                        <i class="bi bi-arrow-right"></i>
                    </button>

                </form>

                <div class="divider">atau</div>

                <div class="login-link-wrap">
                    Sudah punya akun?
                    <a href="{{ route('login') }}">Masuk sekarang</a>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
function togglePass(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

/* Generate floating sparkle dots */
(function() {
    const container = document.getElementById('sparks');
    for (let i = 0; i < 18; i++) {
        const s = document.createElement('div');
        s.className = 'spark';
        const size = Math.random() * 3 + 2;
        s.style.cssText = [
            'left:'     + (Math.random() * 100) + '%',
            'bottom: -10px',
            'width:'    + size + 'px',
            'height:'   + size + 'px',
            'opacity:'  + (Math.random() * 0.5 + 0.2),
            'animation-duration:'  + (Math.random() * 12 + 8) + 's',
            'animation-delay:'     + (Math.random() * 10) + 's',
        ].join(';');
        container.appendChild(s);
    }
})();
</script>

</body>
</html>