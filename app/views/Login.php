<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | Pengaduan Sekolah</title>

<!-- CSS WAJIB INI -->
<link rel="stylesheet" href="public/css/style.css">

</head>

<body>

<div class="login-container">
    <h2>Selamat Datang</h2>
    <p>Silakan login untuk melanjutkan</p>

    <form method="post" action="Index.php?controller=LoginController&action=proses">
        
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" placeholder="Masukkan username" required>
        </div>

        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="footer">
    
    </div>
</div>

</body>
</html>