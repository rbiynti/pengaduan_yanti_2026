<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Aspirasi Siswa</title>

<!-- CSS WAJIB -->
<link rel="stylesheet" href="public/css/style.css">

</head>

<body>

<div class="wrapper">
    <div class="box">

        <!-- KIRI -->
        <div class="left">
            <h1>Aspirasi Siswa</h1>
            <p>
                Suarakan pendapatmu dengan mudah dan cepat.  
                Setiap ide yang kamu berikan sangat berarti untuk perkembangan sekolah.
            </p>
        </div>

        <!-- KANAN -->
        <div class="right">
            <h2>Form Pengajuan</h2>

            <form method="post" action="Index.php?controller=AspirasiController&action=simpan">

                <div class="form-control">
                    <label>Kategori</label>
                    <select name="id_kategori" required>
                        <option value="">Pilih kategori</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id_kategori']; ?>">
                                <?= $k['nama_kategori']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-control">
                    <label>Judul</label>
                    <input type="text" name="judul" placeholder="Masukkan judul aspirasi" required>
                </div>

                <div class="form-control">
                    <label>Isi Aspirasi</label>
                    <textarea name="isi" rows="4" placeholder="Tulis aspirasi kamu di sini..." required></textarea>
                </div>

                <button type="submit">Kirim Sekarang</button>

            </form>
        </div>

    </div>
</div>

</body>
</html>