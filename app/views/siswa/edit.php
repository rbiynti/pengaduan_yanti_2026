<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Aspirasi</title>
<link rel="stylesheet" href="public/css/style.css">
</head>

<body>

<div class="container">
    <h2>Edit Aspirasi</h2>

    <form method="post" action="Index.php?controller=AspirasiController&action=update">

        <input type="hidden" name="id_aspirasi" value="<?= $data['id_aspirasi']; ?>">

        <label>Kategori</label>
        <select name="id_kategori">
            <?php foreach ($kategori as $k): ?>
                <option value="<?= $k['id_kategori']; ?>"
                    <?= $k['id_kategori'] == $data['id_kategori'] ? 'selected' : '' ?>>
                    <?= $k['nama_kategori']; ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Judul</label>
        <input type="text" name="judul" value="<?= $data['judul']; ?>">

        <label>Isi</label>
        <textarea name="isi"><?= $data['isi']; ?></textarea>

        <button type="submit">Simpan Perubahan</button>

    </form>

</div>

</body>
</html>