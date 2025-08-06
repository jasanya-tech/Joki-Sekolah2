<?php include 'header.php'; ?>
<?php include 'koneksi.php'; ?>

<?php
    $visi = "Data visi belum tersedia.";
    $misi = "Data misi belum tersedia.";

    // Ambil data dari tabel visimisi id = 1
    $result = mysqli_query($conn, "SELECT * FROM visimisi WHERE id = 1");

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if (isset($row['visi'])) {
            $visi = $row['visi'];
        }

        if (isset($row['misi'])) {
            $misi = $row['misi'];
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Visi dan Misi - SMA Muhammadiyah 15 Jakarta</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <section class="tentang-sekolah">
        <div class="container">
            <div class="content">
                <h4 class="section-title">Visi dan Misi Sekolah</h4>
                <h1 class="school-name">SMA Muhammadiyah 15 Jakarta</h1>
                <hr class="title-divider">

                <h2>Visi</h2>
                <div class="description"><?= $visi ?></div>

                <h2>Misi</h2>
                <div class="description"><?= $misi ?></div>
            </div>
        </div>
    </section>
</body>
</html>

<?php include 'footer.php'; ?>
