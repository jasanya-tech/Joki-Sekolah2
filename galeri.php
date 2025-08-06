<?php
include 'header.php';
include 'koneksi.php';
?>

<div class="content">
    <div class="container">
        <h2 class="galeri-title">Galeri</h2>

        <div class="galeri-grid">
            <?php
            $galeri = mysqli_query($conn, "SELECT * FROM galeri ORDER BY id DESC");
            if(mysqli_num_rows($galeri) > 0){
                while($row = mysqli_fetch_assoc($galeri)){
            ?>
                <div class="galeri-card">
                    <img src="uploads/galeri/<?= $row['foto'] ?>" alt="Galeri" onclick="showImage(this.src)">
                    <!-- <div class="keterangan"><?= $row['keterangan'] ?></div> -->
                </div>
            <?php }} else { ?>
                <p>Tidak ada gambar di galeri.</p>
            <?php } ?>
        </div>
    </div>
</div>

<!-- Lightbox / Overlay -->
<div class="lightbox" id="lightbox" onclick="hideImage()">
    <span class="close-btn">&times;</span>
    <img id="lightbox-img" src="">
</div>

<script>
function showImage(src) {
    document.getElementById("lightbox").style.display = "flex";
    document.getElementById("lightbox-img").src = src;
}

function hideImage() {
    document.getElementById("lightbox").style.display = "none";
}
</script>

<?php include 'footer.php'; ?>
