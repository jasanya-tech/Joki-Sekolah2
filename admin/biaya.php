<?php include 'header.php'; ?>
<link rel="stylesheet" href="../style.css">

<?php
    include '../koneksi.php';

    // Ambil data biaya terbaru
    $biaya = mysqli_query($conn, "SELECT * FROM biaya ORDER BY id DESC LIMIT 1");
    $b = mysqli_fetch_object($biaya);
?>

<!-- content -->
<div class="content">
    <div class="container">
        <div class="box">
            <div class="box-header">
                Biaya Sekolah
            </div>
            <div class="box-body">

            <?php
                if(isset($_GET['success'])){
                    echo "<div class='alert alert-success'>".$_GET['success']."</div>";
                }
            ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Keterangan Biaya</label>
                    <textarea name="keterangan" class="input-control biaya-keterangan" placeholder="Tulis rincian biaya di sini" id="keterangan"><?= isset($b->keterangan) ? $b->keterangan : '' ?></textarea>
                </div>

                <input type="submit" name="submit" value="Simpan Perubahan" class="btn btn-blue biaya-submit">
            </form>

            <?php
                if(isset($_POST['submit'])){
                    $keterangan = addslashes($_POST['keterangan']);
                    $created_at = date('Y-m-d H:i:s');

                    // Simpan sebagai entri baru setiap kali
                    $insert = mysqli_query($conn, "INSERT INTO biaya (keterangan, created_at) VALUES ('".$keterangan."', '".$created_at."')");

                    if($insert){
                        echo "<script>window.location='biaya.php?success=Data Berhasil Disimpan'</script>";
                    } else {
                        echo 'Gagal menyimpan: '.mysqli_error($conn);
                    }
                }
            ?>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
