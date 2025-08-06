<?php
    session_start();
    include '../koneksi.php';
    if(!isset($_SESSION['status_login'])){
        echo "<script>window.location = '../login.php?msg=Harap Login Terlebih Dahulu!'</script> ";
    }
    date_default_timezone_set("Asia/Jakarta");

    $identitas = mysqli_query($conn, "SELECT * FROM pengaturan ORDER BY id DESC LIMIT 1");
    $d = mysqli_fetch_object($identitas);
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" href="../uploads/identitas/<?= $d->favicon ?>">
        <title>Panel Admin - <?= $d->nama ?></title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" 
        integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <script src="https://cdn.tiny.cloud/1/85kz6ofg3e779t3nfkzd9dp0dt2493q2zbxq973kqpk5hvge/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
        <script>
            tinymce.init({
            selector: '#keterangan',
            plugins: [
            // Core editing features
            'anchor', 'autolink', 'charmap', 'codesample', 'emoticons', 'image', 'link', 'lists', 'media', 'searchreplace', 'table', 'visualblocks', 'wordcount',
            // Your account includes a free trial of TinyMCE premium features
            // Try the most popular premium features until May 30, 2025:
            'checklist', 'mediaembed', 'casechange', 'formatpainter', 'pageembed', 'a11ychecker', 'tinymcespellchecker', 'permanentpen', 'powerpaste', 'advtable', 'advcode', 'editimage', 'advtemplate', 'ai', 'mentions', 'tinycomments', 'tableofcontents', 'footnotes', 'mergetags', 'autocorrect', 'typography', 'inlinecss', 'markdown','importword', 'exportword', 'exportpdf'
            ],
            toolbar: 'undo redo | blocks fontfamily fontsize | bold italic underline strikethrough | link image media table mergetags | addcomment showcomments | spellcheckdialog a11ycheck typography | align lineheight | checklist numlist bullist indent outdent | emoticons charmap | removeformat',
            tinycomments_mode: 'embedded',
            tinycomments_author: 'Author name',
            mergetags_list: [
            { value: 'First.Name', title: 'First Name' },
            { value: 'Email', title: 'Email' },
            ],
            ai_request: (request, respondWith) => respondWith.string(() => Promise.reject('See docs to implement AI Assistant')),
            });
        </script>

    </head>

    <body class="bg-light">
    
            <!-- navbar -->
            <div class="navbar">

                <div class="container">

                    <!-- navbar brand -->
                    <h2 class="nav-brand float-left"><a href="index.php"><?= $d->nama ?></a></h2>

                    <!-- navbar menu-->
                    <ul class="nav-menu float-left">
                        <li><a href="index.php">Dashboard</a></li>

                        <?php if($_SESSION['ulevel'] == 'Super Admin'){ ?>

                        <li><a href="pengguna.php">Pengguna</a></li>

                        <?php }elseif($_SESSION['ulevel'] == 'Admin'){ ?>
                            <li>
                                <a href="#">PPDB<i class="fa fa-caret-down"></i></a>

                                <!-- sub menu -->
                                <ul class="dropdown">
                                    <li><a href="tata-tertib.php">Tata Tertib Sekolah</a></li>
                                    <li><a href="data-daftar-sekolah.php">Data Pendaftaran Sekolah</a></li>
                                    <li><a href="pembayaran.php">Data Pembayaran</a></li>
                                    <li><a href="biaya.php">Keterangan Biaya</a></li>
                                    <li><a href="surat-perjanjian.php">Surat Perjanjian</a></li>
                                    <li><a href="detail-pembayaran.php">Detail Pembayaran</a></li>
                                </ul>
                            </li>
                            <li><a href="galeri.php">Galeri</a></li>
                            <li><a href="informasi.php">Berita</a></li>
                            <li><a href="sarpras.php">Sarpras</a></li>
                            <li>
                                <a href="#">Pengaturan<i class="fa fa-caret-down"></i></a>

                                <!-- sub menu -->
                                <ul class="dropdown">
                                    <li><a href="identitas-sekolah.php">Identitas Sekolah</a></li>
                                    <li><a href="tentang-sekolah.php">Tentang Sekolah</a></li>
                                    <li><a href="kepala-sekolah.php">Kepala Sekolah</a></li>
                                    <li><a href="upload-banner.php">Banner</a></li>
                                    <li><a href="sejarah-sekolah.php">Sejarah Sekolah</a></li>
                                    <li><a href="visi-misi.php">Visi dan Misi</a></li>
                                </ul>
                            </li>
                        <?php }?>

                        <li>
                            <a href="#"><?= $_SESSION['uname'] ?> (<?= $_SESSION['ulevel'] ?>) <i class="fa fa-caret-down"></i></a>

                            <!-- sub menu -->
                            <ul class="dropdown">
                                <li><a href="ubah-password.php">Ubah Password</a></li>
                                <li><a href="logout.php">Keluar</a></li>
                            </ul>
                        </li>
                    </ul>
                    <div class="clearfix"></div>
                </div>
            </div>