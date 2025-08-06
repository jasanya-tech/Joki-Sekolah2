<?php include 'header.php'; ?>

<?php
    include 'koneksi.php';

    // Ambil data sejarah dari tabel sejarah
    $sejarah = mysqli_query($conn, "SELECT * FROM sejarah LIMIT 1");
    $s = mysqli_fetch_object($sejarah);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sejarah Sekolah - SMA Muhammadiyah 15 Jakarta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section class="tentang-sekolah">
        <div class="container">
            <div class="content">
                <h4 class="section-title">Sejarah Sekolah</h4>
                <h1 class="school-name">SMA Muhammadiyah 15 Jakarta</h1>
                <hr class="title-divider">
                <p class="description">
                    <?= nl2br($s->sejarah_sekolah) ?>
                </p>
            </div>
        </div>
    </section>
</body>
</html>

<?php include 'footer.php'; ?>
