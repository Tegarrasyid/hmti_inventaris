<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    /**
     * Menampilkan daftar notifikasi admin.
     */
    public function index(Request $request)
    {
        $query = auth()->user()->notifications();

        if ($request->status === 'belum_dibaca') {
            $query->whereNull('read_at');
        } elseif ($request->status === 'sudah_dibaca') {
            $query->whereNotNull('read_at');
        }

        $notifikasi = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $jumlahBelumDibaca = auth()->user()
            ->unreadNotifications()
            ->count();

        $jumlahSemua = auth()->user()
            ->notifications()
            ->count();

        return view('admin.notifikasi.index', compact(
            'notifikasi',
            'jumlahBelumDibaca',
            'jumlahSemua'
        ));
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function read(string $id)
    {
        $notifikasi = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        $notifikasi->markAsRead();

        $url = $notifikasi->data['url'] ?? null;

        if (!$url) {
            return redirect()->route('admin.notifikasi.index');
        }

        $path = parse_url($url, PHP_URL_PATH);
        $query = parse_url($url, PHP_URL_QUERY);

        // Hanya izinkan tujuan di area admin.
        if (
            !$path ||
            !($path === '/admin' || str_starts_with($path, '/admin/'))
        ) {
            return redirect()->route('admin.notifikasi.index');
        }

        return redirect($path . ($query ? '?' . $query : ''));
    }

    /**
     * Menandai seluruh notifikasi sebagai sudah dibaca.
     */
    public function readAll()
    {
        auth()->user()
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);

        return redirect()
            ->route('admin.notifikasi.index')
            ->with('success', 'Semua notifikasi berhasil ditandai sudah dibaca.');
    }
}
