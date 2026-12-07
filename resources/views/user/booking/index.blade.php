@extends('user.layouts.app')

@section('content')

@if(session('error'))
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>
                <strong>Booking Gagal!</strong><br>
                {{ session('error') }}
            </div>
        </div>
    </div>
@endif

@php
    $hargaPerJam = $lapangan->harga_per_jam;
    $diskonPersen = isset($promo) ? $promo->diskon : 0;
@endphp

<style>
    .duration-card {
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 2px solid #e9ecef;
        background: white;
        position: relative;
        overflow: hidden;
    }

    .duration-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(18,189,122,0.05) 0%, rgba(18,189,122,0) 100%);
        opacity: 0;
        transition: opacity 0.3s;
    }

    .duration-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(18,189,122,0.15);
        border-color: #12bd7a;
    }

    .duration-card:hover::before {
        opacity: 1;
    }

    .duration-card.active {
        border-color: #12bd7a;
        background: linear-gradient(135deg, #f0fdf7 0%, #ecfdf5 100%);
        box-shadow: 0 8px 25px rgba(18,189,122,0.2);
    }

    .duration-card.active .duration-check {
        display: flex;
    }

    .duration-card.disabled {
        opacity: 0.4;
        cursor: not-allowed;
        pointer-events: none;
    }

    .duration-check {
        display: none;
        position: absolute;
        top: 12px;
        right: 12px;
        width: 28px;
        height: 28px;
        background: #12bd7a;
        border-radius: 50%;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 14px;
    }

    .duration-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        margin-bottom: 12px;
    }

    .duration-hours {
        font-size: 2.2rem;
        font-weight: 800;
        color: #0a1f12;
        line-height: 1;
    }

    .duration-label {
        font-size: 0.95rem;
        color: #6b7280;
        font-weight: 500;
    }

    .duration-price {
        font-size: 1.1rem;
        font-weight: 700;
        color: #12bd7a;
    }

    .live-clock {
        font-size: 3rem;
        font-weight: 800;
        background: linear-gradient(135deg, #12bd7a, #0ea567);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        letter-spacing: -2px;
        line-height: 1.1;
    }

    .time-info-card {
        background: linear-gradient(135deg, #f0fdf7 0%, #ecfdf5 100%);
        border: 1px solid rgba(18,189,122,0.15);
    }

    .time-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #6b7280;
        font-weight: 600;
    }

    .time-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #0a1f12;
    }

    .arrow-separator {
        font-size: 1.5rem;
        color: #12bd7a;
    }

    .closed-warning {
        display: none;
        animation: fadeIn 0.3s ease;
    }

    .closed-warning.show {
        display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }

    .live-dot {
        width: 8px;
        height: 8px;
        background: #ef4444;
        border-radius: 50%;
        animation: pulse 1.5s infinite;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 0;
    }

    .summary-divider {
        border-top: 1px dashed #dee2e6;
        margin: 8px 0;
    }
</style>

<div class="mb-4">
    <a href="{{ route('user.lapangan') }}" class="btn btn-light rounded-pill px-4 py-2 shadow-sm mb-4 fw-bold text-success d-inline-flex align-items-center" style="transition: all 0.3s ease;">
        <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Lapangan
    </a>

    <h2 class="fw-bolder mb-1" style="color: #0a1f12; letter-spacing: -1px; font-size: 2.2rem;">Booking Sekarang</h2>
    <p style="color: #1e3a28; font-size: 1.05rem; opacity: 0.9;">Pilih durasi bermain, sistem otomatis menghitung waktunya</p>
</div>

<div class="row g-4">
    <div class="col-md-8">

        <!-- Info Lapangan -->
        <div class="card p-3 rounded-4 mb-4 border-0 shadow-sm">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $lapangan->gambar ? asset('storage/' . $lapangan->gambar) : 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=900&q=80' }}"
                     style="width:70px;height:60px;object-fit:cover;border-radius:10px;">

                <div>
                    <h6 class="fw-bold mb-1">{{ $lapangan->nama_lapangan }}</h6>
                    <small class="text-muted">{{ $lapangan->kapasitas ?? '2-4' }} pemain · Rp {{ number_format($hargaPerJam, 0, ',', '.') }}/jam</small>
                </div>
            </div>
        </div>

        <!-- Live Clock -->
        <div class="card p-4 rounded-4 mb-4 border-0 shadow-sm">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="live-dot"></div>
                <small class="fw-semibold text-muted">WAKTU SEKARANG</small>
            </div>
            <div class="live-clock" id="liveClock">--:--:--</div>
            <small class="text-muted mt-1" id="liveDate">-</small>
        </div>

        <!-- Pilih Durasi -->
        <div class="card p-4 rounded-4 mb-4 border-0 shadow-sm">
            <h6 class="fw-bold mb-1">Pilih Durasi Bermain</h6>
            <p class="text-muted small mb-3">Jam operasional: 06:00 - 22:00</p>

            <!-- Warning diluar jam operasional -->
            <div class="alert alert-warning rounded-3 border-0 closed-warning mb-3" id="closedWarning">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span id="closedWarningText">Diluar jam operasional (06:00 - 22:00)</span>
                </div>
            </div>

            <div class="row g-3">
                <!-- 1 Jam -->
                <div class="col-md-4">
                    <div class="duration-card card rounded-4 p-4 text-center" data-durasi="1" id="dur1">
                        <div class="duration-check"><i class="bi bi-check-lg"></i></div>
                        <div class="duration-icon mx-auto" style="background: rgba(59,130,246,0.1); color: #3b82f6;">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div class="duration-hours">1</div>
                        <div class="duration-label mb-2">Jam</div>
                        <div class="duration-price" id="price1">Rp {{ number_format($hargaPerJam, 0, ',', '.') }}</div>
                    </div>
                </div>

                <!-- 2 Jam -->
                <div class="col-md-4">
                    <div class="duration-card card rounded-4 p-4 text-center" data-durasi="2" id="dur2">
                        <div class="duration-check"><i class="bi bi-check-lg"></i></div>
                        <div class="duration-icon mx-auto" style="background: rgba(18,189,122,0.1); color: #12bd7a;">
                            <i class="bi bi-clock-fill"></i>
                        </div>
                        <div class="duration-hours">2</div>
                        <div class="duration-label mb-2">Jam</div>
                        <div class="duration-price" id="price2">Rp {{ number_format($hargaPerJam * 2, 0, ',', '.') }}</div>
                    </div>
                </div>

                <!-- 3 Jam -->
                <div class="col-md-4">
                    <div class="duration-card card rounded-4 p-4 text-center" data-durasi="3" id="dur3">
                        <div class="duration-check"><i class="bi bi-check-lg"></i></div>
                        <div class="duration-icon mx-auto" style="background: rgba(168,85,247,0.1); color: #a855f7;">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <div class="duration-hours">3</div>
                        <div class="duration-label mb-2">Jam</div>
                        <div class="duration-price" id="price3">Rp {{ number_format($hargaPerJam * 3, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Waktu Booking -->
        <div class="card p-4 rounded-4 border-0 shadow-sm time-info-card" id="timeInfoCard" style="display:none;">
            <h6 class="fw-bold mb-3"><i class="bi bi-calendar-check me-2 text-success"></i>Detail Waktu Booking</h6>
            <div class="d-flex align-items-center justify-content-around">
                <div class="text-center">
                    <div class="time-label">Mulai</div>
                    <div class="time-value" id="bookingStart">--:--</div>
                </div>
                <div class="arrow-separator">
                    <i class="bi bi-arrow-right"></i>
                </div>
                <div class="text-center">
                    <div class="time-label">Selesai</div>
                    <div class="time-value" id="bookingEnd">--:--</div>
                </div>
                <div class="text-center">
                    <div class="time-label">Durasi</div>
                    <div class="time-value text-success" id="bookingDuration">-</div>
                </div>
            </div>

            <!-- Peringatan bentrok -->
            <div class="alert alert-danger border-0 rounded-3 mt-3 mb-0 d-none" id="bentrokWarning">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-x-circle-fill"></i>
                    <span id="bentrokWarningText">Jadwal ini bentrok dengan booking yang sudah ada!</span>
                </div>
            </div>
        </div>

        <!-- Jadwal Hari Ini -->
        @if(isset($bookingsToday) && $bookingsToday->count() > 0)
        <div class="card p-4 rounded-4 border-0 shadow-sm mt-4" style="border-left: 4px solid #ef4444 !important;">
            <h6 class="fw-bold mb-3">
                <i class="bi bi-exclamation-triangle-fill text-danger me-2"></i>
                Jadwal Sudah Dipesan Hari Ini
            </h6>
            <p class="text-muted small mb-3">Slot waktu berikut <strong>tidak tersedia</strong> untuk booking baru:</p>
            <div class="d-flex flex-column gap-2">
                @foreach($bookingsToday as $b)
                    @php
                        $isAktif = $b->status === 'Terkonfirmasi';
                    @endphp
                    <div class="d-flex align-items-center justify-content-between px-3 py-2 rounded-3"
                         style="{{ $isAktif ? 'background:rgba(220,38,38,0.08); border:1px solid rgba(220,38,38,0.2);' : 'background:rgba(234,179,8,0.08); border:1px solid rgba(234,179,8,0.2);' }}">
                        <span class="fw-semibold">
                            <i class="bi {{ $isAktif ? 'bi-play-circle-fill text-danger' : 'bi-clock text-warning' }} me-2"></i>
                            {{ substr($b->jam_mulai, 0, 5) }} – {{ substr($b->jam_selesai, 0, 5) }}
                        </span>
                        <span class="badge {{ $isAktif ? 'bg-danger' : 'bg-warning text-dark' }}">
                            {{ $isAktif ? 'Berlangsung' : 'Pending' }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>

    <!-- Sidebar Ringkasan -->
    <div class="col-md-4">
        <div class="card p-4 rounded-4 border-0 shadow-sm" style="position: sticky; top: 20px;">
            <h6 class="fw-bold mb-3">Ringkasan Booking</h6>

            <small class="text-muted">Lapangan</small>
            <p class="fw-semibold mb-2">{{ $lapangan->nama_lapangan }}</p>

            <small class="text-muted">Tanggal</small>
            <p class="fw-semibold mb-2" id="summaryDate">-</p>

            <small class="text-muted">Waktu</small>
            <p class="fw-semibold mb-2" id="summaryTime">Belum dipilih durasi</p>

            <hr>

            <div class="summary-item">
                <small>Harga per jam</small>
                <small>Rp {{ number_format($hargaPerJam, 0, ',', '.') }}</small>
            </div>

            <div class="summary-item">
                <small>Durasi</small>
                <small id="summaryDurasi">- jam</small>
            </div>

            <div class="summary-item">
                <small>Subtotal</small>
                <small id="summarySubtotal">Rp 0</small>
            </div>

            @if(isset($promo))
                <div class="summary-item text-danger" id="summaryDiskonRow" style="display: none;">
                    <small>{{ $promo->nama_promo }} ({{ $promo->diskon }}%)</small>
                    <small id="summaryDiskon">-Rp 0</small>
                </div>
            @endif

            <div class="summary-divider"></div>

            <div class="d-flex justify-content-between align-items-center">
                <h6 class="mb-0">Total</h6>
                <h5 class="text-success fw-bold mb-0" id="summaryTotal">Rp 0</h5>
            </div>

            <button id="btnBayar" class="btn btn-success w-100 mt-3 rounded-3 py-2" disabled>
                <i class="bi bi-lightning-fill me-1"></i> Booking Sekarang →
            </button>

            <small class="text-muted text-center d-block mt-2">
                <i class="bi bi-shield-check me-1"></i>Jam dihitung otomatis dari waktu saat ini
            </small>
        </div>
    </div>
</div>

<!-- Modal Struk -->
<div class="modal fade" id="modalStruk" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-body p-4">
                <div class="text-center mb-4">
                    <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width:60px;height:60px;">
                        <i class="bi bi-check-lg fs-3"></i>
                    </div>

                    <h4 class="fw-bold mb-1">Struk Booking</h4>
                    <small class="text-muted">Periksa detail booking Anda</small>
                </div>

                <div class="p-3 rounded-4 mb-3" style="background:#f4fff9;">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Nama</span>
                        <strong>{{ Auth::user()->name }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Lapangan</span>
                        <strong>{{ $lapangan->nama_lapangan }}</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Tanggal</span>
                        <strong id="strukTanggal">-</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Waktu</span>
                        <strong id="strukWaktu">-</strong>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span>Durasi</span>
                        <strong id="strukDurasi">-</strong>
                    </div>

                    @if(isset($promo))
                        <div class="d-flex justify-content-between text-danger mb-2" id="strukDiskonContainer" style="display: none;">
                            <span>Promo</span>
                            <strong>{{ $promo->nama_promo }} -{{ $promo->diskon }}%</strong>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between mb-2">
                        <span>Status</span>
                        <span class="badge bg-warning text-dark">Menunggu Pembayaran</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <h6>Total Bayar</h6>
                        <h5 class="text-success fw-bold" id="strukTotal">Rp 0</h5>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-light w-50 rounded-3" data-bs-dismiss="modal">
                        Tutup
                    </button>

                    <button class="btn btn-success w-50 rounded-3"
                            data-bs-dismiss="modal"
                            data-bs-toggle="modal"
                            data-bs-target="#modalPembayaran">
                        Bayar Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pembayaran -->
<form action="{{ route('user.booking.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="hidden" name="lapangan_id" value="{{ $id }}">
    <input type="hidden" name="tanggal" id="inputTanggal">
    <input type="hidden" name="jam_mulai" id="inputJamMulai">
    <input type="hidden" name="jam_selesai" id="inputJamSelesai">
    <input type="hidden" name="durasi" id="inputDurasi">
    <input type="hidden" name="total_harga" id="inputTotalHarga" value="0">

    <div class="modal fade" id="modalPembayaran" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4">
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <div class="bg-success text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                             style="width:60px;height:60px;">
                            <i class="bi bi-credit-card fs-3"></i>
                        </div>

                        <h4 class="fw-bold mb-1">Pembayaran Booking</h4>
                        <small class="text-muted">Upload bukti pembayaran untuk verifikasi admin</small>
                    </div>

                    <div class="p-3 rounded-4 mb-3" style="background:#f4fff9;">
                        <small class="text-muted">Total Pembayaran</small>
                        <h3 class="text-success fw-bold mb-0" id="bayarTotal">Rp 0</h3>

                        @if(isset($promo))
                            <small class="text-danger" id="bayarDiskonText" style="display: none;">
                                Sudah termasuk diskon {{ $promo->diskon }}%
                            </small>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-control">
                            <option value="Transfer Bank - BCA">Transfer Bank - BCA</option>
                            <option value="Transfer Bank - Mandiri">Transfer Bank - Mandiri</option>
                            <option value="QRIS">QRIS</option>
                            <option value="E-Wallet">E-Wallet</option>
                        </select>
                    </div>

                    <div class="p-3 rounded-4 mb-3" style="background:#f8f9fa;">
                        <small class="text-muted">Nomor Rekening</small>
                        <h5 class="fw-bold mb-0">1234567890</h5>
                        <small>a.n Narasa Badminton</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Upload Bukti Pembayaran</label>
                        <input type="file" name="bukti_pembayaran" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-success w-100 rounded-3">
                        Kirim Bukti Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    // CONFIG
    const JAM_BUKA = 6;  // 06:00
    const JAM_TUTUP = 22; // 22:00
    const hargaPerJam = {{ $hargaPerJam }};
    const diskonPersen = {{ $diskonPersen }};

    // Data booking hari ini dari server (untuk cek bentrok di frontend)
    const bookingsToday = @json($bookingsToday ?? []);

    // ELEMENTS
    const liveClock = document.getElementById('liveClock');
    const liveDate = document.getElementById('liveDate');
    const btnBayar = document.getElementById('btnBayar');
    const timeInfoCard = document.getElementById('timeInfoCard');
    const closedWarning = document.getElementById('closedWarning');
    const closedWarningText = document.getElementById('closedWarningText');
    const durationCards = document.querySelectorAll('.duration-card');

    // STATE
    let selectedDurasi = 0;
    let currentTime = new Date();

    const namaBulan = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    const namaHari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
    }

    function padZero(n) {
        return String(n).padStart(2, '0');
    }

    function formatTime(date) {
        return padZero(date.getHours()) + ':' + padZero(date.getMinutes()) + ':' + padZero(date.getSeconds());
    }

    function formatTimeShort(date) {
        return padZero(date.getHours()) + ':' + padZero(date.getMinutes());
    }

    function formatTanggalIndo(date) {
        return date.getDate() + ' ' + namaBulan[date.getMonth()] + ' ' + date.getFullYear();
    }

    function formatTanggalLengkap(date) {
        return namaHari[date.getDay()] + ', ' + formatTanggalIndo(date);
    }

    function isWeekend(date) {
        const day = date.getDay();
        return day === 0 || day === 6;
    }

    // Cek apakah dalam jam operasional
    function isOperationalHour(date) {
        const hours = date.getHours();
        const minutes = date.getMinutes();
        const totalMinutes = hours * 60 + minutes;
        return totalMinutes >= JAM_BUKA * 60 && totalMinutes < JAM_TUTUP * 60;
    }

    // Cek apakah durasi bisa dipilih (selama masih dalam jam operasional)
    function isDurationFit(date, durasi) {
        // Selama waktu mulai masih dalam jam operasional, durasi apapun boleh dipilih
        return isOperationalHour(date);
    }

    // Update live clock
    function updateClock() {
        currentTime = new Date();
        liveClock.textContent = formatTime(currentTime);
        liveDate.textContent = formatTanggalLengkap(currentTime);

        // Update status jam operasional
        const isOpen = isOperationalHour(currentTime);

        if (!isOpen) {
            closedWarning.classList.add('show');
            closedWarningText.textContent = 'Diluar jam operasional (06:00 - 22:00). Booking tidak dapat dilakukan saat ini.';
            durationCards.forEach(c => c.classList.add('disabled'));
            btnBayar.disabled = true;
        } else {
            closedWarning.classList.remove('show');
            durationCards.forEach(c => c.classList.remove('disabled'));

            // Update availability per durasi
            updateDurationAvailability();
        }

        // Update booking time jika durasi sudah dipilih
        if (selectedDurasi > 0 && isOpen) {
            updateBookingTime();
        }
    }

    function updateDurationAvailability() {
        [1, 2, 3].forEach(dur => {
            const card = document.getElementById('dur' + dur);
            if (!isDurationFit(currentTime, dur)) {
                card.classList.add('disabled');
                if (selectedDurasi === dur) {
                    resetSelection();
                }
            } else {
                card.classList.remove('disabled');
            }
        });
    }

    function updateBookingTime() {
        const startTime = new Date();
        const endTime = new Date(startTime.getTime() + selectedDurasi * 60 * 60 * 1000);

        document.getElementById('bookingStart').textContent = formatTimeShort(startTime);
        document.getElementById('bookingEnd').textContent = formatTimeShort(endTime);
        document.getElementById('bookingDuration').textContent = selectedDurasi + ' Jam';

        // Update summary
        document.getElementById('summaryTime').textContent = formatTimeShort(startTime) + ' - ' + formatTimeShort(endTime);

        // Cek bentrok dengan jadwal yang sudah ada
        checkBentrok(startTime, endTime);
    }

    // Cek bentrok jadwal di frontend
    function timeToMinutes(timeStr) {
        const parts = timeStr.split(':');
        return parseInt(parts[0]) * 60 + parseInt(parts[1]);
    }

    function checkBentrok(startTime, endTime) {
        const startMin = startTime.getHours() * 60 + startTime.getMinutes();
        const endMin   = endTime.getHours() * 60 + endTime.getMinutes();

        const bentrokWarning = document.getElementById('bentrokWarning');
        if (!bentrokWarning) return;

        // Cek apakah ada booking yang overlap
        const isBentrok = bookingsToday.some(b => {
            const bStart = timeToMinutes(b.jam_mulai);
            const bEnd   = timeToMinutes(b.jam_selesai);
            // Overlap jika: startMin < bEnd && endMin > bStart
            return startMin < bEnd && endMin > bStart;
        });

        if (isBentrok) {
            bentrokWarning.classList.remove('d-none');
            btnBayar.disabled = true;
        } else {
            bentrokWarning.classList.add('d-none');
            if (selectedDurasi > 0 && isOperationalHour(currentTime)) {
                btnBayar.disabled = false;
            }
        }
    }

    function resetSelection() {
        selectedDurasi = 0;
        durationCards.forEach(c => c.classList.remove('active'));
        timeInfoCard.style.display = 'none';
        btnBayar.disabled = true;

        document.getElementById('summaryTime').textContent = 'Belum dipilih durasi';
        document.getElementById('summaryDurasi').textContent = '- jam';
        document.getElementById('summarySubtotal').textContent = 'Rp 0';
        document.getElementById('summaryTotal').textContent = 'Rp 0';

        hideDiskon();
    }

    function hideDiskon() {
        const diskonRow = document.getElementById('summaryDiskonRow');
        if (diskonRow) diskonRow.style.display = 'none';

        const strukDiskon = document.getElementById('strukDiskonContainer');
        if (strukDiskon) strukDiskon.style.display = 'none';

        const bayarDiskon = document.getElementById('bayarDiskonText');
        if (bayarDiskon) bayarDiskon.style.display = 'none';
    }

    function hitungHarga(durasi) {
        const subtotal = hargaPerJam * durasi;
        const weekend = isWeekend(currentTime);
        let potongan = 0;
        let total = subtotal;

        if (weekend && diskonPersen > 0) {
            potongan = subtotal * diskonPersen / 100;
            total = subtotal - potongan;

            const diskonRow = document.getElementById('summaryDiskonRow');
            if (diskonRow) {
                diskonRow.style.display = 'flex';
                document.getElementById('summaryDiskon').textContent = '-Rp ' + formatRupiah(potongan);
            }

            const strukDiskon = document.getElementById('strukDiskonContainer');
            if (strukDiskon) strukDiskon.style.display = 'flex';

            const bayarDiskon = document.getElementById('bayarDiskonText');
            if (bayarDiskon) bayarDiskon.style.display = 'block';
        } else {
            hideDiskon();
        }

        // Update semua harga
        document.getElementById('summaryDurasi').textContent = durasi + ' jam';
        document.getElementById('summarySubtotal').textContent = 'Rp ' + formatRupiah(subtotal);
        document.getElementById('summaryTotal').textContent = 'Rp ' + formatRupiah(total);
        document.getElementById('inputTotalHarga').value = Math.round(total);
    }

    // Event: Klik durasi
    durationCards.forEach(card => {
        card.addEventListener('click', function () {
            if (this.classList.contains('disabled')) return;

            durationCards.forEach(c => c.classList.remove('active'));
            this.classList.add('active');

            selectedDurasi = parseInt(this.dataset.durasi);

            // Show time info
            timeInfoCard.style.display = 'block';
            updateBookingTime();
            hitungHarga(selectedDurasi);

            // Update summary date
            document.getElementById('summaryDate').textContent = formatTanggalIndo(currentTime);

            // Enable button
            btnBayar.disabled = false;

            // Store durasi
            document.getElementById('inputDurasi').value = selectedDurasi;
        });
    });

    // Event: Klik Booking Sekarang
    btnBayar.addEventListener('click', function () {
        // Ambil waktu saat tombol diklik (bukan waktu pilih durasi)
        const now = new Date();
        const endTime = new Date(now.getTime() + selectedDurasi * 60 * 60 * 1000);

        const tanggalIndo = formatTanggalIndo(now);
        const jamMulai = formatTimeShort(now);
        const jamSelesai = formatTimeShort(endTime);

        // Fill hidden inputs
        document.getElementById('inputTanggal').value = tanggalIndo;
        document.getElementById('inputJamMulai').value = jamMulai;
        document.getElementById('inputJamSelesai').value = jamSelesai;

        // Fill struk modal
        document.getElementById('strukTanggal').textContent = tanggalIndo;
        document.getElementById('strukWaktu').textContent = jamMulai + ' - ' + jamSelesai;
        document.getElementById('strukDurasi').textContent = selectedDurasi + ' Jam';
        document.getElementById('strukTotal').textContent = document.getElementById('summaryTotal').textContent;

        // Fill bayar modal
        document.getElementById('bayarTotal').textContent = document.getElementById('summaryTotal').textContent;

        // Recalculate harga based on actual click time
        hitungHarga(selectedDurasi);

        const modal = new bootstrap.Modal(document.getElementById('modalStruk'));
        modal.show();
    });

    // Start clock
    updateClock();
    setInterval(updateClock, 1000);
</script>

@endsection