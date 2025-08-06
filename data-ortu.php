<?php include 'header.php'; ?>
<?php
session_start();
include 'koneksi.php'; // Pastikan file ini berisi koneksi ke database

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validasi file
    if ($_FILES['foto']['size'] > 2 * 1024 * 1024) {
        die("Ukuran foto tidak boleh lebih dari 2MB.");
    }

    // Ambil data dari form
    $nama_lengkap = $_POST['nama_lengkap'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $no_reg_akte = $_POST['no_reg_akte'];
    $nik = $_POST['nik'];
    $nisn = $_POST['nisn'];
    $ttl = $_POST['ttl'];
    $agama = $_POST['agama'];
    $asal_sekolah = $_POST['asal_sekolah'];
    $seri_ijazah = $_POST['seri_ijazah'];
    $seri_skhun = $_POST['seri_skhun'];
    $kebutuhan_khusus = $_POST['kebutuhan_khusus'];
    $alamat_lengkap = $_POST['alamat_lengkap'];
    $kelurahan = $_POST['kelurahan'];
    $kecamatan = $_POST['kecamatan'];
    $tempat_tinggal = $_POST['tempat_tinggal'];
    $transportasi = $_POST['transportasi'];
    $no_hp = $_POST['no_hp'];
    $email = $_POST['email'];
    $bantuan = $_POST['bantuan'];
    $jenis_bantuan = isset($_POST['jenis_bantuan']) ? $_POST['jenis_bantuan'] : '';
    $kewarganegaraan = $_POST['kewarganegaraan'];
    $negara_asing = isset($_POST['negara_asing']) ? $_POST['negara_asing'] : '';

    // Upload foto
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];
    $folder = "uploads/foto";
    $path_foto = $folder . time() . "_" . basename($foto);
    move_uploaded_file($tmp, $path_foto);

    // Simpan ke database
    $query = "INSERT INTO data_pribadi (
        nama_lengkap, jenis_kelamin, no_reg_akte, nik, nisn, ttl, agama, asal_sekolah, seri_ijazah, seri_skhun,
        kebutuhan_khusus, alamat_lengkap, kelurahan, kecamatan, tempat_tinggal, transportasi, no_hp, email,
        bantuan, jenis_bantuan, kewarganegaraan, negara_asing, foto
    ) VALUES (
        '$nama_lengkap', '$jenis_kelamin', '$no_reg_akte', '$nik', '$nisn', '$ttl', '$agama', '$asal_sekolah', '$seri_ijazah', '$seri_skhun',
        '$kebutuhan_khusus', '$alamat_lengkap', '$kelurahan', '$kecamatan', '$tempat_tinggal', '$transportasi', '$no_hp', '$email',
        '$bantuan', '$jenis_bantuan', '$kewarganegaraan', '$negara_asing', '$path_foto'
    )";

    if (mysqli_query($conn, $query)) {
        // Ambil ID terakhir
        $id = mysqli_insert_id($conn);
        $_SESSION['id_pendaftar'] = $id;

        // Arahkan ke halaman data orang tua
        header("Location: data-ortu.php");
        exit;
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}

?>
<link rel="stylesheet" href="style.css">

<div class="form-container">
    <h2>Formulir Pendaftaran PPDB - B. Data Orang Tua & Rinci Peserta Didik</h2>

    <form action="surat-perjanjian.php" method="post" enctype="multipart/form-data">

        <!-- B. Data Ayah Kandung -->
        <h3>B. Data Ayah Kandung (Wajib Diisi)</h3>

        <label>1. Nama Bapak Kandung*</label>
        <input type="text" name="ayah_nama" required>

        <label>2. Nomor Induk Kependudukan (NIK)*</label>
        <input type="text" name="ayah_nik" required>

        <label>3. Tempat Tanggal Lahir*</label>
        <input type="text" name="ayah_ttl" required>

        <label>4. Pendidikan Bapak*</label>
        <input type="text" name="ayah_pendidikan" required>

        <label>5. Pekerjaan Bapak*</label>
        <input type="text" name="ayah_pekerjaan" required>

        <label>6. No. HP Orang Tua (Ayah)*</label>
        <input type="text" name="ayah_hp" required>

        <!-- C. Data Ibu Kandung -->
        <h3>C. Data Ibu Kandung (Wajib Diisi)</h3>

        <label>1. Nama Ibu Kandung*</label>
        <input type="text" name="ibu_nama" required>

        <label>2. Nomor Induk Kependudukan (NIK)*</label>
        <input type="text" name="ibu_nik" required>

        <label>3. Tempat Tanggal Lahir*</label>
        <input type="text" name="ibu_ttl" required>

        <label>4. Pendidikan Ibu*</label>
        <input type="text" name="ibu_pendidikan" required>

        <label>5. Pekerjaan Ibu*</label>
        <input type="text" name="ibu_pekerjaan" required>

        <label>6. No. HP Orang Tua (Ibu)*</label>
        <input type="text" name="ibu_hp" required>

        <!-- D. Data Wali -->
        <h3>D. Data Wali (Opsional)</h3>

        <label>1. Nama Wali</label>
        <input type="text" name="wali_nama">

        <label>2. Nomor Induk Kependudukan (NIK)</label>
        <input type="text" name="wali_nik">

        <label>3. Tahun Lahir</label>
        <input type="text" name="wali_tahun_lahir">

        <label>4. Pendidikan Wali</label>
        <input type="text" name="wali_pendidikan">

        <label>5. Pekerjaan Wali</label>
        <input type="text" name="wali_pekerjaan">

        <!-- E. Data Rinci Peserta Didik -->
        <h3>E. Data Rinci Peserta Didik (Wajib Diisi)</h3>

        <label>1. Tinggi Badan (cm)*</label>
        <input type="number" name="tinggi_badan" required>

        <label>2. Berat Badan (kg)*</label>
        <input type="number" name="berat_badan" required>

        <label>3. Golongan Darah*</label>
        <select name="golongan_darah" required>
            <option value="">-- Pilih --</option>
            <option>A</option>
            <option>B</option>
            <option>AB</option>
            <option>O</option>
            <option>Tidak Tahu</option>
        </select>

        <label>4. Jarak Tempat Tinggal ke Sekolah*</label>
        <input type="text" name="jarak_tempuh" placeholder="Contoh: 2 km / 1500 m" required>

        <label>5. Jumlah Saudara Kandung*</label>
        <select name="jumlah_saudara" required>
            <option value="">-- Pilih --</option>
            <?php for ($i = 1; $i <= 20; $i++) { ?>
                <option value="<?= $i ?>"><?= $i ?></option>
            <?php } ?>
        </select>

        <button type="submit">Lanjut</button>
    </form>
</div>

<?php include 'footer.php'; ?>