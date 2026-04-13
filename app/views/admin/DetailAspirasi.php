<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Detail Aspirasi</title>

<!-- CSS WAJIB -->
<link rel="stylesheet" href="public/css/style.css">

</head>

<body>

<div class="card">
    <h3>Detail Aspirasi</h3>

    <!-- Tombol Kembali -->
    <a href="Index.php?controller=AdminController&action=dashboard" 
       style="display:inline-block; margin-bottom:15px; padding:10px 15px; background:#ff85c1; color:white; text-decoration:none; border-radius:8px; transition:0.3s;">
       ← Kembali ke Dashboard
    </a>

    <p><b>Judul:</b> <?= $data['judul']; ?></p>
    <p><b>Isi:</b> <?= $data['isi']; ?></p>
    <p><b>Status:</b> <?= ucfirst($data['status']); ?></p>

    <?php if ($feedback): ?>
        <p><b>Umpan Balik:</b> <?= $feedback['pesan']; ?></p>
    <?php endif; ?>

    <hr>

    <form method="post" action="Index.php?controller=AdminController&action=proses">
        <input type="hidden" name="id_aspirasi" value="<?= $data['id_aspirasi']; ?>">

        <label>Status</label>
        <select name="status">
            <option value="baru" <?= $data['status']=='baru'?'selected':'' ?>>Baru</option>
            <option value="diproses" <?= $data['status']=='diproses'?'selected':'' ?>>Diproses</option>
            <option value="selesai" <?= $data['status']=='selesai'?'selected':'' ?>>Selesai</option>
        </select>

        <label>Umpan Balik</label>
        <textarea name="pesan" rows="4" required><?= $feedback ? $feedback['pesan'] : '' ?></textarea>

        <button type="submit">Simpan</button>
    </form>
</div>

</body>
</html>