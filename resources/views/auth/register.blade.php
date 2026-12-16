
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Inventaris HMTI</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .card {
            background: white;
            width: 100%;
            max-width: 420px;
            padding: 35px;
            border-radius: 14px;
            box-shadow: 0 8px 30px #00000012;
        }
        h2 { color: #1e293b; }
        p { color: #64748b; font-size: 14px; }
        label { display: block; margin: 18px 0 7px; font-size: 14px; }
        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
        }
        button {
            width: 100%;
            padding: 13px;
            margin-top: 22px;
            background: #1d4ed8;
            color: white;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
        }
        a { color: #1d4ed8; text-decoration: none; }
        .error { color: #dc2626; font-size: 13px; }
        .links { text-align: center; margin-top: 20px; font-size: 14px; }
    </style>
</head>
<body>

<div class="card">
    <h2>Registrasi Anggota</h2>
    <p>Buat akun untuk menggunakan sistem inventaris HMTI.</p>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <div class="error">{{ $error }}</div>
        @endforeach
    @endif

    <form action="{{ route('register.process') }}" method="POST">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name') }}"
               placeholder="Masukkan nama lengkap" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}"
               placeholder="Masukkan email" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Minimal 8 karakter" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation"
               placeholder="Ulangi password" required>

        <button type="submit">Daftar</button>
    </form>

    <div class="links">
        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
    </div>
</div>

</body>
</html>
