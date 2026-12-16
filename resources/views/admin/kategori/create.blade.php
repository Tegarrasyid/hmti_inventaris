
@extends('layouts.admin')

@section('title', 'Tambah Kategori')

@section('content')
<div class="page-heading">
    <div>
        <h4>Tambah Kategori</h4>
        <p>Tambahkan kategori inventaris baru.</p>
    </div>
    <a href="{{ route('admin.kategori.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="panel" style="max-width:750px">
    <form action="{{ route('admin.kategori.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
            <input type="text" name="nama" value="{{ old('nama') }}"
                   class="form-control @error('nama') is-invalid @enderror"
                   placeholder="Contoh: Elektronik" required>
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control"
                      placeholder="Deskripsi kategori (opsional)">{{ old('deskripsi') }}</textarea>
        </div>

        <button class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Simpan Kategori
        </button>
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-light border">Batal</a>
    </form>
</div>
@endsection
