<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">

<?php
    // Ambil isi tata tertib dari database
    $tatib = mysqli_query($conn, "SELECT * FROM tatatertib WHERE id = 1");
    $t = mysqli_fetch_object($tatib);
?>

<div class="form-container">
    <h2 class="tatib-title">Tata Tertib Sekolah</h2>
    <div class="tatib-box">
        <?= isset($t->isi) ? $t->isi : '<p>Belum ada data tata tertib.</p>' ?>
    </div>

    <form action="formulir.php" method="get" onsubmit="return cekPersetujuan();">
        <div class="checkbox-agree">
            <input type="checkbox" id="setuju" name="setuju">
            <label for="setuju">Saya telah membaca dan menyetujui Tata Tertib Sekolah</label>
        </div>
        <button type="submit">Lanjutkan ke Formulir</button>
    </form>
</div>

<script>
    function cekPersetujuan() {
        const ceklis = document.getElementById("setuju");
        if (!ceklis.checked) {
            alert("Anda harus menyetujui tata tertib terlebih dahulu.");
            return false;
        }
        return true;
    }
</script>

<?php include 'footer.php'; ?>
