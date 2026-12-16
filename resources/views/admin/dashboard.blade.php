<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Inventaris HMTI</title>
</head>
<body style="font-family:Arial;padding:30px;background:#f1f5f9;">

    <h1>Dashboard Admin HMTI</h1>

    <p>Selamat datang, {{ auth()->user()->name }}!</p>
    <p>Email: {{ auth()->user()->email }}</p>
    <p>Role: {{ auth()->user()->role }}</p>

    <hr>

    <h3>Menu Admin</h3>
    <ul>
        <li>Dashboard</li>
        <li>Manajemen Barang</li>
        <li>Manajemen Kategori</li>
        <li>Data Peminjaman</li>
        <li>Data Pengembalian</li>
        <li>Manajemen Anggota</li>
        <li>Laporan</li>
        <li>Manajemen Admin</li>
    </ul>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>
