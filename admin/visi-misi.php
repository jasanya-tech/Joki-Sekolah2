<?php include 'header.php'; ?>

<?php
    // Ambil data untuk ditampilkan
    $visimisi = mysqli_query($conn, "SELECT * FROM visimisi WHERE id = 1");
    $v = mysqli_fetch_object($visimisi);
?>

<!-- content -->
<div class="content">
    <div class="container">
        <div class="box">
            <div class="box-header">
                Visi dan Misi Sekolah
            </div>
            <div class="box-body">

            <?php
                if(isset($_GET['success'])){
                    echo "<div class='alert alert-success'>".$_GET['success']."</div>";
                }
            ?>

            <form action="" method="POST">
                <div class="form-group">
                    <label>Visi Sekolah</label>
                    <textarea name="visi" class="input-control" placeholder="Tulis visi sekolah di sini" id="keterangan"><?= isset($v->visi) ? $v->visi : '' ?></textarea>
                </div>

                <div class="form-group">
                    <label>Misi Sekolah</label>
                    <textarea name="misi" class="input-control" placeholder="Tulis misi sekolah di sini" id="keterangan"><?= isset($v->misi) ? $v->misi : '' ?></textarea>
                </div>

                <input type="submit" name="submit" value="Simpan Perubahan" class="btn btn-blue">
            </form>

            <?php
                if(isset($_POST['submit'])){
                    $visi     = addslashes($_POST['visi']);
                    $misi     = addslashes($_POST['misi']);
                    $currdate = date('Y-m-d H:i:s');

                    $cek = mysqli_query($conn, "SELECT * FROM visimisi WHERE id = 1");
                    if(mysqli_num_rows($cek) > 0){
                        $update = mysqli_query($conn, "UPDATE visimisi SET 
                            visi = '".$visi."', 
                            misi = '".$misi."', 
                            updated_at = '".$currdate."' 
                            WHERE id = 1");
                    } else {
                        $update = mysqli_query($conn, "INSERT INTO visimisi (id, visi, misi, updated_at) VALUES (1, '".$visi."', '".$misi."', '".$currdate."')");
                    }

                    if($update){
                        echo "<script>window.location='visi-misi.php?success=Edit Data Berhasil'</script>";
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
