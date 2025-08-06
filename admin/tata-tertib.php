<?php include 'header.php'; ?>

<?php
    // Ambil data tata tertib
    $tatib = mysqli_query($conn, "SELECT * FROM tatatertib WHERE id = 1");
    $t = mysqli_fetch_object($tatib);
?>

<!-- content -->
<div class="content">
    <div class="container">
        <div class="box">
            <div class="box-header">
                Tata Tertib Sekolah
            </div>
            <div class="box-body">

            <?php
                if(isset($_GET['success'])){
                    echo "<div class='alert alert-success'>".$_GET['success']."</div>";
                }
            ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Isi Tata Tertib</label>
                    <textarea name="tata_tertib" class="input-control" placeholder="Tulis tata tertib sekolah di sini" id="keterangan"><?= isset($t->isi) ? $t->isi : '' ?></textarea>
                </div>

                <input type="submit" name="submit" value="Simpan Perubahan" class="btn btn-blue">
            </form>

            <?php
                if(isset($_POST['submit'])){
                    $tata_tertib = addslashes($_POST['tata_tertib']);
                    $currdate    = date('Y-m-d H:i:s');

                    $cek = mysqli_query($conn, "SELECT * FROM tatatertib WHERE id = 1");
                    if(mysqli_num_rows($cek) > 0){
                        $update = mysqli_query($conn, "UPDATE tatatertib SET 
                            isi = '".$tata_tertib."', 
                            updated_at = '".$currdate."' 
                            WHERE id = 1");
                    } else {
                        $update = mysqli_query($conn, "INSERT INTO tatatertib (id, isi, updated_at) VALUES (1, '".$tata_tertib."', '".$currdate."')");
                    }

                    if($update){
                        echo "<script>window.location='tata-tertib.php?success=Edit Data Berhasil'</script>";
                    } else {
                        echo 'Gagal edit: '.mysqli_error($conn);
                    }
                }
            ?>

            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
