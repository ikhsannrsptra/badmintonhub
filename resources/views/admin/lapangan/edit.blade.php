@extends('admin.layouts.app')

@section('content')
<h3 class="fw-bold mb-4">Edit Lapangan</h3>

<div class="card shadow-sm p-4">
    <form action="{{ route('lapangan.update', $lapangan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama Lapangan</label>
            <input type="text" name="nama_lapangan" class="form-control"
                   value="{{ $lapangan->nama_lapangan }}" required>
        </div>

        <div class="mb-3">
            <label>Tipe</label>
            <input type="text" name="tipe" class="form-control"
                   value="{{ $lapangan->tipe }}">
        </div>

        <div class="mb-3">
            <label>Harga Per Jam</label>
            <input type="number" name="harga_per_jam" class="form-control"
                   value="{{ $lapangan->harga_per_jam }}" required>
        </div>

        <div class="mb-3">
            <label>Kapasitas</label>
            <input type="number" name="kapasitas" class="form-control"
                   value="{{ $lapangan->kapasitas }}">
        </div>

        <div class="mb-3">
            <label>Fasilitas</label>
            <input type="text" name="fasilitas" class="form-control"
                   value="{{ $lapangan->fasilitas }}">
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="Aktif" {{ $lapangan->status == 'Aktif' ? 'selected' : '' }}>
                    Aktif
                </option>
                <option value="Maintenance" {{ $lapangan->status == 'Maintenance' ? 'selected' : '' }}>
                    Maintenance
                </option>
            </select>
        </div>

        <div class="mb-3">
            <label>Foto Lapangan</label>

            @if($lapangan->gambar)
                <div class="mb-2">
                    <img src="{{ asset('storage/' . $lapangan->gambar) }}"
                         style="width:180px;height:100px;object-fit:cover;border-radius:10px;">
                </div>
            @endif

            <input type="file" name="gambar" class="form-control">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
        </div>

        <button class="btn btn-success">Update</button>
        <a href="{{ route('lapangan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection