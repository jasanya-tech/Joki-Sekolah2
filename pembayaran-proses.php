<?php
include 'koneksi.php';

$nama = $_POST['nama'];
$jumlah = 100000;

// Upload file bukti pembayaran
$dir_upload = "uploads/bukti_pembayaran/";
$bukti = $_FILES['bukti'];
$bukti_name = basename($bukti['name']);
$bukti_path = $dir_upload . $bukti_name;

// Validasi ukuran (maks 2MB)
if ($bukti['size'] > 2 * 1024 * 1024) {
    echo "Ukuran file melebihi 2MB!";
    exit();
}

move_uploaded_file($bukti['tmp_name'], $bukti_path);

// Simpan ke database
$sql = "INSERT INTO pembayaran (nama, jumlah, bukti_pembayaran) 
        VALUES ('$nama', $jumlah, '$bukti_name')";

if (mysqli_query($conn, $sql)) {
    header("Location: pembayaran-sukses.php");
    exit();
} else {
    echo "Gagal menyimpan pembayaran: " . mysqli_error($conn);
}
?>