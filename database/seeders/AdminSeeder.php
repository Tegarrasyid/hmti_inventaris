<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $nama = env('ADMIN_NAME');
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        // Pastikan data admin sudah diatur di .env
        if (!$nama || !$email || !$password) {
            throw new RuntimeException(
                'ADMIN_NAME, ADMIN_EMAIL, dan ADMIN_PASSWORD wajib diisi di file .env.'
            );
        }

        if (strlen($password) < 8) {
            throw new RuntimeException(
                'Password admin minimal harus 8 karakter.'
            );
        }

        // Cari admin berdasarkan email
        $admin = User::where('email', $email)->first();

        if (!$admin) {
            // Buat akun admin pertama
            User::create([
                'name' => $nama,
                'email' => $email,
                'password' => $password,
                'role' => 'admin',
            ]);
        } else {
            // Jika akun sudah ada, pastikan role-nya admin.
            // Password yang sudah ada tidak diubah.
            $admin->role = 'admin';
            $admin->save();
        }
    }
}
