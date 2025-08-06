<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">

<?php
include 'koneksi.php';
$biaya = mysqli_query($conn, "SELECT * FROM biaya ORDER BY id DESC LIMIT 1");
$b = mysqli_fetch_object($biaya);
?>

<!-- content -->
<div class="content">
    <div class="container">
        <div class="box">
            <div class="box-header judul-biaya">
                Biaya Pendaftaran dan Pengeluaran Sekolah
            </div>
            <div class="box-body isi-biaya">
                <?= isset($b->keterangan) ? $b->keterangan : 'Belum ada informasi biaya.' ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
