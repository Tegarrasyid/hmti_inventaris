
@extends('layouts.user')

@section('title', 'Notifikasi')

@section('content')

<div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">Notifikasi</h3>
        <p class="text-secondary mb-0">
            Informasi terbaru mengenai aktivitas peminjaman barang kamu.
        </p>
    </div>

    @if($jumlahBelumDibaca > 0)
        <form action="{{ route('user.notifikasi.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-primary">
                <i class="bi bi-check2-all"></i>
                Tandai Semua Dibaca
            </button>
        </form>
    @endif
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- RINGKASAN --}}
<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="notification-stat">
            <div class="notification-stat-icon blue">
                <i class="bi bi-bell"></i>
            </div>
            <div>
                <small>Total Notifikasi</small>
                <h4>{{ $jumlahSemua }}</h4>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="notification-stat">
            <div class="notification-stat-icon orange">
                <i class="bi bi-envelope"></i>
            </div>
            <div>
                <small>Belum Dibaca</small>
                <h4>{{ $jumlahBelumDibaca }}</h4>
            </div>
        </div>
    </div>

</div>

{{-- FILTER --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('user.notifikasi.index') }}" method="GET">
            <div class="row g-2 align-items-end">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Filter Notifikasi</label>

                    <select name="status" class="form-select">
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
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel"></i> Terapkan
                    </button>

                    <a href="{{ route('user.notifikasi.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

{{-- DAFTAR NOTIFIKASI --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Pemberitahuan Terbaru</h5>
    </div>

    <div class="card-body p-0">

        @forelse($notifikasi as $item)

            @php
                $tipe = $item->data['tipe'] ?? 'info';

                $iconInfo = [
                    'success' => ['check-circle-fill', 'success'],
                    'danger' => ['x-circle-fill', 'danger'],
                    'warning' => ['exclamation-circle-fill', 'warning'],
                    'info' => ['info-circle-fill', 'primary'],
                ][$tipe] ?? ['bell-fill', 'primary'];
            @endphp

            <div class="notification-item {{ $item->read_at ? '' : 'unread' }}">

                <div class="notification-icon text-{{ $iconInfo[1] }}">
                    <i class="bi bi-{{ $iconInfo[0] }}"></i>
                </div>

                <div class="notification-content">

                    <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap">

                        <div>
                            <h6 class="fw-bold mb-1">
                                {{ $item->data['judul'] ?? 'Notifikasi' }}
                            </h6>

                            <p class="text-secondary mb-1">
                                {{ $item->data['pesan'] ?? '-' }}
                            </p>
                        </div>

                        @if(!$item->read_at)
                            <span class="badge bg-primary-subtle text-primary">
                                Baru
                            </span>
                        @else
                            <span class="badge bg-light text-secondary">
                                Sudah dibaca
                            </span>
                        @endif

                    </div>

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-2">

                        <small class="text-secondary">
                            <i class="bi bi-clock"></i>
                            {{ $item->created_at->locale('id')->diffForHumans() }}
                        </small>

                        <form action="{{ route('user.notifikasi.read', $item->id) }}"
                              method="POST">
                            @csrf

                            <button type="submit"
                                    class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye"></i>
                                Lihat
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="text-center py-5 px-3">
                <i class="bi bi-bell-slash text-secondary"
                   style="font-size: 48px;"></i>

                <h5 class="fw-bold mt-3">Belum Ada Notifikasi</h5>

                <p class="text-secondary mb-0">
                    Jika ada informasi mengenai peminjamanmu,
                    pemberitahuan akan muncul di sini.
                </p>
            </div>

        @endforelse

    </div>

    @if($notifikasi->hasPages())
        <div class="card-footer bg-white">
            {{ $notifikasi->links() }}
        </div>
    @endif

</div>

@endsection

@push('styles')
<style>
    .notification-stat {
        display: flex;
        align-items: center;
        gap: 14px;
        background: white;
        border: 1px solid #edf0f5;
        border-radius: 12px;
        padding: 18px;
        height: 100%;
    }

    .notification-stat-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
    }

    .notification-stat-icon.blue {
        background: #e6f1ff;
        color: #1765c1;
    }

    .notification-stat-icon.orange {
        background: #fff2df;
        color: #e49a23;
    }

    .notification-stat small {
        color: #64748b;
        font-size: 12px;
    }

    .notification-stat h4 {
        color: #082b63;
        font-weight: bold;
        margin: 3px 0 0;
    }

    .notification-item {
        display: flex;
        gap: 15px;
        padding: 20px;
        border-bottom: 1px solid #edf0f5;
        transition: .2s;
    }

    .notification-item:last-child {
        border-bottom: none;
    }

    .notification-item.unread {
        background: #f5f9ff;
    }

    .notification-item:hover {
        background: #f8fafc;
    }

    .notification-icon {
        width: 43px;
        height: 43px;
        min-width: 43px;
        border-radius: 50%;
        background: white;
        border: 1px solid #edf0f5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .notification-content {
        flex: 1;
        min-width: 0;
    }

    .notification-content p {
        font-size: 13px;
        line-height: 1.6;
    }

    @media(max-width: 576px) {
        .notification-item {
            padding: 15px 12px;
            gap: 10px;
        }
    }
</style>
@endpush
