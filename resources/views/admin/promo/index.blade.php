@extends('admin.layouts.app')

@section('page-title', 'Promo & Membership')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Promo & Membership</h4>
        <small class="text-dark">Kelola promo dan paket membership</small>
    </div>

    <button class="btn text-white px-4" style="background:#475569; border-radius:10px;" data-bs-toggle="modal" data-bs-target="#modalTambahPromo">
        <i class="bi bi-plus-lg me-1"></i> Tambah Promo
    </button>
</div>

<div class="row g-4">
    @forelse($promos as $promo)
        <div class="col-md-4">
            <div class="card card-custom p-4 h-100">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="fw-bold mb-0">{{ $promo->nama_promo }}</h6>

                    @if($promo->status == 'Aktif')
                        <small class="text-success fw-semibold">Aktif</small>
                    @else
                        <small class="text-muted fw-semibold">Dinonaktifkan</small>
                    @endif
                </div>

                <h2 class="fw-bold text-success mb-0">{{ $promo->diskon }}%</h2>
                <small class="text-muted">Diskon</small>

                <div class="row g-2 mt-4">
                    <div class="col-6">
                        <button class="btn w-100 text-success" style="background:#e7fff3; border-radius:10px;" data-bs-toggle="modal" data-bs-target="#modalEditPromo{{ $promo->id }}">
                            Edit
                        </button>
                    </div>

                    <div class="col-6">
                        <form action="{{ route('promo.destroy', $promo->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button class="btn w-100 text-danger" style="background:#ffecec; border-radius:10px;" onclick="return confirm('Yakin hapus promo ini?')">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card card-custom p-5 text-center">
                <h6 class="fw-bold">Belum ada promo</h6>
                <p class="text-muted mb-0">Klik tombol Tambah Promo untuk membuat data baru.</p>
            </div>
        </div>
    @endforelse
</div>

<!-- Modal Tambah Promo -->
<div class="modal fade" id="modalTambahPromo" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Tambah Promo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('promo.store') }}" method="POST">
                @csrf

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Promo</label>
                        <input type="text" name="nama_promo" class="form-control" placeholder="Contoh: Diskon Weekend" required>
                    </div>

                    <div class="mb-3">
                        <label>Diskon (%)</label>
                        <input type="number" name="diskon" class="form-control" placeholder="Contoh: 20" required>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-success">Simpan Promo</button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($promos as $promo)
<!-- Modal Edit Promo -->
<div class="modal fade" id="modalEditPromo{{ $promo->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Promo</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('promo.update', $promo->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nama Promo</label>
                        <input type="text" name="nama_promo" class="form-control" value="{{ $promo->nama_promo }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Diskon (%)</label>
                        <input type="number" name="diskon" class="form-control" value="{{ $promo->diskon }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="Aktif" {{ $promo->status == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Nonaktif" {{ $promo->status == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-success">Update Promo</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@endsection