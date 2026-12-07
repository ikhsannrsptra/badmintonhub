<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masuk - Narasa Badminton</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: linear-gradient(135deg, #00a859 0%, #00c46a 40%, #12bd7a 70%, #00a859 100%);
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
            overflow: hidden;
        }

        .bubble {
            position: fixed;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
            animation: floatUp linear infinite;
            pointer-events: none;
        }
        @keyframes floatUp {
            0%   { transform: translateY(100vh) scale(0); opacity: 0; }
            10%  { opacity: 1; }
            90%  { opacity: 0.5; }
            100% { transform: translateY(-100px) scale(1); opacity: 0; }
        }

        .wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            z-index: 1;
        }

        .login-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 60px;
            max-width: 960px;
            width: 100%;
            align-items: center;
        }

        .left-side {
            animation: slideInLeft 0.7s cubic-bezier(.22,1,.36,1) both;
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-40px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        /* DIUBAH: perbesar logo dan teks brand */
        .brand-name {
            color: white;
            font-weight: 700;
            font-size: 22px;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-name img {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 10px;
        }

        .left-side h2 {
            font-size: 34px;
            font-weight: 800;
            color: white;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .left-side p {
            color: rgba(255,255,255,0.8);
            font-size: 15px;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        .hero-img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.25);
            animation: imgFloat 4s ease-in-out infinite;
        }
        @keyframes imgFloat {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(-8px); }
        }

        .stat-badges {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }
        .stat-badge {
            background: rgba(255,255,255,0.2);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 14px;
            padding: 10px 16px;
            animation: slideInLeft 0.9s cubic-bezier(.22,1,.36,1) both;
        }
        .stat-badge .num {
            font-size: 18px;
            font-weight: 700;
            color: white;
        }
        .stat-badge .lbl {
            font-size: 11px;
            color: rgba(255,255,255,0.75);
            margin-top: 1px;
        }

        .card-login {
            background: white;
            border-radius: 24px;
            padding: 40px 36px;
            box-shadow: 0 25px 80px rgba(0,0,0,0.15);
            animation: slideInRight 0.7s cubic-bezier(.22,1,.36,1) both;
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(40px); }
            to   { opacity: 1; transform: translateX(0); }
        }

        .card-login h4 {
            font-size: 26px;
            font-weight: 800;
            color: #162033;
            margin-bottom: 4px;
        }

        .card-login .subtitle {
            color: #9ca3af;
            font-size: 14px;
            margin-bottom: 28px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 6px;
        }

        .form-control {
            height: 48px;
            border-radius: 12px;
            border: 1.5px solid #e5e7eb;
            font-size: 14px;
            padding: 0 16px;
            transition: border-color 0.2s, box-shadow 0.2s;
            background: #f9fafb;
        }
        .form-control:focus {
            border-color: #00a859;
            box-shadow: 0 0 0 4px rgba(0,168,89,0.12);
            background: white;
            outline: none;
        }

        .input-wrap {
            position: relative;
        }
        .input-wrap .input-icon {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 18px;
            cursor: pointer;
        }
        .input-wrap .form-control {
            padding-right: 44px;
        }

        .btn-login {
            width: 100%;
            height: 50px;
            background: linear-gradient(135deg, #00c46a, #00a859);
            border: none;
            border-radius: 14px;
            color: white;
            font-weight: 700;
            font-size: 15px;
            letter-spacing: 0.3px;
            cursor: pointer;
            transition: transform 0.15s, box-shadow 0.15s;
            position: relative;
            overflow: hidden;
            margin-top: 8px;
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,168,89,0.4);
        }
        .btn-login:active { transform: translateY(0); }
        .btn-login::after {
            content: '';
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.15);
            opacity: 0;
            transition: opacity 0.3s;
        }
        .btn-login:hover::after { opacity: 1; }

        .remember-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 16px 0;
        }
        .remember-row label {
            font-size: 13px;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }
        .remember-row input[type=checkbox] {
            accent-color: #00a859;
            width: 15px;
            height: 15px;
        }
        .lupa-link {
            font-size: 13px;
            color: #00a859;
            text-decoration: none;
            font-weight: 600;
        }
        .lupa-link:hover { text-decoration: underline; }

        .register-text {
            text-align: center;
            font-size: 13px;
            color: #9ca3af;
            margin-top: 20px;
        }
        .register-text a {
            color: #00a859;
            font-weight: 700;
            text-decoration: none;
        }
        .register-text a:hover { text-decoration: underline; }

        @media(max-width: 768px) {
            .login-grid { grid-template-columns: 1fr; gap: 30px; }
            .left-side { display: none; }
        }
    </style>
</head>
<body>

<div class="bubble" style="width:80px;height:80px;left:5%;animation-duration:12s;animation-delay:0s;"></div>
<div class="bubble" style="width:50px;height:50px;left:15%;animation-duration:9s;animation-delay:2s;"></div>
<div class="bubble" style="width:120px;height:120px;left:80%;animation-duration:15s;animation-delay:1s;"></div>
<div class="bubble" style="width:40px;height:40px;left:70%;animation-duration:10s;animation-delay:4s;"></div>
<div class="bubble" style="width:90px;height:90px;left:40%;animation-duration:13s;animation-delay:3s;"></div>
<div class="bubble" style="width:60px;height:60px;left:90%;animation-duration:11s;animation-delay:0.5s;"></div>

<div class="wrapper">
    <div class="login-grid">

        {{-- LEFT --}}
        <div class="left-side">
            <div class="brand-name">
                <img src="{{ asset('images/Logo Narasa Badminton.png') }}" alt="Logo">
                Narasa Badminton
            </div>
            <h2>Selamat Datang<br>Kembali! 👋</h2>
            <p>Masuk ke akun Anda dan mulai<br>booking lapangan favorit Anda.</p>

            <img src="https://images.unsplash.com/photo-1626224583764-f87db24ac4ea"
                 class="hero-img" alt="Badminton">

            <div class="stat-badges">
                <div class="stat-badge">
                    <div class="num">10+</div>
                    <div class="lbl">Lapangan</div>
                </div>
                <div class="stat-badge" style="animation-delay:0.1s">
                    <div class="num">500+</div>
                    <div class="lbl">Member</div>
                </div>
                <div class="stat-badge" style="animation-delay:0.2s">
                    <div class="num">24/7</div>
                    <div class="lbl">Booking</div>
                </div>
            </div>
        </div>

        {{-- RIGHT --}}
        <div class="card-login">
            <h4>Masuk</h4>
            <p class="subtitle">Masuk ke akun Anda untuk melanjutkan</p>

            @if(session('success'))
                <div class="alert alert-success py-2 px-3 mb-3" style="font-size:13px;border-radius:10px;">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger py-2 px-3 mb-3" style="font-size:13px;border-radius:10px;">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.proses') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <div class="input-wrap">
                        <input type="email" name="email" class="form-control"
                               placeholder="nama@email.com" required
                               value="{{ old('email') }}">
                        <span class="input-icon">✉</span>
                    </div>
                </div>

                <div class="mb-1">
                    <label class="form-label">Password</label>
                    <div class="input-wrap">
                        <input type="password" name="password" id="passInput"
                               class="form-control" placeholder="••••••••" required>
                        <span class="input-icon" onclick="togglePass()" style="user-select:none;">👁</span>
                    </div>
                </div>

                <div class="remember-row">
                    <label>
                        <input type="checkbox" name="remember"> Ingat saya
                    </label>
                    <a href="#" class="lupa-link">Lupa password?</a>
                </div>

                <button type="submit" class="btn-login">Masuk</button>
            </form>

            <div class="register-text">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>
        </div>

    </div>
</div>

<script>
function togglePass() {
    const inp = document.getElementById('passInput');
    inp.type = inp.type === 'password' ? 'text' : 'password';
}
</script>

</body>
</html>