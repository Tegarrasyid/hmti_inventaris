
@extends('layouts.user')

@section('title', 'Profil Saya')

@section('content')

<div class="mb-4">
    <h3 class="fw-bold mb-1">Profil Saya</h3>
    <p class="text-secondary mb-0">
        Kelola informasi pribadi dan keamanan akun kamu.
    </p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('success_password'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle"></i>
        {{ session('success_password') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- INFORMASI AKUN --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div class="profile-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <div>
                <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                <div class="text-secondary">{{ $user->email }}</div>
                <span class="badge bg-primary-subtle text-primary mt-2">
                    <i class="bi bi-person"></i> Anggota HMTI
                </span>
            </div>
        </div>

        <hr class="my-4">

        <div class="row g-3">
            {{-- <div class="col-md-6">
                <small class="text-secondary">ID Akun</small>
                <div class="fw-semibold">#{{ $user->id }}</div>
            </div> --}}

            <div class="col-md-6">
                <small class="text-secondary">Tanggal Bergabung</small>
                <div class="fw-semibold">
                    {{ $user->created_at?->format('d F Y') ?? '-' }}
                </div>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Status Akun</small>
                <div>
                    @if($user->is_active)
                        <span class="badge bg-success-subtle text-success">Aktif</span>
                    @else
                        <span class="badge bg-danger-subtle text-danger">Nonaktif</span>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <small class="text-secondary">Jenis Akun</small>
                <div class="fw-semibold">Anggota</div>
            </div>
        </div>
    </div>
</div>

{{-- EDIT PROFIL --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-1">
            <i class="bi bi-person-gear text-primary"></i>
            Informasi Pribadi
        </h5>

        <p class="text-secondary small mb-4">
            Perbarui nama dan alamat email akun kamu.
        </p>

        <form action="{{ route('user.profil.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $user->name) }}"
                    required
                >
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat Email</label>
                <input
                    type="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $user->email) }}"
                    required
                >
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-save"></i>
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>

{{-- GANTI PASSWORD --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-4">

        <h5 class="fw-bold mb-1">
            <i class="bi bi-shield-lock text-primary"></i>
            Keamanan Akun
        </h5>

        <p class="text-secondary small mb-4">
            Gunakan password yang kuat dan jangan bagikan kepada orang lain.
        </p>

        <form action="{{ route('user.profil.update-password') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Password Lama</label>
                <input
                    type="password"
                    name="current_password"
                    class="form-control @error('current_password') is-invalid @enderror"
                    autocomplete="current-password"
                    required
                >
                @error('current_password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Password Baru</label>
                <input
                    type="password"
                    name="password"
                    class="form-control @error('password') is-invalid @enderror"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="text-secondary">Minimal 8 karakter.</small>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Konfirmasi Password Baru</label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="form-control"
                    minlength="8"
                    autocomplete="new-password"
                    required
                >
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-key"></i>
                    Ganti Password
                </button>
            </div>
        </form>

    </div>
</div>

@endsection

@push('styles')
<style>
    .profile-avatar {
        width: 78px;
        height: 78px;
        min-width: 78px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e6f1ff;
        color: #1765c1;
        font-size: 32px;
        font-weight: 700;
    }
</style>
@endpush
