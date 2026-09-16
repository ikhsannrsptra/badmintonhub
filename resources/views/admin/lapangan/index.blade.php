@extends('admin.layouts.app')

@section('page-title', 'Manajemen Lapangan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <h4 class="fw-bold mb-0">Manajemen Lapangan</h4>
        <small class="text-dark">Kelola semua lapangan badminton</small>
    </div>

    <button class="btn text-white px-4"
            style="background:#475569; border-radius:10px;"
            data-bs-toggle="modal"
            data-bs-target="#modalTambah">
        <i class="bi bi-plus-lg me-1"></i> Tambah Lapangan
    </button>
</div>

<div class="card card-custom p-4">
    <div class="mb-4">
        <input type="text" id="searchInput" class="form-control" placeholder="Cari lapangan..." style="height:46px; border-radius:12px;">
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0" id="dataTable">
            <thead style="background:#eafff4;">
                <tr>
                    <th>Foto</th>
                    <th>Nama Lapangan</th>
                    <th>Tipe</th>
                    <th>Harga/Jam</th>
                    <th>Kapasitas</th>
                    <th>Status</th>
                    <th width="110">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($lapangans as $lapangan)
                    <tr>
                        <td>
                            @if($lapangan->gambar)
                                <img src="{{ asset('storage/' . $lapangan->gambar) }}"
                                     style="width:60px;height:45px;object-fit:cover;border-radius:8px;">
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>

                        <td><strong>{{ $lapangan->nama_lapangan }}</strong></td>

                        <td>{{ $lapangan->tipe ?? '-' }}</td>

                        <td>
                            Rp {{ number_format($lapangan->harga_per_jam, 0, ',', '.') }}
                        </td>

                        <td>{{ $lapangan->kapasitas ?? '-' }} pemain</td>

                        <td>
                            @if($lapangan->status == 'Aktif')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-warning text-dark">Maintenance</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('lapangan.edit', $lapangan->id) }}" class="btn btn-sm btn-link text-primary">
                                <i class="bi bi-pencil-square"></i>
                            </a>

                            <form action="{{ route('lapangan.destroy', $lapangan->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button class="btn btn-sm btn-link text-danger" onclick="return confirm('Yakin hapus?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Belum ada data lapangan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header">
                <h5 class="fw-bold mb-0">Tambah Lapangan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <form action="{{ route('lapangan.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Nama Lapangan</label>
                            <input type="text" name="nama_lapangan" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Tipe</label>
                            <select name="tipe" class="form-control">
                                <option value="Premium">Premium</option>
                                <option value="Standard">Standard</option>
                                <option value="VIP">VIP</option>
                                <option value="Economy">Economy</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Harga Per Jam</label>
                            <input type="number" name="harga_per_jam" class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Kapasitas</label>
                            <input type="number" name="kapasitas" class="form-control">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Fasilitas</label>
                            <input type="text" name="fasilitas" class="form-control" placeholder="AC, Parking, Shower">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label>Status</label>
                            <select name="status" class="form-control">
                                <option value="Aktif">Aktif</option>
                                <option value="Maintenance">Maintenance</option>
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label>Foto Lapangan</label>
                            <input type="file" name="gambar" class="form-control">
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan Lapangan</button>
                </div>
            </form>
        </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const table = document.getElementById('dataTable');
        
        if (searchInput && table) {
            searchInput.addEventListener('keyup', function() {
                const searchTerm = this.value.toLowerCase();
                const rows = table.querySelectorAll('tbody tr');
                
                rows.forEach(row => {
                    const text = row.textContent.toLowerCase();
                    if (text.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        }
    });
</script>
@endsection