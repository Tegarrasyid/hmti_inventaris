
@extends('layouts.admin')

@section('title', 'Notifikasi')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Notifikasi</h4>
            <p class="text-muted mb-0">
                Informasi pengajuan peminjaman dan pengembalian barang.
            </p>
        </div>

        @if($jumlahBelumDibaca > 0)
            <form action="{{ route('admin.notifikasi.read-all') }}"
                  method="POST"
                  onsubmit="return confirm('Tandai semua notifikasi sebagai sudah dibaca?')">
                @csrf

                <button type="submit" class="btn btn-outline-primary">
                    <i class="bi bi-check2-all me-1"></i>
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- RINGKASAN --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small mb-1">
                        Total Notifikasi
                    </div>
                    <h3 class="fw-bold mb-0">
                        {{ $jumlahSemua }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small mb-1">
                        Belum Dibaca
                    </div>
                    <h3 class="fw-bold text-primary mb-0">
                        {{ $jumlahBelumDibaca }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.notifikasi.index') }}"
                  method="GET"
                  class="d-flex flex-wrap gap-2">

                <select name="status" class="form-select" style="max-width:250px">
                    <option value="">Semua Notifikasi</option>
                    <option value="belum_dibaca"
                        {{ request('status') === 'belum_dibaca' ? 'selected' : '' }}>
                        Belum Dibaca
                    </option>
                    <option value="sudah_dibaca"
                        {{ request('status') === 'sudah_dibaca' ? 'selected' : '' }}>
                        Sudah Dibaca
                    </option>
                </select>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i>
                    Filter
                </button>

                <a href="{{ route('admin.notifikasi.index') }}"
                   class="btn btn-light border">
                    Reset
                </a>
            </form>
        </div>
    </div>

    {{-- DAFTAR NOTIFIKASI --}}
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">

            @forelse($notifikasi as $item)

                @php
                    $data = $item->data;

                    $tipe = $data['tipe'] ?? 'info';

                    $icon = match($tipe) {
                        'success' => 'check-circle-fill',
                        'warning' => 'exclamation-triangle-fill',
                        'danger' => 'x-circle-fill',
                        default => 'info-circle-fill',
                    };

                    $warna = match($tipe) {
                        'success' => 'success',
                        'warning' => 'warning',
                        'danger' => 'danger',
                        default => 'primary',
                    };
                @endphp

                <div class="p-4 border-bottom {{ $item->read_at ? '' : 'bg-primary bg-opacity-10' }}">

                    <div class="d-flex align-items-start gap-3">

                        <div class="rounded-circle bg-{{ $warna }} bg-opacity-10
                                    text-{{ $warna }} d-flex align-items-center
                                    justify-content-center flex-shrink-0"
                             style="width:45px;height:45px;">
                            <i class="bi bi-{{ $icon }} fs-5"></i>
                        </div>

                        <div class="flex-grow-1">

                            <div class="d-flex justify-content-between flex-wrap gap-2">

                                <div>
                                    <h6 class="fw-bold mb-1">
                                        {{ $data['judul'] ?? 'Notifikasi' }}
                                    </h6>

                                    <p class="text-secondary mb-2">
                                        {{ $data['pesan'] ?? '-' }}
                                    </p>
                                </div>

                                @if(!$item->read_at)
                                    <span class="badge bg-primary align-self-start">
                                        Baru
                                    </span>
                                @else
                                    <span class="badge bg-secondary align-self-start">
                                        Sudah Dibaca
                                    </span>
                                @endif

                            </div>

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                </small>

                                <form action="{{ route('admin.notifikasi.read', $item->id) }}"
                                      method="POST">
                                    @csrf

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i>
                                        Lihat Detail
                                    </button>
                                </form>

                            </div>

                        </div>
                    </div>
                </div>

            @empty

                <div class="text-center py-5">
                    <i class="bi bi-bell-slash text-secondary"
                       style="font-size:45px;"></i>

                    <h6 class="fw-bold mt-3">
                        Belum Ada Notifikasi
                    </h6>

                    <p class="text-muted mb-0">
                        Notifikasi pengajuan anggota akan muncul di sini.
                    </p>
                </div>

            @endforelse

        </div>

        @if($notifikasi->hasPages())
            <div class="card-footer bg-white border-0 p-3">
                {{ $notifikasi->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
