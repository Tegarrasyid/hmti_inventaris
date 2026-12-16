
@extends('layouts.admin')

@section('title', 'Edit Anggota')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Edit Anggota</h4>
        <p class="text-muted mb-0">Perbarui informasi akun anggota.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h5 class="fw-bold mb-3">Informasi Anggota</h5>

                    <form action="{{ route('admin.anggota.update', $anggota->id) }}"
                          method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama Anggota</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $anggota->name) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control"
                                   value="{{ old('email', $anggota->email) }}" required>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Simpan Perubahan
                        </button>
                    </form>

                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-body">

                    <h5 class="fw-bold mb-2">Reset Password</h5>

                    <p class="text-muted small">
                        Gunakan fitur ini jika anggota lupa password.
                        Password baru akan langsung menggantikan password lama.
                    </p>

                    <form action="{{ route('admin.anggota.reset-password', $anggota->id) }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin mengatur ulang password anggota ini?')">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Password Baru</label>
                            <input type="password" name="password"
                                   class="form-control" minlength="8" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation"
                                   class="form-control" minlength="8" required>
                        </div>

                        <button type="submit" class="btn btn-warning">
                            <i class="bi bi-key"></i> Reset Password
                        </button>
                    </form>

                </div>
            </div>
        </div>

    </div>

    <a href="{{ route('admin.anggota.index') }}"
       class="btn btn-secondary mt-3">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>

</div>
@endsection
