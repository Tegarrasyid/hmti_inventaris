<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('users')
            ->where('role', 'admin');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status);
        }

        $admin = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.admin.index', compact('admin'));
    }

    public function create()
    {
        return view('admin.admin.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::table('users')->insert([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Admin baru berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $admin = DB::table('users')
            ->where('id', $id)
            ->where('role', 'admin')
            ->first();

        abort_if(!$admin, 404);

        return view('admin.admin.edit', compact('admin'));
    }

    public function update(Request $request, string $id)
    {
        $admin = DB::table('users')
            ->where('id', $id)
            ->where('role', 'admin')
            ->first();

        abort_if(!$admin, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($id),
            ],
        ]);

        DB::table('users')
            ->where('id', $id)
            ->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Data admin berhasil diperbarui.');
    }

    public function resetPassword(Request $request, string $id)
    {
        $admin = DB::table('users')
            ->where('id', $id)
            ->where('role', 'admin')
            ->first();

        abort_if(!$admin, 404);

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::table('users')
            ->where('id', $id)
            ->update([
                'password' => Hash::make($validated['password']),
                'remember_token' => null,
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Password admin berhasil diatur ulang.');
    }

    public function toggleStatus(string $id)
    {
        $admin = DB::table('users')
            ->where('id', $id)
            ->where('role', 'admin')
            ->first();

        abort_if(!$admin, 404);

        // Admin tidak boleh menonaktifkan dirinya sendiri.
        if ((int) $id === (int) auth()->id()) {
            return back()->with(
                'error',
                'Kamu tidak dapat menonaktifkan akun sendiri.'
            );
        }

        // Jangan sampai tidak ada admin aktif.
        if ($admin->is_active) {
            $jumlahAdminAktif = DB::table('users')
                ->where('role', 'admin')
                ->where('is_active', true)
                ->count();

            if ($jumlahAdminAktif <= 1) {
                return back()->with(
                    'error',
                    'Admin aktif terakhir tidak dapat dinonaktifkan.'
                );
            }
        }

        DB::table('users')
            ->where('id', $id)
            ->update([
                'is_active' => !$admin->is_active,
                'updated_at' => now(),
            ]);

        $pesan = $admin->is_active
            ? 'Akun admin berhasil dinonaktifkan.'
            : 'Akun admin berhasil diaktifkan.';

        return back()->with('success', $pesan);
    }

    public function destroy(string $id)
    {
        $admin = DB::table('users')
            ->where('id', $id)
            ->where('role', 'admin')
            ->first();

        abort_if(!$admin, 404);

        // Admin tidak boleh menghapus dirinya sendiri.
        if ((int) $id === (int) auth()->id()) {
            return back()->with(
                'error',
                'Kamu tidak dapat menghapus akun sendiri.'
            );
        }

        // Pastikan masih ada admin lain setelah penghapusan.
        $jumlahAdmin = DB::table('users')
            ->where('role', 'admin')
            ->count();

        if ($jumlahAdmin <= 1) {
            return back()->with(
                'error',
                'Admin terakhir tidak dapat dihapus.'
            );
        }

        // Periksa riwayat persetujuan peminjaman.
        $pernahMenyetujuiPeminjaman = DB::table('peminjaman')
            ->where('disetujui_oleh', $id)
            ->exists();

        // Periksa riwayat konfirmasi pengembalian.
        $pernahMenerimaPengembalian = DB::table('pengembalian')
            ->where('diterima_oleh', $id)
            ->exists();

        if ($pernahMenyetujuiPeminjaman || $pernahMenerimaPengembalian) {
            return back()->with(
                'error',
                'Admin tidak dapat dihapus karena masih memiliki riwayat aktivitas transaksi.'
            );
        }

        DB::table('users')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.admin.index')
            ->with('success', 'Akun admin berhasil dihapus.');
    }
}
