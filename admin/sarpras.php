<?php include 'header.php' ?>

<?php
    // Ambil data untuk ditampilkan
    $sarana_prasarana = mysqli_query($conn, "SELECT * FROM sarana_prasarana WHERE id = 1");
    $sp = mysqli_fetch_object($sarana_prasarana);
?>

		<!-- content -->
		<div class="content">

			<div class="container">

				<div class="box">

					<div class="box-header">
						Sarana dan Prasarana Sekolah
					</div>

					<div class="box-body">

						<?php
							if(isset($_GET['success'])){
								echo "<div class='alert alert-success'>".$_GET['success']."</div>";
							}
						?>
						
						<form action="" method="POST" enctype="multipart/form-data">

							<div class="form-group">
								<label>Sarana dan Prasarana Sekolah</label>
								<textarea name="tentang" class="input-control" placeholder="Sarpras Sekolah" id="keterangan"><?= $sp->deskripsi ?></textarea>
							</div>

							<div class="form-group">
								<label>Foto Sekolah</label>
								<img src="../uploads/sarpras/<?= $sp->gambar ?>" width="200px" class="image">
								<input type="hidden" name="foto_lama" value="<?= $d->foto_sekolah ?>">
								<input type="file" name="foto_baru" class="input-control">
							</div>

							<input type="submit" name="submit" value="Simpan Perubahan" class="btn btn-blue">

						</form>

						<?php
                        if (isset($_POST['submit'])) {
                                $tentang  = addslashes($_POST['tentang']);
                                $currdate = date('Y-m-d H:i:s');

                                // Cek upload gambar baru
                            if ($_FILES['foto_baru']['name'] != '') {
                                $filename  = $_FILES['foto_baru']['name'];
                                $tmpname   = $_FILES['foto_baru']['tmp_name'];
                                $filesize  = $_FILES['foto_baru']['size'];

                                $formatfile = pathinfo($filename, PATHINFO_EXTENSION);
                                $rename     = time() . '_' . $filename;

                                $allowedtype = ['png', 'jpg', 'jpeg', 'gif'];

                                if (!in_array($formatfile, $allowedtype)) {
                                    echo '<div class="alert alert-error">Format file foto tidak diizinkan.</div>';
                                    return false;
                                } elseif ($filesize > 10000000) {
                                    echo '<div class="alert alert-error">Ukuran file tidak boleh lebih dari 10 MB.</div>';
                                    return false;
                                } else {
                                    if (file_exists("../uploads/sarpras/" . $_POST['foto_lama'])) {
                                    unlink("../uploads/sarpras/" . $_POST['foto_lama']);
                                    }
                                    move_uploaded_file($tmpname, "../uploads/sarpras/" . $rename);
                                }
                            } else {
                                $rename = $_POST['foto_lama'];
                            }

                            // Update ke tabel yang benar
                            $update = mysqli_query($conn, "UPDATE sarana_prasarana SET
                                deskripsi = '$tentang',
                                gambar = '$rename',
                                updated_at = '$currdate'
                                WHERE id = 1
                            ");

                            if ($update) {
                                echo "<script>window.location='sarpras.php?success=Edit Data Berhasil'</script>";
                            } else {
                                echo 'Gagal edit: ' . mysqli_error($conn);
                            }
                        }
                        ?>

					</div>

				</div>

			</div>

		</div>

<?php include 'footer.php' ?>