
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Inventaris HMTI</title>
</head>
<body style="font-family:Arial;background:#f1f5f9;padding:30px;">
    <div style="max-width:420px;margin:50px auto;background:white;padding:30px;border-radius:12px;">
        <h2>Reset Password</h2>
        <p>Masukkan password baru untuk akunmu.</p>

        @if($errors->any())
            @foreach($errors->all() as $error)
                <p style="color:red;">{{ $error }}</p>
            @endforeach
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <label>Email</label>
            <input type="email" name="email" value="{{ old('email', $email) }}"
                   required style="width:100%;padding:12px;margin:10px 0;">

            <label>Password Baru</label>
            <input type="password" name="password" required
                   style="width:100%;padding:12px;margin:10px 0;">

            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                   style="width:100%;padding:12px;margin:10px 0;">

            <button type="submit"
                    style="width:100%;padding:12px;background:#1d4ed8;color:white;border:0;">
                Simpan Password Baru
            </button>
        </form>
    </div>
</body>
</html>
