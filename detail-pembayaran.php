<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">

<?php
    // Ambil isi detail pembayaran dari database
    $query = mysqli_query($conn, "SELECT * FROM detail_pembayaran WHERE id = 1");
    $pembayaran = mysqli_fetch_object($query);
?>

<div class="form-container">
    <h2 class="tatib-title">Detail Pembayaran</h2>
    <div class="tatib-box">
        <?= isset($pembayaran->isi) && $pembayaran->isi != '' ? $pembayaran->isi : '<p>Belum ada detail pembayaran yang tersedia.</p>' ?>
    </div>

    <form action="tata-tertib.php" method="get" onsubmit="return cekPersetujuan();">
        <div class="checkbox-agree">
            <input type="checkbox" id="setuju" name="setuju">
            <label for="setuju">Saya telah membaca dan memahami informasi pembayaran di atas</label>
        </div>
        <button type="submit">Lanjutkan ke Formulir</button>
    </form>
</div>

<script>
    function cekPersetujuan() {
        const ceklis = document.getElementById("setuju");
        if (!ceklis.checked) {
            alert("Anda harus menyetujui informasi pembayaran terlebih dahulu.");
            return false;
        }
        return true;
    }
</script>

<?php include 'footer.php'; ?>
