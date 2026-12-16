
@extends('layouts.admin')

@section('title', 'Tambah Barang')

@section('content')
<div class="page-heading">
    <div>
        <h4>Tambah Barang</h4>
        <p>Masukkan data barang inventaris baru.</p>
    </div>
    <a href="{{ route('admin.barang.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

@if($kategori->isEmpty())
    <div class="alert alert-warning">
        Belum ada kategori. Tambahkan kategori terlebih dahulu.
        <a href="{{ route('admin.kategori.create') }}">Tambah kategori</a>
    </div>
@else
<div class="panel">
    <form action="{{ route('admin.barang.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kode Barang <span class="text-danger">*</span></label>
                <input type="text" name="kode" value="{{ old('kode') }}"
                       class="form-control @error('kode') is-invalid @enderror"
                       placeholder="Contoh: HMTI-001" required>
                @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Barang <span class="text-danger">*</span></label>
                <input type="text" name="nama" value="{{ old('nama') }}"
                       class="form-control @error('nama') is-invalid @enderror"
                       placeholder="Nama barang" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                    <option value="">Pilih kategori</option>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}" @selected(old('kategori_id') == $kat->id)>
                            {{ $kat->nama }}
                        </option>
                    @endforeach
                </select>
                @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Jumlah Stok <span class="text-danger">*</span></label>
                <input type="number" name="stok_total" value="{{ old('stok_total', 1) }}"
                       min="0" class="form-control @error('stok_total') is-invalid @enderror" required>
                @error('stok_total') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-secondary">Stok tersedia akan otomatis mengikuti jumlah ini.</small>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Kondisi Barang <span class="text-danger">*</span></label>
                <select name="kondisi" class="form-select" required>
                    <option value="good" @selected(old('kondisi', 'good') === 'good')>Baik</option>
                    <option value="damaged" @selected(old('kondisi') === 'damaged')>Rusak</option>
                    <option value="maintenance" @selected(old('kondisi') === 'maintenance')>Dalam Perawatan</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
                <input type="text" name="lokasi" value="{{ old('lokasi') }}"
                       class="form-control" placeholder="Contoh: Sekretariat HMTI">
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Foto Barang</label>
                <input type="file" name="foto" accept="image/*"
                       class="form-control @error('foto') is-invalid @enderror">
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-secondary">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="form-control"
                          placeholder="Keterangan tambahan barang...">{{ old('deskripsi') }}</textarea>
            </div>
        </div>

        <hr class="my-4">

        <button class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Simpan Barang
        </button>
        <a href="{{ route('admin.barang.index') }}" class="btn btn-light border">Batal</a>
    </form>
</div>
@endif
@endsection
