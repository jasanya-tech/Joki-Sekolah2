<?php include 'header.php' ?>

        <!-- content -->
            <div class="content">

                <div class="container">

                    <div class="box">
                    
                        <div class="box-header">
                            Upload Banner
                        </div>
                        
                        <div class="box-body">

                            <?php
                                if(isset($_GET['success'])){
                                    echo"<div class='alert alert-success'>".$_GET['success']."</div>";
                                }

                            ?>
                            
                            <form action="" method="POST" enctype="multipart/form-data">

                                <div class="box-header" style="margin-top:30px;">
                                    Upload Banner Sekolah
                                </div>

                                <form action="" method="POST" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>Pilih Gambar Banner (boleh lebih dari satu)</label>
                                        <input type="file" name="banner[]" class="input-control" multiple required>
                                    </div>
                                    <button type="button" class="btn" onclick="window.location = 'index.php'">Kembali</button>
                                    <input type="submit" name="upload_banner" value="Upload Banner" class="btn btn-simpan" onclick="window.location">
                                </form> 

                                <div class="box-header" style="margin-top:30px;">
                                    Banner Sekolah Saat Ini
                                </div>

                                <div class="banner-list">
                                    <?php
                                        $banners = mysqli_query($conn, "SELECT * FROM banner ORDER BY id DESC");
                                        while($b = mysqli_fetch_array($banners)){
                                            echo "<div style='display:inline-block; position:relative; margin:5px;'>
                                                    <img src='../uploads/banner/".$b['gambar']."' width='150px' style='border:1px solid #ddd;'>
                                                    <a href='tentang-sekolah.php?hapus_banner=".$b['id']."' onclick='return confirm(\"Yakin ingin menghapus banner ini?\")' 
                                                    style='position:absolute; top:5px; right:5px; background:red; color:white; padding:2px 6px; text-decoration:none; border-radius:50%; font-size:12px;'>×</a></div>";
                                        }
                                    ?>
                                </div>

                            </form>    

                            <?php 
                            
                                if(isset($_POST['submit'])){

                                    $tentang     = addslashes($_POST['tentang']);
                                    $currdate   = date('Y-m-d H:i:s');

                                    //menampung dan validasi data foto sekolah
                                    if($_FILES['foto_baru']['name'] != ''){

                                        $filename   = $_FILES['foto_baru']['name'];
                                        $tmpname    = $_FILES['foto_baru']['tmp_name'];
                                        $filesize   = $_FILES['foto_baru']['size'];

                                        $formatfile = pathinfo($filename, PATHINFO_EXTENSION);
                                        $rename     = 'sekolah'.time().'.'.$formatfile;

                                        $allowedtype = array('png', 'jpg', 'jpeg', 'svg', 'webp');

                                        if(!in_array($formatfile, $allowedtype)){

                                            echo '<div class="alert alert-error">Format file foto sekolah tidak sesuai</div>';

                                            return false;

                                        }elseif($filesize > 1000000){

                                            echo '<div class="alert alert-error">Ukuran file foto sekolah tidak boleh lebih dari 1 MB</div>';

                                            return false;

                                         }else{

                                            if(file_exists("../uploads/identitas/".$_POST['foto_lama'])){

                                                unlink("../uploads/identitas/".$_POST['foto_lama']);

                                            }

                                            move_uploaded_file($tmpname, "../uploads/identitas/".$rename);
                                        
                                        }
                                        

                                    }else{

                                        $rename = $_POST['foto_lama'];
                                    }

                                    $update = mysqli_query($conn, "UPDATE pengaturan SET 
                                            tentang_sekolah = '".$tentang."',
                                            foto_sekolah = '".$rename."',
                                            updated_at = '".$currdate."'
                                            WHERE id = '".$d->id."'
                                        ");

                                        if($update){
                                            echo "<script>window.location='tentang-sekolah.php?success=Edit Data Berhasil'</script>";
                                        }else{
                                            echo 'gagal edit'.mysqli_error($conn);
                                        }
                                }

                                if(isset($_POST['upload_banner'])){
                                    $currdate = date('Y-m-d H:i:s');
                                    $jumlah = count($_FILES['banner']['name']);
                                    $allowedtype = array('png', 'jpg', 'jpeg', 'svg', 'webp');

                                    for($i = 0; $i < $jumlah; $i++){
                                    $filename = $_FILES['banner']['name'][$i];
                                    $tmpname = $_FILES['banner']['tmp_name'][$i];
                                    $filesize = $_FILES['banner']['size'][$i];

                                    $formatfile = pathinfo($filename, PATHINFO_EXTENSION);
                                    $rename = 'banner'.time().$i.'.'.$formatfile;

                                        if(!in_array($formatfile, $allowedtype)){
                                            echo "<div class='alert alert-error'>File $filename tidak didukung</div>";
                                            continue;
                                        }

                                        if($filesize > 20000000){
                                            echo "<div class='alert alert-error'>File $filename melebihi 2 MB</div>";
                                            continue;
                                        }

                                        if(move_uploaded_file($tmpname, "../uploads/banner/".$rename)){
                                            mysqli_query($conn, "INSERT INTO banner (gambar, created_at) VALUES ('$rename', '$currdate')");
                                        }
                                        }

                                        echo "<script>window.location='tentang-sekolah.php?success=Upload Banner Berhasil'</script>";
                                }

                                if(isset($_GET['hapus_banner'])){
                                    $id_banner = $_GET['hapus_banner'];
                                    $get = mysqli_query($conn, "SELECT * FROM banner WHERE id = '$id_banner'");
                                    if(mysqli_num_rows($get) > 0){
                                        $b = mysqli_fetch_object($get);
                                        if(file_exists("../uploads/banner/".$b->gambar)){
                                        unlink("../uploads/banner/".$b->gambar);
                                        }

                                        $delete = mysqli_query($conn, "DELETE FROM banner WHERE id = '$id_banner'");
                                        if($delete){
                                            echo "<script>window.location='tentang-sekolah.php?success=Banner berhasil dihapus'</script>";
                                        } else {
                                            echo "<div class='alert alert-error'>Gagal menghapus banner</div>";
                                        }
                                    }
                                }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
<?php include 'footer.php' ?>