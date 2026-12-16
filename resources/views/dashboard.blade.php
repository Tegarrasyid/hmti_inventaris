
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Inventaris HMTI</title>
</head>
<body style="font-family:Arial;padding:30px;">

    <h1>Selamat Datang di Inventaris HMTI</h1>

    <p>Nama: {{ auth()->user()->name }}</p>
    <p>Email: {{ auth()->user()->email }}</p>
    <p>Role: {{ auth()->user()->role }}</p>

    @if(auth()->user()->role === 'admin')
        <h2>Dashboard Admin</h2>
        <p>Selamat datang di halaman pengelolaan inventaris.</p>
    @else
        <h2>Dashboard User</h2>
        <p>Selamat datang di sistem peminjaman barang HMTI.</p>
    @endif

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>
