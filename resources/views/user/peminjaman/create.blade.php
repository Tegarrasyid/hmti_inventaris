
@extends('layouts.user')

@section('title', 'Ajukan Peminjaman')

@section('content')

<div class="mb-4">
    <a href="{{ route('user.barang.index') }}"
       class="text-secondary text-decoration-none">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Barang
    </a>

    <h3 class="fw-bold mt-3 mb-1">Ajukan Peminjaman</h3>
    <p class="text-secondary mb-0">
        Lengkapi formulir berikut untuk mengajukan peminjaman barang HMTI.
    </p>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <div class="fw-bold mb-1">Pengajuan belum dapat dikirim:</div>
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('user.peminjaman.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    {{-- PILIH BARANG --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <div class="mb-3">
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-box-seam text-primary"></i>
                    Pilih Barang
                </h5>
                <p class="text-secondary small mb-0">
                    Pilih satu atau beberapa barang yang ingin dipinjam.
                </p>
            </div>

            <div class="row g-3">

                @forelse($barang as $item)
                    @php
                        $selected = collect(old('barang_ids', $barangTerpilih ? [$barangTerpilih] : []))
                            ->contains(fn ($id) => (int) $id === (int) $item->id);

                        $jumlahLama = old("jumlah.{$item->id}", 1);
                    @endphp

                    <div class="col-md-6">
                        <div class="select-item {{ $selected ? 'selected' : '' }}">

                            <div class="d-flex gap-3 align-items-center">

                                <div class="select-image">
                                    @if($item->foto)
                                        <img src="{{ asset('storage/' . $item->foto) }}"
                                             alt="{{ $item->nama }}">
                                    @else
                                        <i class="bi bi-box-seam"></i>
                                    @endif
                                </div>

                                <div class="flex-grow-1">
                                    <div class="fw-bold">{{ $item->nama }}</div>
                                    <small class="text-secondary">
                                        {{ $item->kode }} · {{ $item->kategori ?? 'Tanpa Kategori' }}
                                    </small>
                                    <div class="small mt-1">
                                        Stok tersedia:
                                        <strong>{{ $item->stok_tersedia }}</strong>
                                    </div>
                                </div>

                                <div>
                                    <input
                                        type="checkbox"
                                        class="form-check-input item-checkbox"
                                        name="barang_ids[]"
                                        value="{{ $item->id }}"
                                        data-id="{{ $item->id }}"
                                        {{ $selected ? 'checked' : '' }}
                                        {{ $item->stok_tersedia < 1 ? 'disabled' : '' }}
                                    >
                                </div>

                            </div>

                            <div class="quantity-area mt-3"
                                 id="quantity-area-{{ $item->id }}"
                                 style="{{ $selected ? '' : 'display:none;' }}">

                                <label class="form-label small fw-semibold">
                                    Jumlah yang dipinjam
                                </label>

                                <input
                                    type="number"
                                    name="jumlah[{{ $item->id }}]"
                                    id="jumlah-{{ $item->id }}"
                                    class="form-control form-control-sm quantity-input"
                                    min="1"
                                    max="{{ $item->stok_tersedia }}"
                                    value="{{ $jumlahLama }}"
                                    {{ $selected ? '' : 'disabled' }}
                                >
                            </div>

                            @if($item->stok_tersedia < 1)
                                <div class="small text-danger mt-2">
                                    Stok sedang habis.
                                </div>
                            @endif

                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-light border text-center">
                            Belum ada barang aktif yang bisa ditampilkan.
                        </div>
                    </div>
                @endforelse

            </div>

            <div class="mt-3">
                <span class="badge bg-primary-subtle text-primary">
                    <i class="bi bi-check-circle"></i>
                    <span id="selected-count">0</span> barang dipilih
                </span>
            </div>

        </div>
    </div>

    {{-- INFORMASI PEMINJAMAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">
                <i class="bi bi-calendar-check text-primary"></i>
                Informasi Peminjaman
            </h5>

            <div class="row g-3">

                <div class="col-md-12">
                    <label class="form-label fw-semibold">
                        Nama Penanggung Jawab
                    </label>
                    <input
                        type="text"
                        name="nama_penanggung_jawab"
                        class="form-control"
                        placeholder="Masukkan nama penanggung jawab"
                        value="{{ old('nama_penanggung_jawab', auth()->user()->name) }}"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Tanggal Peminjaman
                    </label>
                    <input
                        type="date"
                        name="tanggal_pinjam"
                        class="form-control"
                        min="{{ now()->toDateString() }}"
                        value="{{ old('tanggal_pinjam') }}"
                        required
                    >
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Rencana Tanggal Pengembalian
                    </label>
                    <input
                        type="date"
                        name="tanggal_rencana_kembali"
                        class="form-control"
                        min="{{ now()->addDay()->toDateString() }}"
                        value="{{ old('tanggal_rencana_kembali') }}"
                        required
                    >
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold">
                        Catatan Tambahan
                        <span class="text-secondary fw-normal">(Opsional)</span>
                    </label>
                    <textarea
                        name="catatan"
                        class="form-control"
                        rows="3"
                        placeholder="Tuliskan keperluan atau informasi tambahan..."
                    >{{ old('catatan') }}</textarea>
                </div>

            </div>

        </div>
    </div>

    {{-- UPLOAD SURAT --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-2">
                <i class="bi bi-file-earmark-arrow-up text-primary"></i>
                Surat Peminjaman
            </h5>

            <p class="text-secondary small">
                Unggah surat peminjaman sebagai dokumen pendukung.
                Format yang diterima: PDF, JPG, JPEG, atau PNG. Maksimal 5 MB.
            </p>

            <input
                type="file"
                name="surat"
                class="form-control"
                accept=".pdf,.jpg,.jpeg,.png"
                required
            >

        </div>
    </div>

    {{-- PERNYATAAN DAN TOMBOL --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <div class="form-check mb-3">
                <input
                    type="checkbox"
                    class="form-check-input"
                    id="persetujuan"
                    required
                >
                <label class="form-check-label small" for="persetujuan">
                    Saya bertanggung jawab atas barang yang dipinjam dan
                    bersedia mengembalikannya sesuai tanggal yang ditentukan.
                </label>
            </div>

            <div class="d-flex justify-content-end gap-2 flex-wrap">
                <a href="{{ route('user.barang.index') }}"
                   class="btn btn-outline-secondary px-4">
                    Batal
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-send"></i>
                    Kirim Pengajuan
                </button>
            </div>

        </div>
    </div>

</form>

@endsection

@push('styles')
<style>
    .select-item {
        border: 1px solid #e3eaf3;
        border-radius: 12px;
        padding: 14px;
        background: white;
        transition: .2s;
    }

    .select-item.selected {
        border: 1px solid #1765c1;
        background: #f4f8ff;
    }

    .select-image {
        width: 75px;
        height: 75px;
        min-width: 75px;
        border-radius: 9px;
        background: #edf4fc;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .select-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 5px;
    }

    .select-image i {
        font-size: 30px;
        color: #9ab6d8;
    }

    .item-checkbox {
        width: 20px;
        height: 20px;
        cursor: pointer;
    }
</style>
@endpush

@push('scripts')
<script>
    const checkboxes = document.querySelectorAll('.item-checkbox');
    const selectedCount = document.getElementById('selected-count');

    function updateSelectedItems() {
        let count = 0;

        checkboxes.forEach(function (checkbox) {
            const id = checkbox.dataset.id;
            const area = document.getElementById('quantity-area-' + id);
            const quantity = document.getElementById('jumlah-' + id);
            const card = checkbox.closest('.select-item');

            if (checkbox.checked) {
                count++;
                area.style.display = 'block';
                quantity.disabled = false;
                card.classList.add('selected');
            } else {
                area.style.display = 'none';
                quantity.disabled = true;
                card.classList.remove('selected');
            }
        });

        selectedCount.textContent = count;
    }

    checkboxes.forEach(function (checkbox) {
        checkbox.addEventListener('change', updateSelectedItems);
    });

    updateSelectedItems();
</script>
@endpush
