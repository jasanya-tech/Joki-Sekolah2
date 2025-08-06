<?php include 'header.php'; ?>

<?php
    include 'koneksi.php';

    $query = mysqli_query($conn, "SELECT * FROM pengaturan WHERE id = 1");
    $data = mysqli_fetch_object($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tentang Sekolah - SMA Muhammadiyah 15 Jakarta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section class="tentang-sekolah">
        <div class="container">
            <div class="content">
                <h4 class="section-title">Tentang Sekolah</h4>
                <h1 class="school-name">SMA Muhammadiyah 15 Jakarta</h1>
                <hr class="title-divider">
            <div class="image-container">
                <img src="uploads/identitas/<?= $d->foto_sekolah ?>" alt="Foto Sekolah">
            </div>
                <p class="description">
                <?= nl2br($d->tentang_sekolah) ?>
            </p>
        </div>
    </div>
</section>
</body>
</html>

<?php include 'footer.php'; ?>
