
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Inventaris HMTI</title>
</head>
<body style="font-family:Arial;background:#f1f5f9;padding:30px;">
    <div style="max-width:420px;margin:50px auto;background:white;padding:30px;border-radius:12px;">
        <h2>Lupa Password</h2>
        <p>Masukkan email akun untuk menerima tautan reset password.</p>

        @if(session('status'))
            <p style="color:green;">{{ session('status') }}</p>
        @endif

        @error('email')
            <p style="color:red;">{{ $message }}</p>
        @enderror

        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   required style="width:100%;padding:12px;margin:10px 0;">

            <button type="submit"
                    style="width:100%;padding:12px;background:#1d4ed8;color:white;border:0;">
                Kirim Tautan Reset
            </button>
        </form>

        <p><a href="{{ route('login') }}">Kembali ke login</a></p>
    </div>
</body>
</html>
