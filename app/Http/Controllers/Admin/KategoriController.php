<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        $kategori = DB::table('kategori')
            ->orderBy('nama')
            ->paginate(10);

        return view('admin.kategori.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100', 'unique:kategori,nama'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah digunakan.',
        ]);

        DB::table('kategori')->insert([
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $item = DB::table('kategori')->where('id', $id)->first();

        abort_if(!$item, 404);

        return view('admin.kategori.edit', compact('item'));
    }

    public function update(Request $request, string $id)
    {
        $item = DB::table('kategori')->where('id', $id)->first();

        abort_if(!$item, 404);

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategori', 'nama')->ignore($id),
            ],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah digunakan.',
        ]);

        DB::table('kategori')
            ->where('id', $id)
            ->update([
                'nama' => $validated['nama'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $item = DB::table('kategori')->where('id', $id)->first();

        abort_if(!$item, 404);

        // $digunakan = DB::table('barang')
        //     ->where('kategori_id', $id)
        //     ->whereNull('deleted_at')
        //     ->exists();
        $digunakan = DB::table('barang')
            ->where('kategori_id', $id)
            ->exists();

        if ($digunakan) {
            return back()->with(
                'error',
                'Kategori tidak dapat dihapus karena masih digunakan oleh barang.'
            );
        }

        DB::table('kategori')->where('id', $id)->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
