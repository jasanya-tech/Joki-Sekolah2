<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="form-container pembayaran-sukses">
    <div style="text-align: center; padding: 50px;">
        <img src="Sukses.png" alt="Sukses" style="width: 100px; height: 100px;">
        <h2>Pembayaran Berhasil!</h2>
        <p>Terima kasih, pembayaran Anda telah kami terima.</p>

        <?php
        session_start();
        include 'koneksi.php';

        $id = $_SESSION['id_peserta'] ?? null;
        $data_pribadi = 'Nama tidak ditemukan';

        if ($id) {
            $query = mysqli_query($conn, "SELECT nama_lengkap FROM data_pribadi WHERE id = '$id'");
            if ($row = mysqli_fetch_assoc($query)) {
                $data_pribadi = $row['nama_lengkap'];
            }
        }
        ?>

        <p><strong>Nama Peserta:</strong> <?= htmlspecialchars($data_pribadi) ?></p>

                <!-- Kotak WhatsApp -->
        <div class="box-wa">
            <a href="https://wa.me/6285779621339?text=Halo%20Admin,%20saya%20<?= urlencode($data_pribadi) ?>%20sudah%20melakukan%20pembayaran%20PPDB." target="_blank" class="btn-whatsapp">Hubungi Admin</a>
        </div>

        <!-- Kotak Beranda -->
        <div class="box-beranda">
            <a href="index.php" class="btn-kembali">Kembali ke Beranda</a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
