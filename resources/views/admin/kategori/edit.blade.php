
@extends('layouts.admin')

@section('title', 'Edit Kategori')

@section('content')
<div class="page-heading">
    <div>
        <h4>Edit Kategori</h4>
        <p>Perbarui informasi kategori barang.</p>
    </div>
    <a href="{{ route('admin.kategori.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="panel" style="max-width:750px">
    <form action="{{ route('admin.kategori.update', $item->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
            <input type="text" name="nama" value="{{ old('nama', $item->nama) }}"
                   class="form-control @error('nama') is-invalid @enderror" required>
            @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $item->deskripsi) }}</textarea>
        </div>

        <button class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Simpan Perubahan
        </button>
        <a href="{{ route('admin.kategori.index') }}" class="btn btn-light border">Batal</a>
    </form>
</div>
@endsection
