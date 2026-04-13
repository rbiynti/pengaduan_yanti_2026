<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard Admin</title>

<!-- CSS WAJIB -->
<link rel="stylesheet" href="public/css/style.css">

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="#">Dashboard</a>
    <a href="#">Data Aspirasi</a>
    <a href="Index.php?controller=LoginController&action=logout">Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="main">

    <div class="header">
        <h2>Dashboard Admin</h2>
        <p>Kelola data aspirasi siswa</p>
    </div>

    <!-- FILTER -->
    <div class="filter-box">
        <form method="get" action="Index.php">
            <input type="hidden" name="controller" value="AdminController">
            <input type="hidden" name="action" value="dashboard">

            <input type="date" name="tanggal">

            <select name="kategori">
                <option value="">Kategori</option>
                <?php foreach ($kategoriList as $k): ?>
                    <option value="<?= $k['id_kategori']; ?>">
                        <?= $k['nama_kategori']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <select name="siswa">
                <option value="">Siswa</option>
                <?php foreach ($siswaList as $s): ?>
                    <option value="<?= $s['id_user']; ?>">
                        <?= $s['nama']; ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn">Filter</button>
        </form>
    </div>

    <!-- TABLE -->
    <div class="table-box">
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Siswa</th>
                    <th>Kategori</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($aspirasi as $a): ?>
                <tr>
                    <td><?= $a['tanggal']; ?></td>
                    <td><?= $a['nama']; ?></td>
                    <td><?= $a['nama_kategori']; ?></td>
                    <td><?= $a['judul']; ?></td>

                    <td>
                        <span class="badge 
                            <?= $a['status']=='pending'?'pending':'' ?>
                            <?= $a['status']=='proses'?'proses':'' ?>
                            <?= $a['status']=='selesai'?'selesai':'' ?>">
                            <?= ucfirst($a['status']); ?>
                        </span>
                    </td>

                    <td>
                        <a class="detail"
                           href="Index.php?controller=AdminController&action=detail&id=<?= $a['id_aspirasi']; ?>">
                           Lihat
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>

        </table>
    </div>

</div>

</body>
</html>