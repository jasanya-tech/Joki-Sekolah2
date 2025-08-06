<?php include 'header.php'; ?>

<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = mysqli_query($conn, "SELECT * FROM informasi WHERE id = '$id'");
    $data = mysqli_fetch_assoc($query);

    if (!$data) {
        echo "<div class='detail-berita-notfound'>Berita tidak ditemukan.</div>";
    } else {
?>
    <div class="section detail-berita">
        <div class="container detail-berita-container">
            <h3 class="detail-berita-judul"><?= $data['judul'] ?></h3>
            <div class="garis-merah-detail-berita"></div>
            <div class="detail-berita-gambar" style="background-image: url('uploads/informasi/<?= $data['gambar'] ?>');"></div>
            <div class="detail-berita-keterangan"><?= nl2br($data['keterangan']) ?></div>
        </div>
    </div>
<?php
    }
} else {
    echo "<div class='detail-berita-notfound'>ID Berita tidak valid.</div>";
}
?>

<?php include 'footer.php'; ?>
