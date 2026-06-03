<!DOCTYPE html>
<html>
<head>
    <title>Pendaftaran Berhasil</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .container { background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); max-width: 600px; margin: auto; }
        h2 { color: #7367f0; }
        .footer { margin-top: 20px; font-size: 12px; color: #888; text-align: center; }
        .btn { display: inline-block; padding: 10px 20px; background-color: #7367f0; color: #fff; text-decoration: none; border-radius: 5px; margin-top: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Selamat Datang di Sistem Koperasi, {{ $user->username }}!</h2>
        <p>Terima kasih telah melakukan registrasi. Akun Anda berhasil dibuat dan sudah aktif.</p>
        <p><strong>Detail Akun:</strong></p>
        <ul>
            <li><strong>Username:</strong> {{ $user->username }}</li>
            <li><strong>Email:</strong> {{ $user->email }}</li>
            <li><strong>Hak Akses:</strong> {{ $user->user_access }}</li>
        </ul>
        <p>Jika Anda memiliki pertanyaan, jangan ragu untuk menghubungi administrator koperasi.</p>
        <p>Salam hangat,<br><strong>Tim Manajemen Koperasi</strong></p>
    </div>
</body>
</html>
