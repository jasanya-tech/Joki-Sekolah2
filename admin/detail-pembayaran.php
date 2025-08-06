<?php include 'header.php'; ?>

<?php
    // Ambil data detail pembayaran
    $result = mysqli_query($conn, "SELECT * FROM detail_pembayaran WHERE id = 1");
    $pembayaran = mysqli_fetch_object($result);
?>

<!-- content -->
<div class="content">
    <div class="container">
        <div class="box">
            <div class="box-header">
                Detail Pembayaran
            </div>

            <div class="box-body">

            <?php
                // alert sukses edit
                if (isset($_GET['success'])) {
                    echo "<div class='alert alert-success'>".$_GET['success']."</div>";
                }
            ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Isi Detail Pembayaran</label>
                    <!-- contoh: nomor rekening, bank, instruksi transfer, dsb. -->
                    <textarea name="detail_pembayaran" class="input-control" placeholder="Tulis detail pembayaran di sini" id="keterangan"><?= isset($pembayaran->isi) ? $pembayaran->isi : '' ?></textarea>
                </div>

                <input type="submit" name="submit" value="Simpan Perubahan" class="btn btn-blue">
            </form>

            <?php
                // proses simpan
                if (isset($_POST['submit'])) {
                    $detail_pembayaran = addslashes($_POST['detail_pembayaran']);
                    $currdate          = date('Y-m-d H:i:s');

                    // cek apakah sudah ada baris id 1
                    $cek = mysqli_query($conn, "SELECT id FROM detail_pembayaran WHERE id = 1");
                    if (mysqli_num_rows($cek) > 0) {
                        $sql = "UPDATE detail_pembayaran 
                                SET isi = '$detail_pembayaran', updated_at = '$currdate' 
                                WHERE id = 1";
                    } else {
                        $sql = "INSERT INTO detail_pembayaran (id, isi, updated_at) 
                                VALUES (1, '$detail_pembayaran', '$currdate')";
                    }

                    if (mysqli_query($conn, $sql)) {
                        echo "<script>window.location='detail-pembayaran.php?success=Edit Data Berhasil';</script>";
                    } else {
                        echo 'Gagal edit: ' . mysqli_error($conn);
                    }
                }
            ?>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
