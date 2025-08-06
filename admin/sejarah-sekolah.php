<?php include 'header.php'; ?>

    <?php

        // Ambil data untuk ditampilkan
        $sejarah = mysqli_query($conn, "SELECT * FROM sejarah WHERE id = 1");
        $s = mysqli_fetch_object($sejarah);
    ?>

    <!-- content -->
    <div class="content">
        <div class="container">
            <div class="box">
                <div class="box-header">
                    Sejarah Sekolah
                </div>
                <div class="box-body">

                <?php
                    if(isset($_GET['success'])){
                        echo "<div class='alert alert-success'>".$_GET['success']."</div>";
                    }
                ?>

                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="form-group">
                        <label>Sejarah Sekolah</label>
                        <textarea name="tentang" class="input-control" placeholder="Sejarah Sekolah" id="keterangan"><?= isset($s->sejarah_sekolah) ? $s->sejarah_sekolah : '' ?></textarea>
                    </div>
                    <input type="submit" name="submit" value="Simpan Perubahan" class="btn btn-blue">
                </form>

                <?php
                    if(isset($_POST['submit'])){
                        $tentang  = addslashes($_POST['tentang']);
                        $currdate = date('Y-m-d H:i:s');

                        $cek = mysqli_query($conn, "SELECT * FROM sejarah WHERE id = 1");
                        if(mysqli_num_rows($cek) > 0){
                            $update = mysqli_query($conn, "UPDATE sejarah SET 
                                sejarah_sekolah = '".$tentang."', 
                                updated_at = '".$currdate."' 
                                WHERE id = 1");
                        } else {
                            $update = mysqli_query($conn, "INSERT INTO sejarah (id, sejarah_sekolah, updated_at) VALUES (1, '".$tentang."', '".$currdate."')");
                        }

                        if($update){
                            echo "<script>window.location='sejarah-sekolah.php?success=Edit Data Berhasil'</script>";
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