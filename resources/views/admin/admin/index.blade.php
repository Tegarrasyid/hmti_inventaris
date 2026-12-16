
@extends('layouts.admin')

@section('title', 'Manajemen Admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Admin</h4>
            <p class="text-muted mb-0">Kelola akun administrator sistem inventaris HMTI.</p>
        </div>

        <a href="{{ route('admin.admin.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Tambah Admin
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="GET" action="{{ route('admin.admin.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari nama atau email admin..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="1" @selected(request('status') === '1')>
                            Aktif
                        </option>
                        <option value="0" @selected(request('status') === '0')>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Cari
                    </button>

                    <a href="{{ route('admin.admin.index') }}"
                       class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Admin</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Tanggal Dibuat</th>
                            <th width="240">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($admin as $index => $item)
                            <tr>
                                <td>{{ $admin->firstItem() + $index }}</td>

                                <td>
                                    <div class="fw-semibold">{{ $item->name }}</div>

                                    @if($item->id == auth()->id())
                                        <small class="text-primary">Akun kamu</small>
                                    @endif
                                </td>

                                <td>{{ $item->email }}</td>

                                <td>
                                    @if($item->is_active)
                                        <span class="badge bg-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    @endif
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->created_at)->format('d-m-Y') }}
                                </td>

                                <td>
                                    <div class="d-flex flex-wrap gap-1">

                                        <a href="{{ route('admin.admin.edit', $item->id) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        @if($item->id != auth()->id())
                                            <form action="{{ route('admin.admin.toggle-status', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin mengubah status admin ini?')">
                                                @csrf
                                                @method('PUT')

                                                <button type="submit"
                                                        class="btn btn-sm {{ $item->is_active ? 'btn-secondary' : 'btn-success' }}"
                                                        title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                    <i class="bi {{ $item->is_active ? 'bi-person-slash' : 'bi-person-check' }}"></i>
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.admin.destroy', $item->id) }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Yakin ingin menghapus akun admin ini?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data admin.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $admin->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
