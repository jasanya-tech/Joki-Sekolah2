<?php include 'header.php'; ?>

<div class="section-kepsek">
    <div class="container">
        <h3 class="judul-sambutan-kepsek">Sambutan Kepala Sekolah</h3>
        <div class="garis-merah-detail-kepsek"></div>
        <div class="detail-sambutan-kepsek">
            <img src="uploads/identitas/<?= $d->foto_kepsek ?>" alt="Foto Kepala Sekolah" class="detail-sambutan-img-kepsek">
            <div class="detail-sambutan-text-kepsek">
                <h4><?= $d->nama_kepsek ?></h4>
                <p><?= nl2br($d->sambutan_kepsek) ?></p>
            </div>
        </div>
    </div>
</div>


<?php include 'footer.php'; ?>