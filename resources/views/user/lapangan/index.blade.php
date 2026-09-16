@extends('user.layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Daftar Lapangan</h3>
        <p class="mb-0">Pilih lapangan favorit Anda dan booking sekarang</p>
    </div>

    <div class="bg-white px-3 py-2 rounded-pill shadow-sm">
        <i class="bi bi-person-circle text-success me-1"></i>
        {{ Auth::user()->name }}
    </div>
</div>

<div class="d-flex gap-3 mb-4">
    <input type="text" class="form-control" placeholder="Cari lapangan..." style="height:45px; border-radius:12px;">
    <button class="btn btn-success px-4 rounded-3">Semua</button>
    <button class="btn btn-light px-4 rounded-3">Tersedia</button>
</div>

<div class="row g-5">

    @forelse($lapangans as $lapangan)
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <div class="position-relative">
                    <img src="{{ $lapangan->gambar ? asset('storage/' . $lapangan->gambar) : 'https://images.unsplash.com/photo-1626224583764-f87db24ac4ea?auto=format&fit=crop&w=900&q=80' }}"
                         style="height:180px; width:100%; object-fit:cover;">

                    @if($lapangan->status == 'Aktif')
                        <span class="badge bg-success position-absolute top-0 end-0 m-3 rounded-pill">Tersedia</span>
                    @else
                        <span class="badge bg-warning text-dark position-absolute top-0 end-0 m-3 rounded-pill">Maintenance</span>
                    @endif
                </div>

                <div class="p-4">
                    <h6 class="fw-bold mb-2">{{ $lapangan->nama_lapangan }}</h6>

                    <small class="text-muted d-block mb-2">
                        <i class="bi bi-people"></i>
                        {{ $lapangan->kapasitas ?? '2-4' }} pemain
                    </small>

                    <small class="text-warning d-block mb-3">
                        <i class="bi bi-star-fill"></i> 4.8
                        <span class="text-muted">(124 review)</span>
                    </small>

                    <div class="mb-3">
                        @if($lapangan->fasilitas)
                            @foreach(explode(',', $lapangan->fasilitas) as $fasilitas)
                                <span class="badge bg-success-subtle text-success me-1">
                                    {{ trim($fasilitas) }}
                                </span>
                            @endforeach
                        @else
                            <span class="badge bg-light text-muted">Belum ada fasilitas</span>
                        @endif
                    </div>

                    <hr>

                    <small class="text-muted">Harga per jam</small>

                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">
                            Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}
                        </h5>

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
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                <h5 class="fw-bold">Belum ada lapangan tersedia</h5>
                <p class="text-muted mb-0">
                    Lapangan akan muncul setelah admin menambahkan data lapangan.
                </p>
            </div>
        </div>
    @endforelse

</div>

@endsection