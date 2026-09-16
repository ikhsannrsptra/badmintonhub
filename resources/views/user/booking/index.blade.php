@extends('user.layouts.app')

@section('content')

@if(session('error'))
    <div class="alert alert-danger rounded-4 border-0 shadow-sm mb-4">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>
                <strong>Jadwal Bentrok!</strong><br>
                {{ session('error') }}
            </div>
        </div>
    </div>
@endif

@php
    $hargaPerJam = $lapangan->harga_per_jam;
    $durasi = 2;
    $hargaAwal = $hargaPerJam * $durasi;
    $diskonPersen = isset($promo) ? $promo->diskon : 0;
@endphp

<style>
    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 10px;
    }

    .tanggal-item {
        height: 45px;
        border: 1px solid #dee2e6;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        background: white;
        transition: .2s;
        font-weight: 500;
    }

    .tanggal-item:hover,
    .tanggal-item.active {
        background: #12bd7a;
        color: white;
        border-color: #12bd7a;
    }

    .waktu-item {
        cursor: pointer;
        transition: .25s;
        border: 1px solid #dee2e6;
        background: white;
        font-weight: 500;
        min-height: 54px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .waktu-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(0,0,0,.08);
    }

    .waktu-item.active {
        background: #198754 !important;
        color: white !important;
        border-color: #198754;
    }

    .waktu-item.booked {
        background: #ffe5e5 !important;
        border-color: #ffb3b3 !important;
        color: #dc3545 !important;
        cursor: not-allowed;
    }

    .waktu-item.booked:hover {
        transform: none;
        box-shadow: none;
    }

    .legend-box {
        width: 18px;
        height: 18px;
        border-radius: 6px;
    }
</style>

<div class="mb-4">
    <a href="{{ route('user.lapangan') }}" class="btn btn-light rounded-pill px-4 py-2 shadow-sm mb-4 fw-bold text-success d-inline-flex align-items-center" style="transition: all 0.3s ease;">
        <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Lapangan
    </a>

    <h2 class="fw-bolder mb-1" style="color: #0a1f12; letter-spacing: -1px; font-size: 2.2rem;">Booking Lapangan</h2>
    <p style="color: #1e3a28; font-size: 1.05rem; opacity: 0.9;">Pilih tanggal dan waktu yang Anda inginkan untuk bermain</p>
</div>

<div class="row g-4">
    <div class="col-md-8">

        <div class="card p-3 rounded-4 mb-4 border-0 shadow-sm">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $lapangan->gambar ? asset('storage/' . $lapangan->gambar) : 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=900&q=80' }}"
                     style="width:70px;height:60px;object-fit:cover;border-radius:10px;">

                <div>
                    <h6 class="fw-bold mb-1">{{ $lapangan->nama_lapangan }}</h6>
                    <small class="text-muted">{{ $lapangan->kapasitas ?? '2-4' }} pemain</small>
                </div>
            </div>
        </div>

        <div class="card p-4 rounded-4 mb-4 border-0 shadow-sm">
            <h6 class="fw-bold mb-3">Pilih Tanggal</h6>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <button type="button" class="btn btn-light btn-sm" id="prevMonth">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <span class="fw-semibold" id="monthYear"></span>

                <button type="button" class="btn btn-light btn-sm" id="nextMonth">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

            <div class="row text-center text-muted small mb-2">
                <div class="col">Min</div>
                <div class="col">Sen</div>
                <div class="col">Sel</div>
                <div class="col">Rab</div>
                <div class="col">Kam</div>
                <div class="col">Jum</div>
                <div class="col">Sab</div>
            </div>

            <div class="calendar-grid" id="calendarDays"></div>
        </div>

        <div class="card p-4 rounded-4 border-0 shadow-sm">
            <h6 class="fw-bold mb-3">Pilih Waktu</h6>

            <div class="d-flex gap-4 align-items-center mb-3 small">
                <div class="d-flex align-items-center gap-2">
                    <div class="legend-box bg-success"></div>
                    <span>Tersedia</span>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <div class="legend-box" style="background:#ffe5e5;border:1px solid #ffb3b3;"></div>
                    <span>Sudah Dibooking</span>
                </div>
            </div>

            <div class="row g-3">
                @foreach([
                    '06:00 - 08:00',
                    '08:00 - 10:00',
                    '10:00 - 12:00',
                    '12:00 - 14:00',
                    '14:00 - 16:00',
                    '16:00 - 18:00',
                    '18:00 - 20:00',
                    '20:00 - 22:00'
                ] as $jam)
                    <div class="col-md-6">
                        <div class="waktu-item rounded-3 p-2 text-center"
                             data-waktu="{{ $jam }}">
                            {{ $jam }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <div class="col-md-4">
        <div class="card p-4 rounded-4 border-0 shadow-sm">
            <h6 class="fw-bold mb-3">Ringkasan Booking</h6>

            <small class="text-muted">Tanggal</small>
            <p class="fw-semibold mb-2" id="tanggalText">Belum dipilih</p>

            <small class="text-muted">Waktu</small>
            <p class="fw-semibold mb-2" id="waktuText">Belum dipilih</p>

            <hr>

            <div class="d-flex justify-content-between">
                <small>Harga per jam</small>
                <small>Rp {{ number_format($hargaPerJam, 0, ',', '.') }}</small>
            </div>

            <div class="d-flex justify-content-between">
                <small>Durasi</small>
                <small>{{ $durasi }} jam</small>
            </div>

            <div class="d-flex justify-content-between">
                <small>Harga Awal</small>
                <small>Rp {{ number_format($hargaAwal, 0, ',', '.') }}</small>
            </div>

            @if(isset($promo))
                <div class="d-flex justify-content-between text-danger mt-2" id="diskonContainer" style="display: none;">
                    <small>{{ $promo->nama_promo }} ({{ $promo->diskon }}%)</small>
                    <small id="diskonText">-Rp 0</small>
                </div>
            @endif

            <hr>

            <div class="d-flex justify-content-between">
                <h6>Total</h6>
                <h5 class="text-success fw-bold" id="totalBayarText">
                    Rp {{ number_format($hargaAwal, 0, ',', '.') }}
                </h5>
            </div>

            <button id="btnBayar" class="btn btn-success w-100 mt-3 rounded-3" disabled>
                Lanjut ke Pembayaran →
            </button>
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
                        <h5 class="text-success fw-bold" id="strukTotalBayarText">
                            Rp {{ number_format($hargaAwal, 0, ',', '.') }}
                        </h5>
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
    <input type="hidden" name="total_harga" id="inputTotalHarga" value="{{ $hargaAwal }}">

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
                        <h3 class="text-success fw-bold mb-0" id="bayarTotalText">
                            Rp {{ number_format($hargaAwal, 0, ',', '.') }}
                        </h3>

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
                        <small>a.n BadmintonHub</small>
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
    const calendarDays = document.getElementById('calendarDays');
    const monthYear = document.getElementById('monthYear');
    const tanggalText = document.getElementById('tanggalText');
    const waktuText = document.getElementById('waktuText');
    const btnBayar = document.getElementById('btnBayar');
    const waktuItems = document.querySelectorAll('.waktu-item');
    const strukTanggal = document.getElementById('strukTanggal');
    const strukWaktu = document.getElementById('strukWaktu');

    const bookedSlots = @json($bookedSlots ?? []);

    let currentDate = new Date();

    const namaBulan = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    const hargaAwal = {{ $hargaAwal }};
    const diskonPersen = {{ $diskonPersen }};

    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
    }

    function hitungPromo(isWeekend) {
        let potongan = 0;
        let finalTotal = hargaAwal;

        if (isWeekend && diskonPersen > 0) {
            potongan = hargaAwal * diskonPersen / 100;
            finalTotal = hargaAwal - potongan;

            if (document.getElementById('diskonContainer')) {
                document.getElementById('diskonContainer').style.display = 'flex';
                document.getElementById('diskonText').innerText = '-Rp ' + formatRupiah(potongan);
            }

            if (document.getElementById('strukDiskonContainer')) {
                document.getElementById('strukDiskonContainer').style.display = 'flex';
            }

            if (document.getElementById('bayarDiskonText')) {
                document.getElementById('bayarDiskonText').style.display = 'block';
            }
        } else {
            if (document.getElementById('diskonContainer')) {
                document.getElementById('diskonContainer').style.display = 'none';
            }

            if (document.getElementById('strukDiskonContainer')) {
                document.getElementById('strukDiskonContainer').style.display = 'none';
            }

            if (document.getElementById('bayarDiskonText')) {
                document.getElementById('bayarDiskonText').style.display = 'none';
            }
        }

        const formatTotal = 'Rp ' + formatRupiah(finalTotal);

        document.getElementById('totalBayarText').innerText = formatTotal;
        document.getElementById('strukTotalBayarText').innerText = formatTotal;
        document.getElementById('bayarTotalText').innerText = formatTotal;
        document.getElementById('inputTotalHarga').value = Math.round(finalTotal);
    }

    function formatTanggalKey(year, month, day) {
        const bulan = String(month + 1).padStart(2, '0');
        const tanggal = String(day).padStart(2, '0');

        return `${year}-${bulan}-${tanggal}`;
    }

    function resetWaktu() {
        waktuItems.forEach(slot => {
            slot.classList.remove('booked', 'active');
            slot.innerHTML = slot.dataset.waktu;
        });

        waktuText.innerText = 'Belum dipilih';
        btnBayar.disabled = true;
    }

    function cekSlotTerbooking(tanggalKey) {
        resetWaktu();

        if (!bookedSlots[tanggalKey]) {
            return;
        }

        bookedSlots[tanggalKey].forEach(booked => {
            waktuItems.forEach(slot => {
                const waktu = slot.dataset.waktu.split(' - ');
                const mulai = waktu[0];
                const selesai = waktu[1];

                if (mulai === booked.jam_mulai && selesai === booked.jam_selesai) {
                    slot.classList.add('booked');

                    slot.innerHTML = `
                        <div>
                            <div>${slot.dataset.waktu}</div>
                            <small class="fw-bold text-danger">Sudah Dibooking</small>
                        </div>
                    `;
                }
            });
        });
    }

    function renderCalendar() {
        calendarDays.innerHTML = '';

        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();

        monthYear.innerText = `${namaBulan[month]} ${year}`;

        const firstDay = new Date(year, month, 1).getDay();
        const totalDays = new Date(year, month + 1, 0).getDate();

        for (let i = 0; i < firstDay; i++) {
            calendarDays.innerHTML += `<div></div>`;
        }

        for (let day = 1; day <= totalDays; day++) {
            const fullDate = `${day} ${namaBulan[month]} ${year}`;
            const dateObj = new Date(year, month, day);
            const dayOfWeek = dateObj.getDay();

            calendarDays.innerHTML += `
                <div class="tanggal-item"
                     data-tanggal="${fullDate}"
                     data-day="${dayOfWeek}"
                     data-date="${formatTanggalKey(year, month, day)}">
                    ${day}
                </div>
            `;
        }

        document.querySelectorAll('.tanggal-item').forEach(item => {
            item.addEventListener('click', function () {
                document.querySelectorAll('.tanggal-item').forEach(t => t.classList.remove('active'));

                this.classList.add('active');
                tanggalText.innerText = this.dataset.tanggal;

                const isWeekend = (this.dataset.day == 0 || this.dataset.day == 6);

                hitungPromo(isWeekend);
                cekSlotTerbooking(this.dataset.date);
                cekPilihan();
            });
        });
    }

    document.getElementById('prevMonth').addEventListener('click', function () {
        currentDate.setMonth(currentDate.getMonth() - 1);
        renderCalendar();
        resetWaktu();
    });

    document.getElementById('nextMonth').addEventListener('click', function () {
        currentDate.setMonth(currentDate.getMonth() + 1);
        renderCalendar();
        resetWaktu();
    });

    waktuItems.forEach(item => {
        item.addEventListener('click', function () {
            if (this.classList.contains('booked')) {
                return;
            }

            waktuItems.forEach(w => w.classList.remove('active'));

            this.classList.add('active');
            waktuText.innerText = this.dataset.waktu;

            cekPilihan();
        });
    });

    function cekPilihan() {
        if (tanggalText.innerText !== 'Belum dipilih' && waktuText.innerText !== 'Belum dipilih') {
            btnBayar.disabled = false;
        } else {
            btnBayar.disabled = true;
        }
    }

    btnBayar.addEventListener('click', function () {
        strukTanggal.innerText = tanggalText.innerText;
        strukWaktu.innerText = waktuText.innerText;

        document.getElementById('inputTanggal').value = tanggalText.innerText;

        let waktu = waktuText.innerText.split(' - ');
        document.getElementById('inputJamMulai').value = waktu[0];
        document.getElementById('inputJamSelesai').value = waktu[1];

        const modal = new bootstrap.Modal(document.getElementById('modalStruk'));
        modal.show();
    });

    renderCalendar();
</script>

@endsection