
@extends('layouts.admin')

@section('title', 'Tambah Admin')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="fw-bold mb-1">Tambah Admin</h4>
        <p class="text-muted mb-0">Buat akun administrator baru.</p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('admin.admin.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Admin</label>
                    <input type="text" name="name" class="form-control"
                           value="{{ old('name') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="{{ old('email') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control"
                           minlength="8" required>
                    <small class="text-muted">Minimal 8 karakter.</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                           class="form-control" minlength="8" required>
                </div>

                <div class="alert alert-info">
                    <i class="bi bi-info-circle"></i>
                    Akun yang dibuat melalui halaman ini otomatis mendapatkan hak akses Admin.
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Admin
                    </button>

                    <a href="{{ route('admin.admin.index') }}"
                       class="btn btn-secondary">Batal</a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
