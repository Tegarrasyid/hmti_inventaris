
@extends('layouts.admin')

@section('title', 'Manajemen Anggota')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Anggota</h4>
            <p class="text-muted mb-0">Kelola akun anggota HMTI.</p>
        </div>

        <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus"></i> Tambah Anggota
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

            <form method="GET" action="{{ route('admin.anggota.index') }}"
                  class="row g-2 mb-4">

                <div class="col-md-5">
                    <input type="text" name="search" class="form-control"
                           placeholder="Cari nama atau email anggota..."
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

                    <a href="{{ route('admin.anggota.index') }}"
                       class="btn btn-secondary">Reset</a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Anggota</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Tanggal Bergabung</th>
                            <th width="240">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($anggota as $index => $item)
                            <tr>
                                <td>{{ $anggota->firstItem() + $index }}</td>

                                <td class="fw-semibold">{{ $item->name }}</td>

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

                                        <a href="{{ route('admin.anggota.edit', $item->id) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('admin.anggota.toggle-status', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin mengubah status akun ini?')">
                                            @csrf
                                            @method('PUT')

                                            <button type="submit"
                                                    class="btn btn-sm {{ $item->is_active ? 'btn-secondary' : 'btn-success' }}"
                                                    title="{{ $item->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                                <i class="bi {{ $item->is_active ? 'bi-person-slash' : 'bi-person-check' }}"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.anggota.destroy', $item->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus akun anggota ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data anggota.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $anggota->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
