<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Siswa</title>

<!-- CSS WAJIB -->
<link rel="stylesheet" href="public/css/style.css">

</head>

<body>

<div class="dashboard">

    <div class="header">
        <h2>Dashboard</h2>

        <div class="user">
            <?= $_SESSION['user']['nama']; ?>
        </div>
    </div>

    <div class="welcome">
        Halo, <b><?= $_SESSION['user']['nama']; ?></b><br>
        Sampaikan aspirasi atau cek laporanmu dengan mudah.
    </div>

    <div class="menu">
        <a href="Index.php?controller=AspirasiController&action=tambah">
            Tambah Aspirasi
        </a>

        <a href="Index.php?controller=SiswaController&action=histori">
            Histori Aspirasi
        </a>
    </div>

    <div class="logout">
        <a href="Index.php?controller=LoginController&action=logout">
            Logout
        </a>
    </div>

</div>

</body>
</html>