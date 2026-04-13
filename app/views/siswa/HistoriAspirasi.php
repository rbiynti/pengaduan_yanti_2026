<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Riwayat Aspirasi</title>

<link rel="stylesheet" href="public/css/style.css">

</head>

<body>

<div class="header">
    <h1>Riwayat Aspirasi</h1>
</div>

<div class="container">

<?php if (!empty($histori)): ?>
    <?php foreach ($histori as $h): ?>
        <div class="card">

            <div class="top">
                <div class="judul"><?= $h['judul']; ?></div>
                <div class="tanggal"><?= $h['tanggal']; ?></div>
            </div>

            <div class="kategori">
                Kategori: <?= $h['nama_kategori']; ?>
            </div>

            <div class="status 
                <?= $h['status']=='pending'?'pending':'' ?>
                <?= $h['status']=='proses'?'proses':'' ?>
                <?= $h['status']=='selesai'?'selesai':'' ?>">
                <?= ucfirst($h['status']); ?>
            </div>

            <div class="feedback-box">
                <strong>Feedback:</strong><br>
                <?php
                $fb = (new AspirasiModel())->getFeedback($h['id_aspirasi']);
                echo $fb ? $fb['pesan'] : 'Belum ada tanggapan';
                ?>
            </div>

            <!-- ================= EDIT BUTTON ================= -->
            <a href="Index.php?controller=AspirasiController&action=edit&id=<?= $h['id_aspirasi']; ?>" 
               class="btn-edit">
               ✏ Edit
            </a>

        </div>
    <?php endforeach; ?>

<?php else: ?>
    <div class="empty">
        <p>Belum ada histori aspirasi</p>
    </div>
<?php endif; ?>

</div>

<a href="Index.php?controller=SiswaController&action=dashboard" class="btn-back">
    ⬅ Kembali ke Dashboard
</a>

</body>
</html>