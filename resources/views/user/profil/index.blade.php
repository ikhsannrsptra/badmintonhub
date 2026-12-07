@extends('user.layouts.app')

@section('content')

{{-- ═══════════════════════════════════════════════════════════
     PROFIL PAGE — Narasa Badminton Premium UI
     Semua fungsi asli tetap terjaga:
     • route('user.profil.update') — POST form update
     • route('user.dashboard')    — tombol Batal
     • Auth::user()->photo/name/email/phone/alamat
     • preview foto sebelum upload
═══════════════════════════════════════════════════════════ --}}

<style>
/* ── IMPORTS ─────────────────────────────── */
@import url('https://fonts.googleapis.com/css2?family=Clash+Display:wght@600;700&family=Satoshi:wght@400;500;600;700&display=swap');

/* ── TOKENS ──────────────────────────────── */
:root {
    --g50:  #f0fdf5;
    --g100: #dcfce7;
    --g200: #bbf7d0;
    --g400: #4ade80;
    --g500: #22c55e;
    --g600: #16a34a;
    --g700: #15803d;
    --g800: #166534;
    --g900: #14532d;
    --ink:  #0a1f12;
    --ink2: #1e3a28;
    --ink3: #4d7a5e;
    --muted: #6b9e7e;
    --border: rgba(22,163,74,.14);
    --border-md: rgba(22,163,74,.24);
    --surface: #ffffff;
    --surface2: #f6fef9;
    --surface3: #edfaf3;
    --radius: 18px;
    --radius-sm: 10px;
    --shadow: 0 4px 24px rgba(14,100,50,.10);
    --shadow-lg: 0 16px 48px rgba(14,100,50,.14);
}

/* ── RESETS ──────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; }

/* ── PAGE BG ─────────────────────────────── */
.profil-page {
    font-family: 'Satoshi', 'Segoe UI', sans-serif;
    min-height: 100vh;
    background:
        radial-gradient(ellipse 70% 60% at 0% 0%, #d1fae5 0%, transparent 55%),
        radial-gradient(ellipse 50% 40% at 100% 100%, #bbf7d0 0%, transparent 50%),
        linear-gradient(160deg, #f0fdf4 0%, #ffffff 55%, #f6fef9 100%);
    color: var(--ink);
    padding: 0 0 40px;
}

/* ── PAGE HEADER ─────────────────────────── */
.profil-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 36px;
    animation: fadeUp .5s ease both;
}

.profil-header-left h2 {
    font-family: 'Clash Display', sans-serif;
    font-size: 30px;
    font-weight: 700;
    color: var(--ink);
    margin: 0 0 4px;
    letter-spacing: -.5px;
}

.profil-header-left p {
    color: var(--muted);
    font-size: 14px;
    margin: 0;
}

.user-pill {
    display: flex;
    align-items: center;
    gap: 9px;
    background: var(--surface);
    border: 1px solid var(--border-md);
    border-radius: 100px;
    padding: 8px 18px 8px 8px;
    box-shadow: var(--shadow);
    font-size: 14px;
    font-weight: 600;
    color: var(--ink2);
}

.user-pill-avatar {
    width: 34px; height: 34px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid var(--g200);
}

/* ── LAYOUT GRID ─────────────────────────── */
.profil-grid {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 24px;
    align-items: start;
}

/* ── SIDEBAR CARD ────────────────────────── */
.sidebar-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    animation: fadeUp .5s .1s ease both;
    position: sticky;
    top: 20px;
}

/* Banner atas kartu */
.sidebar-banner {
    height: 80px;
    background: linear-gradient(135deg, var(--g700) 0%, var(--g500) 60%, var(--g400) 100%);
    position: relative;
    overflow: hidden;
}

.sidebar-banner::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image: repeating-linear-gradient(
        45deg,
        rgba(255,255,255,0.06) 0px,
        rgba(255,255,255,0.06) 1px,
        transparent 1px,
        transparent 12px
    );
}

.sidebar-banner-icon {
    position: absolute;
    right: -14px; top: -14px;
    font-size: 80px;
    color: rgba(255,255,255,0.08);
    line-height: 1;
}

/* Avatar wrapper */
.sidebar-avatar-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 0 24px 24px;
    margin-top: -46px;
    position: relative;
    z-index: 1;
}

.avatar-ring {
    width: 92px; height: 92px;
    border-radius: 50%;
    padding: 3px;
    background: linear-gradient(135deg, var(--g400), var(--g700));
    box-shadow: 0 8px 24px rgba(22,163,74,.28);
    cursor: pointer;
    transition: transform .3s ease, box-shadow .3s ease;
    position: relative;
}

.avatar-ring:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 32px rgba(22,163,74,.38);
}

.avatar-ring img {
    width: 100%; height: 100%;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #fff;
    display: block;
}

.avatar-camera-overlay {
    position: absolute;
    inset: 0;
    border-radius: 50%;
    background: rgba(22,163,74,.55);
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity .25s ease;
    color: #fff;
    font-size: 22px;
}

.avatar-ring:hover .avatar-camera-overlay { opacity: 1; }

.sidebar-name {
    font-family: 'Clash Display', sans-serif;
    font-size: 18px;
    font-weight: 700;
    color: var(--ink);
    margin: 12px 0 2px;
    letter-spacing: -.3px;
    text-align: center;
}

.sidebar-email {
    font-size: 12.5px;
    color: var(--muted);
    text-align: center;
    margin-bottom: 12px;
}

.badge-member {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: var(--g100);
    color: var(--g700);
    font-size: 12px;
    font-weight: 600;
    padding: 5px 14px;
    border-radius: 100px;
    border: 1px solid var(--g200);
}

/* Meta info */
.sidebar-meta {
    border-top: 1px solid var(--border);
    padding: 18px 24px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.meta-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.meta-icon {
    width: 32px; height: 32px;
    border-radius: 9px;
    background: var(--g50);
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--g600);
    font-size: 14px;
    flex-shrink: 0;
    margin-top: 1px;
}

.meta-content label {
    font-size: 10.5px;
    font-weight: 600;
    letter-spacing: .5px;
    text-transform: uppercase;
    color: var(--muted);
    display: block;
    margin-bottom: 2px;
}

.meta-content span {
    font-size: 13.5px;
    font-weight: 500;
    color: var(--ink2);
}

/* Quick stats */
.sidebar-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 1px;
    background: var(--border);
    border-top: 1px solid var(--border);
}

.stat-box {
    background: var(--surface2);
    padding: 16px;
    text-align: center;
    transition: background .2s;
}

.stat-box:hover { background: var(--g50); }

.stat-box .sn {
    font-family: 'Clash Display', sans-serif;
    font-size: 22px;
    font-weight: 700;
    color: var(--g700);
    line-height: 1;
    margin-bottom: 3px;
}

.stat-box .sl {
    font-size: 11px;
    color: var(--muted);
    font-weight: 500;
}

/* ── MAIN CONTENT ────────────────────────── */
.main-col {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

/* ── ALERT ───────────────────────────────── */
.alert-success-custom {
    background: linear-gradient(135deg, var(--g50), var(--g100));
    border: 1px solid var(--g200);
    border-left: 4px solid var(--g500);
    border-radius: var(--radius-sm);
    padding: 14px 18px;
    font-size: 14px;
    color: var(--g800);
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 10px;
    animation: slideIn .4s ease both;
}

.alert-danger-custom {
    background: #fff5f5;
    border: 1px solid #fecaca;
    border-left: 4px solid #ef4444;
    border-radius: var(--radius-sm);
    padding: 14px 18px;
    font-size: 13.5px;
    color: #991b1b;
    animation: slideIn .4s ease both;
}

/* ── TABS ────────────────────────────────── */
.profile-tabs {
    display: flex;
    gap: 6px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 6px;
    box-shadow: var(--shadow);
    animation: fadeUp .5s .15s ease both;
}

.tab-btn {
    flex: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    padding: 11px 16px;
    border-radius: 12px;
    border: none;
    background: transparent;
    font-family: 'Satoshi', sans-serif;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--muted);
    cursor: pointer;
    transition: all .22s ease;
}

.tab-btn:hover { background: var(--surface3); color: var(--g600); }

.tab-btn.active {
    background: var(--g600);
    color: #fff;
    box-shadow: 0 4px 14px rgba(22,163,74,.35);
}

.tab-btn i { font-size: 15px; }

/* ── TAB PANELS ──────────────────────────── */
.tab-panel { display: none; }
.tab-panel.active {
    display: flex;
    flex-direction: column;
    gap: 20px;
    animation: fadeUp .35s ease both;
}

/* ── FORM CARD ───────────────────────────── */
.form-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
    animation: fadeUp .5s .2s ease both;
}

.form-card-header {
    padding: 22px 28px 20px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: linear-gradient(135deg, var(--g50), var(--surface));
}

.form-card-header-left h5 {
    font-family: 'Clash Display', sans-serif;
    font-size: 17px;
    font-weight: 700;
    color: var(--ink);
    margin: 0 0 2px;
    letter-spacing: -.2px;
}

.form-card-header-left small {
    font-size: 12.5px;
    color: var(--muted);
}

.header-icon {
    width: 44px; height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--g600), var(--g500));
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    box-shadow: 0 6px 16px rgba(22,163,74,.3);
}

.form-card-body { padding: 26px 28px; }

/* ── PHOTO UPLOAD AREA ───────────────────── */
.photo-upload-area {
    display: flex;
    align-items: center;
    gap: 18px;
    background: linear-gradient(135deg, var(--g50) 0%, var(--surface2) 100%);
    border: 1.5px dashed var(--g400);
    border-radius: var(--radius-sm);
    padding: 18px 22px;
    cursor: pointer;
    transition: all .22s ease;
    margin-bottom: 22px;
}

.photo-upload-area:hover {
    border-color: var(--g600);
    background: linear-gradient(135deg, var(--g100) 0%, var(--g50) 100%);
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(22,163,74,.12);
}

.photo-thumb {
    width: 58px; height: 58px;
    border-radius: 14px;
    object-fit: cover;
    border: 2px solid var(--g200);
    flex-shrink: 0;
}

.photo-upload-text strong {
    display: block;
    font-size: 14px;
    font-weight: 600;
    color: var(--ink2);
    margin-bottom: 3px;
}

.photo-upload-text small {
    font-size: 12px;
    color: var(--muted);
}

.photo-upload-btn {
    margin-left: auto;
    background: var(--surface);
    border: 1.5px solid var(--border-md);
    border-radius: 100px;
    padding: 8px 18px;
    font-family: 'Satoshi', sans-serif;
    font-size: 13px;
    font-weight: 600;
    color: var(--g700);
    cursor: pointer;
    transition: all .2s ease;
    white-space: nowrap;
    flex-shrink: 0;
}

.photo-upload-btn:hover {
    background: var(--g600);
    color: #fff;
    border-color: var(--g600);
}

/* ── FORM FIELDS ─────────────────────────── */
.field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
.field-row.full { grid-template-columns: 1fr; }

.field-group { display: flex; flex-direction: column; gap: 7px; }

.field-label {
    font-size: 11.5px;
    font-weight: 600;
    letter-spacing: .5px;
    text-transform: uppercase;
    color: var(--ink3);
}

.field-wrap { position: relative; }

.field-wrap .fi {
    position: absolute;
    left: 13px; top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 15px;
    pointer-events: none;
    z-index: 1;
    transition: color .2s;
}

.field-wrap.textarea-wrap .fi { top: 14px; transform: none; }

.field-inp,
.field-area {
    width: 100%;
    background: var(--surface2);
    border: 1.5px solid var(--border-md);
    border-radius: 11px;
    font-family: 'Satoshi', sans-serif;
    font-size: 14px;
    color: var(--ink);
    outline: none;
    transition: border-color .2s, box-shadow .2s, background .2s;
}

.field-inp {
    height: 46px;
    padding: 0 14px 0 40px;
}

.field-area {
    padding: 12px 14px 12px 40px;
    resize: vertical;
    min-height: 100px;
}

.field-inp::placeholder, .field-area::placeholder { color: var(--muted); opacity: .65; }

.field-inp:focus, .field-area:focus {
    border-color: var(--g500);
    background: var(--surface);
    box-shadow: 0 0 0 4px rgba(34,197,94,.12);
}

.field-inp:focus ~ .fi,
.field-area:focus ~ .fi,
.field-wrap:focus-within .fi { color: var(--g600); }

.field-inp[readonly], .field-area[readonly] {
    opacity: .6;
    cursor: not-allowed;
}

.field-readonly-badge {
    position: absolute;
    right: 12px; top: 50%;
    transform: translateY(-50%);
    background: var(--g100);
    color: var(--g700);
    font-size: 10px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 100px;
    letter-spacing: .4px;
    text-transform: uppercase;
}

/* ── FORM ACTIONS ────────────────────────── */
.form-actions {
    display: flex;
    gap: 10px;
    margin-top: 24px;
    padding-top: 22px;
    border-top: 1px solid var(--border);
}

.btn-save {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(135deg, var(--g600) 0%, var(--g500) 100%);
    color: #fff;
    border: none;
    border-radius: 11px;
    padding: 0 28px;
    height: 46px;
    font-family: 'Satoshi', sans-serif;
    font-size: 14.5px;
    font-weight: 700;
    cursor: pointer;
    transition: all .22s ease;
    box-shadow: 0 6px 20px rgba(22,163,74,.3);
}

.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 28px rgba(22,163,74,.38);
    background: linear-gradient(135deg, var(--g700) 0%, var(--g600) 100%);
}

.btn-save:active { transform: translateY(0); }

.btn-cancel {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: var(--surface2);
    color: var(--ink3);
    border: 1.5px solid var(--border-md);
    border-radius: 11px;
    padding: 0 22px;
    height: 46px;
    font-family: 'Satoshi', sans-serif;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    transition: all .2s ease;
}

.btn-cancel:hover {
    background: var(--surface3);
    border-color: var(--g400);
    color: var(--g700);
}

/* ── PASSWORD CARD ───────────────────────── */
.strength-bar {
    height: 5px;
    background: var(--border);
    border-radius: 3px;
    margin-top: 8px;
    overflow: hidden;
}

.strength-fill {
    height: 100%;
    border-radius: 3px;
    transition: width .4s ease, background .4s ease;
    width: 0%;
}

.strength-label {
    font-size: 11.5px;
    color: var(--muted);
    margin-top: 4px;
    display: block;
    text-align: right;
}

/* ── PASSWORD TOGGLE ─────────────────────── */
.pw-toggle {
    position: absolute;
    right: 12px; top: 50%;
    transform: translateY(-50%);
    color: var(--muted);
    font-size: 16px;
    cursor: pointer;
    background: none;
    border: none;
    padding: 0;
    transition: color .2s;
    z-index: 2;
}

.pw-toggle:hover { color: var(--g600); }

/* ── ACTIVITY CARD ───────────────────────── */
.activity-list { display: flex; flex-direction: column; gap: 2px; }

.activity-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 14px 0;
    border-bottom: 1px solid var(--border);
    animation: fadeUp .4s ease both;
}

.activity-item:last-child { border-bottom: none; }

.activity-dot-wrap { position: relative; padding-top: 3px; }

.activity-dot {
    width: 10px; height: 10px;
    border-radius: 50%;
    background: var(--g400);
    border: 2px solid var(--g200);
    position: relative; z-index: 1;
}

.activity-dot.dot-success { background: var(--g500); border-color: var(--g200); }
.activity-dot.dot-info    { background: #3b82f6;     border-color: #bfdbfe; }
.activity-dot.dot-warn    { background: #f59e0b;     border-color: #fde68a; }

.activity-content strong {
    display: block;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--ink2);
    margin-bottom: 2px;
}

.activity-content small { font-size: 12px; color: var(--muted); }

.activity-badge {
    margin-left: auto;
    font-size: 11px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 100px;
    white-space: nowrap;
}

.ab-success { background: var(--g100); color: var(--g700); }
.ab-info    { background: #eff6ff;    color: #1d4ed8; }
.ab-warn    { background: #fffbeb;    color: #92400e; }

/* ── NOTIFICATION TOGGLE ─────────────────── */
.notif-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    box-shadow: var(--shadow);
}

.notif-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 24px;
    border-bottom: 1px solid var(--border);
    transition: background .2s;
}

.notif-row:last-child { border-bottom: none; }
.notif-row:hover { background: var(--g50); }

.notif-info { display: flex; align-items: center; gap: 14px; }

.notif-icon {
    width: 38px; height: 38px;
    border-radius: 10px;
    background: var(--g50);
    border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    color: var(--g600);
    font-size: 17px;
}

.notif-text strong { display: block; font-size: 13.5px; font-weight: 600; color: var(--ink2); }
.notif-text small  { font-size: 12px; color: var(--muted); }

/* Toggle switch */
.toggle-switch { position: relative; display: inline-block; width: 44px; height: 24px; }
.toggle-switch input { display: none; }
.toggle-slider {
    position: absolute; inset: 0;
    background: var(--border-md);
    border-radius: 100px;
    cursor: pointer;
    transition: background .2s;
}
.toggle-slider::before {
    content: '';
    position: absolute;
    width: 18px; height: 18px;
    border-radius: 50%;
    background: #fff;
    left: 3px; top: 3px;
    transition: transform .25s ease;
    box-shadow: 0 1px 4px rgba(0,0,0,.18);
}
.toggle-switch input:checked + .toggle-slider { background: var(--g500); }
.toggle-switch input:checked + .toggle-slider::before { transform: translateX(20px); }

/* ── ANIMATIONS ──────────────────────────── */
@keyframes fadeUp {
    from { opacity: 0; transform: translateY(18px); }
    to   { opacity: 1; transform: translateY(0); }
}

@keyframes slideIn {
    from { opacity: 0; transform: translateX(-12px); }
    to   { opacity: 1; transform: translateX(0); }
}

/* ── RESPONSIVE ──────────────────────────── */
@media (max-width: 900px) {
    .profil-grid { grid-template-columns: 1fr; }
    .sidebar-card { position: static; }
}

@media (max-width: 560px) {
    .field-row { grid-template-columns: 1fr; }
    .profile-tabs { flex-wrap: wrap; }
    .tab-btn { flex: 0 0 calc(50% - 3px); }
    .form-actions { flex-direction: column; }
    .btn-save, .btn-cancel { width: 100%; justify-content: center; }
    .photo-upload-area { flex-wrap: wrap; }
    .photo-upload-btn { margin: 0 auto; }
}
</style>

<div class="profil-page">

    {{-- ── PAGE HEADER ────────────────────────────────── --}}
    <div class="profil-header">
        <div class="profil-header-left">
            <h2>Profil Saya</h2>
            <p>Kelola akun dan informasi pribadi Anda</p>
        </div>
        <div class="user-pill">
            @if(Auth::user()->photo)
                <img class="user-pill-avatar" id="userPillAvatar"
                     src="{{ asset('storage/' . Auth::user()->photo) }}"
                     alt="{{ Auth::user()->name }}">
            @else
                <img class="user-pill-avatar" id="userPillAvatar"
                     src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=dcfce7&color=16a34a"
                     alt="{{ Auth::user()->name }}">
            @endif
            {{ Auth::user()->name }}
        </div>
    </div>

    {{-- ── ALERTS ──────────────────────────────────── --}}
    @if(session('success'))
        <div class="alert-success-custom mb-4" role="alert">
            <i class="bi bi-check-circle-fill" style="font-size:18px"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert-danger-custom mb-4" role="alert">
            @foreach($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- ── MAIN GRID ───────────────────────────────── --}}
    <div class="profil-grid">

        {{-- ─── SIDEBAR ──────────────────────────── --}}
        <div class="sidebar-card">
            <div class="sidebar-banner">
                <span class="sidebar-banner-icon"><i class="bi bi-person"></i></span>
            </div>

            <div class="sidebar-avatar-wrap">
                <label for="photo" style="cursor:pointer">
                    <div class="avatar-ring">
                        @if(Auth::user()->photo)
                            <img id="previewFoto"
                                 src="{{ asset('storage/' . Auth::user()->photo) }}"
                                 alt="{{ Auth::user()->name }}">
                        @else
                            <img id="previewFoto"
                                 src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=dcfce7&color=16a34a&size=200"
                                 alt="{{ Auth::user()->name }}">
                        @endif
                        <div class="avatar-camera-overlay">
                            <i class="bi bi-camera-fill"></i>
                        </div>
                    </div>
                </label>

                <div class="sidebar-name">{{ Auth::user()->name }}</div>
                <div class="sidebar-email">{{ Auth::user()->email }}</div>
                <div class="badge-member">
                    <i class="bi bi-patch-check-fill" style="font-size:12px"></i>
                    Member Aktif
                </div>
            </div>

            <div class="sidebar-meta">
                <div class="meta-row">
                    <div class="meta-icon"><i class="bi bi-telephone"></i></div>
                    <div class="meta-content">
                        <label>Telepon</label>
                        <span>{{ Auth::user()->phone ?? 'Belum diisi' }}</span>
                    </div>
                </div>
                <div class="meta-row">
                    <div class="meta-icon"><i class="bi bi-geo-alt"></i></div>
                    <div class="meta-content">
                        <label>Alamat</label>
                        <span>{{ Auth::user()->alamat ?? 'Belum diisi' }}</span>
                    </div>
                </div>
                <div class="meta-row">
                    <div class="meta-icon"><i class="bi bi-calendar2-check"></i></div>
                    <div class="meta-content">
                        <label>Bergabung</label>
                        <span>{{ Auth::user()->created_at->format('d M Y') }}</span>
                    </div>
                </div>
                <div class="meta-row">
                    <div class="meta-icon"><i class="bi bi-shield-check"></i></div>
                    <div class="meta-content">
                        <label>Status Akun</label>
                        <span style="color:var(--g600);font-weight:700">✓ Terverifikasi</span>
                    </div>
                </div>
            </div>

            {{-- Stats --}}
            <div class="sidebar-stats">
                <div class="stat-box">
                    <div class="sn">{{ $totalBooking }}</div>
                    <div class="sl">Total Booking</div>
                </div>
                <div class="stat-box">
                    <div class="sn">{{ $bookingBulanIni }}</div>
                    <div class="sl">Bulan Ini</div>
                </div>
            </div>
        </div>

        {{-- ─── MAIN COLUMN ──────────────────────── --}}
        <div class="main-col">

            {{-- TABS --}}
            <div class="profile-tabs" role="tablist">
                <button class="tab-btn active" onclick="switchTab('info')" id="tab-info" role="tab">
                    <i class="bi bi-person-lines-fill"></i> Informasi
                </button>
                <button class="tab-btn" onclick="switchTab('password')" id="tab-password" role="tab">
                    <i class="bi bi-lock"></i> Password
                </button>
                <button class="tab-btn" onclick="switchTab('notif')" id="tab-notif" role="tab">
                    <i class="bi bi-bell"></i> Notifikasi
                </button>
                <button class="tab-btn" onclick="switchTab('activity')" id="tab-activity" role="tab">
                    <i class="bi bi-clock-history"></i> Aktivitas
                </button>
            </div>

            {{-- ═══ TAB: INFORMASI ════════════════════ --}}
            <div class="tab-panel active" id="panel-info">
                <div class="form-card">
                    <div class="form-card-header">
                        <div class="form-card-header-left">
                            <h5>Informasi Profil</h5>
                            <small>Perbarui data pribadi Anda di sini</small>
                        </div>
                        <div class="header-icon"><i class="bi bi-person-gear"></i></div>
                    </div>
                    <div class="form-card-body">

                        <form action="{{ route('user.profil.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
                            @csrf

                            {{-- Foto Upload --}}
                            <label for="photo" style="display:block">
                                <div class="photo-upload-area">
                                    <img id="photoThumb" class="photo-thumb"
                                        @if(Auth::user()->photo)
                                            src="{{ asset('storage/' . Auth::user()->photo) }}"
                                        @else
                                            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=dcfce7&color=16a34a&size=100"
                                        @endif
                                        alt="Foto Profil">
                                    <div class="photo-upload-text">
                                        <strong>Foto Profil</strong>
                                        <small>JPG / PNG · Maks. 2MB · Klik untuk ubah</small>
                                    </div>
                                    <span class="photo-upload-btn">
                                        <i class="bi bi-camera me-1"></i> Ubah Foto
                                    </span>
                                </div>
                            </label>
                            <input type="file" name="photo" id="photo" class="d-none" accept="image/*">

                            {{-- Fields --}}
                            <div class="field-row">
                                <div class="field-group">
                                    <label class="field-label">Nama Lengkap</label>
                                    <div class="field-wrap">
                                        <i class="fi bi bi-person"></i>
                                        <input type="text" name="name" class="field-inp"
                                               value="{{ Auth::user()->name }}" required
                                               placeholder="Nama lengkap">
                                    </div>
                                </div>
                                <div class="field-group">
                                    <label class="field-label">Email</label>
                                    <div class="field-wrap">
                                        <i class="fi bi bi-envelope"></i>
                                        <input type="email" class="field-inp"
                                               value="{{ Auth::user()->email }}" readonly>
                                        <span class="field-readonly-badge">Tetap</span>
                                    </div>
                                </div>
                            </div>

                            <div class="field-row" style="margin-top:14px">
                                <div class="field-group">
                                    <label class="field-label">Nomor Telepon</label>
                                    <div class="field-wrap">
                                        <i class="fi bi bi-telephone"></i>
                                        <input type="text" name="phone" class="field-inp"
                                               value="{{ Auth::user()->phone }}"
                                               placeholder="+62 812-3456-7890">
                                    </div>
                                </div>
                                <div class="field-group">
                                    <label class="field-label">Role</label>
                                    <div class="field-wrap">
                                        <i class="fi bi bi-person-badge"></i>
                                        <input type="text" class="field-inp"
                                               value="User Portal" readonly>
                                        <span class="field-readonly-badge">Tetap</span>
                                    </div>
                                </div>
                            </div>

                            <div class="field-row full" style="margin-top:14px">
                                <div class="field-group">
                                    <label class="field-label">Alamat</label>
                                    <div class="field-wrap textarea-wrap">
                                        <i class="fi bi bi-geo-alt"></i>
                                        <textarea name="alamat" class="field-area" rows="3"
                                                  placeholder="Masukkan alamat Anda">{{ Auth::user()->alamat }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn-save">
                                    <i class="bi bi-check-circle"></i> Simpan Perubahan
                                </button>
                                <a href="{{ route('user.dashboard') }}" class="btn-cancel">
                                    <i class="bi bi-x"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ═══ TAB: PASSWORD ═════════════════════ --}}
            <div class="tab-panel" id="panel-password">
                <div class="form-card">
                    <div class="form-card-header">
                        <div class="form-card-header-left">
                            <h5>Ganti Password</h5>
                            <small>Pastikan password baru kuat dan mudah diingat</small>
                        </div>
                        <div class="header-icon"><i class="bi bi-lock"></i></div>
                    </div>
                    <div class="form-card-body">
                        <form action="{{ route('user.profil.update') }}" method="POST">
                            @csrf

                            <div class="field-row full" style="margin-bottom:14px">
                                <div class="field-group">
                                    <label class="field-label">Password Lama</label>
                                    <div class="field-wrap">
                                        <i class="fi bi bi-lock-fill"></i>
                                        <input type="password" name="current_password" class="field-inp"
                                               id="pwOld" placeholder="Masukkan password lama">
                                        <button type="button" class="pw-toggle" onclick="togglePw('pwOld', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="field-row" style="margin-bottom:14px">
                                <div class="field-group">
                                    <label class="field-label">Password Baru</label>
                                    <div class="field-wrap">
                                        <i class="fi bi bi-lock"></i>
                                        <input type="password" name="password" class="field-inp"
                                               id="pwNew" placeholder="Min. 8 karakter"
                                               oninput="checkStrength(this.value)">
                                        <button type="button" class="pw-toggle" onclick="togglePw('pwNew', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                    <div class="strength-bar">
                                        <div class="strength-fill" id="strengthFill"></div>
                                    </div>
                                    <span class="strength-label" id="strengthLabel">Belum diisi</span>
                                </div>
                                <div class="field-group">
                                    <label class="field-label">Konfirmasi Password</label>
                                    <div class="field-wrap">
                                        <i class="fi bi bi-lock-check"></i>
                                        <input type="password" name="password_confirmation"
                                               class="field-inp" id="pwConfirm"
                                               placeholder="Ulangi password baru">
                                        <button type="button" class="pw-toggle" onclick="togglePw('pwConfirm', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="submit" class="btn-save">
                                    <i class="bi bi-shield-lock"></i> Update Password
                                </button>
                                <a href="{{ route('user.dashboard') }}" class="btn-cancel">
                                    <i class="bi bi-x"></i> Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ═══ TAB: NOTIFIKASI ═══════════════════ --}}
            <div class="tab-panel" id="panel-notif">
                <div class="form-card-header" style="background:var(--surface);border:1px solid var(--border);border-radius:var(--radius);padding:22px 28px;margin-bottom:0;display:flex;align-items:center;justify-content:space-between">
                    <div>
                        <h5 style="font-family:'Clash Display',sans-serif;font-size:17px;font-weight:700;color:var(--ink);margin:0 0 2px;letter-spacing:-.2px">Pengaturan Notifikasi</h5>
                        <small style="color:var(--muted);font-size:12.5px">Atur preferensi notifikasi Anda</small>
                    </div>
                    <div class="header-icon"><i class="bi bi-bell"></i></div>
                </div>
                <div class="notif-card">
                    <div class="notif-row">
                        <div class="notif-info">
                            <div class="notif-icon"><i class="bi bi-calendar-check"></i></div>
                            <div class="notif-text">
                                <strong>Konfirmasi Booking</strong>
                                <small>Notifikasi saat booking dikonfirmasi</small>
                            </div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="notif-row">
                        <div class="notif-info">
                            <div class="notif-icon"><i class="bi bi-alarm"></i></div>
                            <div class="notif-text">
                                <strong>Pengingat Jadwal</strong>
                                <small>Reminder 1 jam sebelum main</small>
                            </div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="notif-row">
                        <div class="notif-info">
                            <div class="notif-icon"><i class="bi bi-credit-card"></i></div>
                            <div class="notif-text">
                                <strong>Status Pembayaran</strong>
                                <small>Update verifikasi pembayaran</small>
                            </div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" checked>
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="notif-row">
                        <div class="notif-info">
                            <div class="notif-icon"><i class="bi bi-megaphone"></i></div>
                            <div class="notif-text">
                                <strong>Promo & Penawaran</strong>
                                <small>Diskon dan penawaran spesial</small>
                            </div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                    <div class="notif-row">
                        <div class="notif-info">
                            <div class="notif-icon"><i class="bi bi-envelope"></i></div>
                            <div class="notif-text">
                                <strong>Email Newsletter</strong>
                                <small>Info dan tips badminton terbaru</small>
                            </div>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox">
                            <span class="toggle-slider"></span>
                        </label>
                    </div>
                </div>
            </div>

            {{-- ═══ TAB: AKTIVITAS ════════════════════ --}}
            <div class="tab-panel" id="panel-activity">
                <div class="form-card">
                    <div class="form-card-header">
                        <div class="form-card-header-left">
                            <h5>Riwayat Aktivitas</h5>
                            <small>Aktivitas akun Anda belakangan ini</small>
                        </div>
                        <div class="header-icon"><i class="bi bi-clock-history"></i></div>
                    </div>
                    <div class="form-card-body">
                        <div class="activity-list">
                            <div class="activity-item" style="animation-delay:.05s">
                                <div class="activity-dot-wrap">
                                    <div class="activity-dot dot-success"></div>
                                </div>
                                <div class="activity-content">
                                    <strong>Login berhasil</strong>
                                    <small>Baru saja · Browser ini</small>
                                </div>
                                <span class="activity-badge ab-success">Aktif</span>
                            </div>
                            <div class="activity-item" style="animation-delay:.1s">
                                <div class="activity-dot-wrap">
                                    <div class="activity-dot dot-info"></div>
                                </div>
                                <div class="activity-content">
                                    <strong>Profil diperbarui</strong>
                                    <small>Hari ini · {{ now()->format('H:i') }}</small>
                                </div>
                                <span class="activity-badge ab-info">Update</span>
                            </div>
                            <div class="activity-item" style="animation-delay:.15s">
                                <div class="activity-dot-wrap">
                                    <div class="activity-dot dot-warn"></div>
                                </div>
                                <div class="activity-content">
                                    <strong>Akun didaftarkan</strong>
                                    <small>{{ Auth::user()->created_at->diffForHumans() }}</small>
                                </div>
                                <span class="activity-badge ab-warn">Daftar</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>{{-- .main-col --}}
    </div>{{-- .profil-grid --}}
</div>{{-- .profil-page --}}

<script>
/* ── PHOTO PREVIEW ── */
document.getElementById('photo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const url = URL.createObjectURL(file);
    document.getElementById('previewFoto').src  = url;
    document.getElementById('photoThumb').src   = url;
    document.getElementById('userPillAvatar').src = url;
});

/* ── TAB SWITCH ── */
function switchTab(name) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('tab-' + name).classList.add('active');
    document.getElementById('panel-' + name).classList.add('active');
}

/* ── PASSWORD TOGGLE ── */
function togglePw(id, btn) {
    const inp = document.getElementById(id);
    const isText = inp.type === 'text';
    inp.type = isText ? 'password' : 'text';
    btn.innerHTML = isText
        ? '<i class="bi bi-eye"></i>'
        : '<i class="bi bi-eye-slash"></i>';
}

/* ── PASSWORD STRENGTH ── */
function checkStrength(val) {
    const fill  = document.getElementById('strengthFill');
    const label = document.getElementById('strengthLabel');
    let score = 0;
    if (val.length >= 8)               score++;
    if (/[A-Z]/.test(val))             score++;
    if (/[0-9]/.test(val))             score++;
    if (/[^A-Za-z0-9]/.test(val))     score++;

    const map = {
        0: { w: '0%',   c: '#ef4444', l: 'Terlalu pendek' },
        1: { w: '25%',  c: '#ef4444', l: 'Lemah' },
        2: { w: '50%',  c: '#f59e0b', l: 'Sedang' },
        3: { w: '75%',  c: '#22c55e', l: 'Kuat' },
        4: { w: '100%', c: '#16a34a', l: '💪 Sangat Kuat' },
    };

    const m = val.length === 0
        ? { w: '0%', c: '#e5e7eb', l: 'Belum diisi' }
        : map[score];

    fill.style.width      = m.w;
    fill.style.background = m.c;
    label.textContent     = m.l;
    label.style.color     = m.c;
}
</script>

@endsection