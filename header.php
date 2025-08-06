<?php
    include 'koneksi.php';
    date_default_timezone_set("Asia/Jakarta");

    $identitas = mysqli_query($conn, "SELECT * FROM pengaturan ORDER BY id DESC LIMIT 1");
    $d = mysqli_fetch_object($identitas);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="uploads/identitas/<?= $d->favicon ?>">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Website <?= $d->nama ?></title>
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <link rel="stylesheet" href="css/sambutan.css">
</head>
<body>

    <!-- bagian header -->
    <div class="header">
        <div class="container">
            <div class="header-logo">
                <img src="uploads/identitas/<?= $d->logo ?>" width="70px">
                <h2><a href="index.php"><?= $d->nama ?></a></h2>
            </div>
            <ul class="header-menu">
            <li><a href="index.php">Beranda</a></li>
            <li class="menu-dropdown">
                <a href="#">Profil</a>
                <ul class="submenu">
                    <li><a href="tentang-sekolah.php">Tentang Sekolah</a></li>
                    <li><a href="sejarah.php">Sejarah</a></li>
                    <li><a href="vimi.php">Visi dan Misi</a></li>
                    <li><a href="sarana.php">Sarana dan Prasarana</a></li>
                    <li><a href="galeri.php">Galeri</a></li>
                </ul>
            </li>
    
            <li class="menu-dropdown">
            <a href="#">Pendaftaran</a>
            <ul class="submenu">
                <li><a href="detail-pembayaran.php">Daftar Siswa Baru</a></li>
                <li><a href="biaya.php">Biaya Sekolah</a></li>
            </ul>
        </li>
                <li><a href="berita.php">Berita</a></li>
                <li><a href="kontak.php">Hubungi Kami</a></li>
                <li class="ppdb-item"><a href="detail-pembayaran.php" class="ppdb-highlight">Daftar Sekolah</a></li>
            </ul>
        </div>
    </div>