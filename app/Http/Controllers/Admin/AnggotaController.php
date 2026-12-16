<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('users')
            ->where('role', 'user');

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

        $anggota = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.anggota.index', compact('anggota'));
    }

    public function create()
    {
        return view('admin.anggota.create');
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
            'role' => 'user',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $anggota = DB::table('users')
            ->where('id', $id)
            ->where('role', 'user')
            ->first();

        abort_if(!$anggota, 404);

        return view('admin.anggota.edit', compact('anggota'));
    }

    public function update(Request $request, string $id)
    {
        $anggota = DB::table('users')
            ->where('id', $id)
            ->where('role', 'user')
            ->first();

        abort_if(!$anggota, 404);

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
            ->route('admin.anggota.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function resetPassword(Request $request, string $id)
    {
        $anggota = DB::table('users')
            ->where('id', $id)
            ->where('role', 'user')
            ->first();

        abort_if(!$anggota, 404);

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

        return back()->with('success', 'Password anggota berhasil diatur ulang.');
    }

    public function toggleStatus(string $id)
    {
        $anggota = DB::table('users')
            ->where('id', $id)
            ->where('role', 'user')
            ->first();

        abort_if(!$anggota, 404);

        DB::table('users')
            ->where('id', $id)
            ->update([
                'is_active' => !$anggota->is_active,
                'updated_at' => now(),
            ]);

        $pesan = $anggota->is_active
            ? 'Akun anggota berhasil dinonaktifkan.'
            : 'Akun anggota berhasil diaktifkan.';

        return back()->with('success', $pesan);
    }

    public function destroy(string $id)
    {
        $anggota = DB::table('users')
            ->where('id', $id)
            ->where('role', 'user')
            ->first();

        abort_if(!$anggota, 404);

        $memilikiRiwayat = DB::table('peminjaman')
            ->where('user_id', $id)
            ->exists();

        if ($memilikiRiwayat) {
            return back()->with(
                'error',
                'Anggota tidak dapat dihapus karena masih memiliki riwayat peminjaman.'
            );
        }

        DB::table('users')
            ->where('id', $id)
            ->delete();

        return redirect()
            ->route('admin.anggota.index')
            ->with('success', 'Akun anggota berhasil dihapus.');
    }
}
