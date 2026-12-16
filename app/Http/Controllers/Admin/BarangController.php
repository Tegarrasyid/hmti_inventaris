<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('barang')
            ->join('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->whereNull('barang.deleted_at')
            ->select(
                'barang.*',
                'kategori.nama as nama_kategori'
            );

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('barang.kode', 'like', "%{$search}%")
                    ->orWhere('barang.nama', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('barang.kategori_id', $request->kategori_id);
        }

        $barang = $query
            ->orderByDesc('barang.created_at')
            ->paginate(10)
            ->withQueryString();

        $kategori = DB::table('kategori')
            ->orderBy('nama')
            ->get();

        return view('admin.barang.index', compact('barang', 'kategori'));
    }

    public function create()
    {
        $kategori = DB::table('kategori')
            ->orderBy('nama')
            ->get();

        return view('admin.barang.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'kode' => ['required', 'string', 'max:50', 'unique:barang,kode'],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'stok_total' => ['required', 'integer', 'min:0'],
            'kondisi' => ['required', Rule::in(['good', 'damaged', 'maintenance'])],
            'lokasi' => ['nullable', 'string', 'max:150'],
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak ditemukan.',
            'kode.required' => 'Kode barang wajib diisi.',
            'kode.unique' => 'Kode barang sudah digunakan.',
            'nama.required' => 'Nama barang wajib diisi.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'stok_total.min' => 'Stok tidak boleh kurang dari nol.',
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('barang', 'public');
        }

        DB::table('barang')->insert([
            'kategori_id' => $validated['kategori_id'],
            'kode' => $validated['kode'],
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'foto' => $fotoPath,
            'stok_total' => $validated['stok_total'],
            'stok_tersedia' => $validated['stok_total'],
            'stok_rusak' => 0,
            'stok_hilang' => 0,
            'kondisi' => $validated['kondisi'],
            'lokasi' => $validated['lokasi'] ?? null,
            'aktif' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $item = DB::table('barang')
            ->join('kategori', 'barang.kategori_id', '=', 'kategori.id')
            ->where('barang.id', $id)
            ->whereNull('barang.deleted_at')
            ->select('barang.*', 'kategori.nama as nama_kategori')
            ->first();

        abort_if(!$item, 404);

        return view('admin.barang.show', compact('item'));
    }

    public function edit(string $id)
    {
        $item = DB::table('barang')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();

        abort_if(!$item, 404);

        $kategori = DB::table('kategori')
            ->orderBy('nama')
            ->get();

        return view('admin.barang.edit', compact('item', 'kategori'));
    }

    public function update(Request $request, string $id)
    {
        $item = DB::table('barang')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();

        abort_if(!$item, 404);

        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'kode' => [
                'required',
                'string',
                'max:50',
                Rule::unique('barang', 'kode')->ignore($id),
            ],
            'nama' => ['required', 'string', 'max:150'],
            'deskripsi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'kondisi' => ['required', Rule::in(['good', 'damaged', 'maintenance'])],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'aktif' => ['required', Rule::in(['0', '1'])],
        ]);

        $fotoPath = $item->foto;

        if ($request->hasFile('foto')) {
            if ($fotoPath) {
                Storage::disk('public')->delete($fotoPath);
            }

            $fotoPath = $request->file('foto')->store('barang', 'public');
        }

        DB::table('barang')
            ->where('id', $id)
            ->update([
                'kategori_id' => $validated['kategori_id'],
                'kode' => $validated['kode'],
                'nama' => $validated['nama'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'foto' => $fotoPath,
                'kondisi' => $validated['kondisi'],
                'lokasi' => $validated['lokasi'] ?? null,
                'aktif' => (bool) $validated['aktif'],
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $item = DB::table('barang')
            ->where('id', $id)
            ->whereNull('deleted_at')
            ->first();

        abort_if(!$item, 404);

        DB::table('barang')
            ->where('id', $id)
            ->update([
                'deleted_at' => now(),
                'updated_at' => now(),
            ]);

        return redirect()
            ->route('admin.barang.index')
            ->with('success', 'Barang berhasil dihapus dari daftar aktif.');
    }
}
