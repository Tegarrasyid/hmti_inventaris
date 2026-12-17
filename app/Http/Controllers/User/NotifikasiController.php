<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    /**
     * Menampilkan seluruh notifikasi anggota.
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

        return view('user.notifikasi.index', compact(
            'notifikasi',
            'jumlahBelumDibaca',
            'jumlahSemua'
        ));
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function read($id)
    {
        $notifikasi = auth()->user()
            ->notifications()
            ->where('id', $id)
            ->firstOrFail();

        if (!$notifikasi->read_at) {
            $notifikasi->markAsRead();
        }

        $url = $notifikasi->data['url'] ?? null;

        if ($url) {
            // Hanya izinkan URL internal aplikasi.
            $path = parse_url($url, PHP_URL_PATH);
            $query = parse_url($url, PHP_URL_QUERY);

            if (
                is_string($path) &&
                str_starts_with($path, '/') &&
                !str_starts_with($path, '//') &&
                !str_contains($path, '\\')
            ) {
                return redirect()->to($path . ($query ? '?' . $query : ''));
            }
        }

        return redirect()->route('user.notifikasi.index');
    }

    /**
     * Menandai semua notifikasi sebagai sudah dibaca.
     */
    public function readAll()
    {
        auth()->user()
            ->unreadNotifications()
            ->update(['read_at' => now()]);

        return back()->with(
            'success',
            'Semua notifikasi berhasil ditandai sudah dibaca.'
        );
    }
}
