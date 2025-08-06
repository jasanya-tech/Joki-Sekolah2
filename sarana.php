<?php include 'header.php'; ?>

<?php
$query = mysqli_query($conn, "SELECT * FROM sarana_prasarana WHERE id = 1");
$data = mysqli_fetch_assoc($query);
?>

<div class="content">
    <div class="container">
        <div class="sarpras-section">
            <?php if (!empty($data['gambar'])) : ?>
                <div class="sarpras-image">
                    <img src="uploads/sarpras/<?= $data['gambar'] ?>" alt="Sarana dan Prasarana">
                    <div class="sarpras-overlay">
                        <h2>Sarana & Prasarana</h2>
                        <p>Sekolah SMA MUHAMMADIYAH 15 JAKARTA</p>
                    </div>
                </div>
            <?php endif; ?>

            <div class="sarpras-description">
                <?= nl2br($data['deskripsi']) ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
