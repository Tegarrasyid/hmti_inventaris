
@extends('layouts.admin')

@section('title', 'Edit Barang')

@section('content')
<div class="page-heading">
    <div>
        <h4>Edit Barang</h4>
        <p>Perbarui informasi barang inventaris.</p>
    </div>
    <a href="{{ route('admin.barang.index') }}" class="btn btn-light border">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="panel">
    <form action="{{ route('admin.barang.update', $item->id) }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label fw-semibold">Kode Barang</label>
                <input type="text" name="kode" value="{{ old('kode', $item->kode) }}"
                       class="form-control @error('kode') is-invalid @enderror" required>
                @error('kode') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Nama Barang</label>
                <input type="text" name="nama" value="{{ old('nama', $item->nama) }}"
                       class="form-control @error('nama') is-invalid @enderror" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Kategori</label>
                <select name="kategori_id" class="form-select" required>
                    @foreach($kategori as $kat)
                        <option value="{{ $kat->id }}"
                            @selected(old('kategori_id', $item->kategori_id) == $kat->id)>
                            {{ $kat->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Lokasi Penyimpanan</label>
                <input type="text" name="lokasi"
                       value="{{ old('lokasi', $item->lokasi) }}" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Kondisi Barang</label>
                <select name="kondisi" class="form-select" required>
                    <option value="good" @selected(old('kondisi', $item->kondisi) === 'good')>Baik</option>
                    <option value="damaged" @selected(old('kondisi', $item->kondisi) === 'damaged')>Rusak</option>
                    <option value="maintenance" @selected(old('kondisi', $item->kondisi) === 'maintenance')>Dalam Perawatan</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-semibold">Status Barang</label>
                <select name="aktif" class="form-select" required>
                    <option value="1" @selected((string) old('aktif', (int) $item->aktif) === '1')>Aktif</option>
                    <option value="0" @selected((string) old('aktif', (int) $item->aktif) === '0')>Nonaktif</option>
                </select>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Foto Saat Ini</label>
                @if($item->foto)
                    <div class="mb-2">
                        <img src="{{ asset('storage/'.$item->foto) }}"
                             alt="{{ $item->nama }}"
                             style="width:130px;height:110px;object-fit:cover;border-radius:9px">
                    </div>
                @else
                    <p class="text-secondary small">Belum ada foto.</p>
                @endif

                <label class="form-label">Ganti Foto (opsional)</label>
                <input type="file" name="foto" accept="image/*"
                       class="form-control @error('foto') is-invalid @enderror">
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <small class="text-secondary">Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.</small>
            </div>

            <div class="col-12">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="deskripsi" rows="4" class="form-control">{{ old('deskripsi', $item->deskripsi) }}</textarea>
            </div>
        </div>

        <div class="alert alert-info mt-4 mb-3">
            <i class="bi bi-info-circle me-1"></i>
            Stok tidak diubah melalui formulir edit ini agar jumlah stok tetap konsisten dengan transaksi peminjaman dan pengembalian.
        </div>

        <button class="btn btn-primary">
            <i class="bi bi-save me-1"></i> Simpan Perubahan
        </button>
        <a href="{{ route('admin.barang.index') }}" class="btn btn-light border">Batal</a>
    </form>
</div>
@endsection
