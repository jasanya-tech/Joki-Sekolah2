<?php include 'header.php'; ?>

<div class="section berita-berita">
    <div class="container berita-container-berita">
        <div class="berita-heading-berita">
            <h3 class="berita-title-berita">Tampilan Berita</h3>
            <div class="garis-merah-berita"></div>
        </div>

        <div class="berita-list-berita">
            <?php
            $informasi = mysqli_query($conn, "SELECT * FROM informasi ORDER BY id DESC");
            if(mysqli_num_rows($informasi) > 0){
                while($p = mysqli_fetch_array($informasi)){
            ?>
                <a href="berita-detail.php?id=<?= $p['id'] ?>" class="berita-item-berita">
                    <div class="berita-img-berita" style="background-image: url('uploads/informasi/<?= $p['gambar'] ?>');"></div>
                    <div class="berita-isi-berita">
                        <div class="judul-berita"><?= $p['judul'] ?></div>
                        <div class="keterangan-berita"><?= substr($p['keterangan'], 0, 100) ?>...</div>
                    </div>
                </a>
            <?php }}else{ ?>
                <div class="berita-kosong-berita">Tidak Ada Berita</div>
            <?php } ?>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>