<?php include 'header.php'; ?>
<?php
session_start();
include 'koneksi.php';

$id_pendaftar = $_SESSION['id_pendaftar'] ?? null;

// Ambil data jika pernah diisi
$existing = [];
if ($id_pendaftar) {
    $result = mysqli_query($conn, "SELECT * FROM surat_perjanjian WHERE id_pendaftar = '$id_pendaftar'");
    if (mysqli_num_rows($result) > 0) {
        $existing = mysqli_fetch_assoc($result);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi upload
    if ($_FILES['ttd_ortu']['size'] > 2 * 1024 * 1024 || $_FILES['ttd_siswa']['size'] > 2 * 1024 * 1024) {
        die("Ukuran file tanda tangan maksimal 2MB.");
    }

    $nama = $_POST['nama'];
    $ttl = $_POST['ttl'];
    $agama = $_POST['agama'];
    $alamat = $_POST['alamat'];

    // Upload file
    $folder = 'uploads/ttd/';
    if (!is_dir($folder)) mkdir($folder, 0777, true);

    $ttd_ortu_path = $folder . time() . "_ortu_" . basename($_FILES['ttd_ortu']['name']);
    move_uploaded_file($_FILES['ttd_ortu']['tmp_name'], $ttd_ortu_path);

    $ttd_siswa_path = $folder . time() . "_siswa_" . basename($_FILES['ttd_siswa']['name']);
    move_uploaded_file($_FILES['ttd_siswa']['tmp_name'], $ttd_siswa_path);

    // Jika data sudah ada → update
    if (!empty($existing)) {
        $query = "UPDATE surat_perjanjian SET 
            nama='$nama', ttl='$ttl', agama='$agama', alamat='$alamat', 
            ttd_ortu='$ttd_ortu_path', ttd_siswa='$ttd_siswa_path'
            WHERE id_pendaftar='$id_pendaftar'";
    } else {
        $query = "INSERT INTO surat_perjanjian (id_pendaftar, nama, ttl, agama, alamat, ttd_ortu, ttd_siswa) 
            VALUES ('$id_pendaftar', '$nama', '$ttl', '$agama', '$alamat', '$ttd_ortu_path', '$ttd_siswa_path')";
    }

    if (mysqli_query($conn, $query)) {
        header("Location: pembayaran.php");
        exit;
    } else {
        echo "Gagal menyimpan surat perjanjian: " . mysqli_error($conn);
    }
}
?>
<?php include 'koneksi.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="form-container pembayaran-container">
    <h2 class="pembayaran-title">Konfirmasi Pembayaran Formulir PPDB</h2>
    <p>Silakan transfer biaya awal sebesar:</p>
    <h3>Rp2.600.000</h3>
    <p>
    <p>Ke rekening berikut:</p>
    <ul>
        <li>Bank BRI - 041701000007302 a.n. Majelis Dikdasmen</li>
    </ul>
    
    <form action="pembayaran-proses.php" method="post" enctype="multipart/form-data">
        <label>Nama Pendaftar*</label>
        <input type="text" name="nama" required>

        <label>Upload Bukti Pembayaran (maks 2MB, JPG/PNG)*</label>
        <input type="file" name="bukti" accept="image/*" required>

        <button type="submit">Bayar</button>
    </form>
</div>


<?php include 'footer.php'; ?>