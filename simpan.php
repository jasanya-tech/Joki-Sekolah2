<?php
include '../koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $telp = $_POST['telp'];

    // Upload file
    $berkas_name = $_FILES['berkas']['name'];
    $tmp_name = $_FILES['berkas']['tmp_name'];
    $upload_path = '../uploads/pendaftaran/' . $berkas_name;

    if (move_uploaded_file($tmp_name, $upload_path)) {
        $insert = mysqli_query($conn, "INSERT INTO pendaftaran (nama, email, telp, berkas) 
            VALUES ('$nama', '$email', '$telp', '$berkas_name')");

        if ($insert) {
            // Ambil ID terakhir
            $id = mysqli_insert_id($conn);
            header("Location: pembayaran.php?id=$id");
            exit;
        } else {
            echo "Gagal menyimpan data.";
        }
    } else {
        echo "Gagal upload berkas.";
    }
}
?>
