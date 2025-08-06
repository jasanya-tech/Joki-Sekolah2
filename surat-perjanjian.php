<?php include 'header.php'; ?>
<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simpan ke session dulu
    foreach ($_POST as $key => $value) {
        $_SESSION['data_ortu'][$key] = $value;
    }

    // Simpan ke database
    $id_pendaftar = $_SESSION['id_pendaftar'];
    $ayah_nama = $_POST['ayah_nama'];
    $ayah_nik = $_POST['ayah_nik'];
    $ayah_ttl = $_POST['ayah_ttl'];
    $ayah_pendidikan = $_POST['ayah_pendidikan'];
    $ayah_pekerjaan = $_POST['ayah_pekerjaan'];
    $ayah_hp = $_POST['ayah_hp'];

    $ibu_nama = $_POST['ibu_nama'];
    $ibu_nik = $_POST['ibu_nik'];
    $ibu_ttl = $_POST['ibu_ttl'];
    $ibu_pendidikan = $_POST['ibu_pendidikan'];
    $ibu_pekerjaan = $_POST['ibu_pekerjaan'];
    $ibu_hp = $_POST['ibu_hp'];

    $wali_nama = $_POST['wali_nama'];
    $wali_nik = $_POST['wali_nik'];
    $wali_tahun_lahir = $_POST['wali_tahun_lahir'];
    $wali_pendidikan = $_POST['wali_pendidikan'];
    $wali_pekerjaan = $_POST['wali_pekerjaan'];

    $tinggi_badan = $_POST['tinggi_badan'];
    $berat_badan = $_POST['berat_badan'];
    $golongan_darah = $_POST['golongan_darah'];
    $jarak_tempuh = $_POST['jarak_tempuh'];
    $waktu_tempuh = $_POST['waktu_tempuh'];
    $jumlah_saudara = $_POST['jumlah_saudara'];

    // Simpan ke tabel data_ortu
    $query = "INSERT INTO data_ortu (
        id_pendaftar, ayah_nama, ayah_nik, ayah_ttl, ayah_pendidikan, ayah_pekerjaan, ayah_hp,
        ibu_nama, ibu_nik, ibu_ttl, ibu_pendidikan, ibu_pekerjaan, ibu_hp,
        wali_nama, wali_nik, wali_tahun_lahir, wali_pendidikan, wali_pekerjaan,
        tinggi_badan, berat_badan, golongan_darah, jarak_tempuh, waktu_tempuh, jumlah_saudara
    ) VALUES (
        '$id_pendaftar', '$ayah_nama', '$ayah_nik', '$ayah_ttl', '$ayah_pendidikan', '$ayah_pekerjaan', '$ayah_hp',
        '$ibu_nama', '$ibu_nik', '$ibu_ttl', '$ibu_pendidikan', '$ibu_pekerjaan', '$ibu_hp',
        '$wali_nama', '$wali_nik', '$wali_tahun_lahir', '$wali_pendidikan', '$wali_pekerjaan',
        '$tinggi_badan', '$berat_badan', '$golongan_darah', '$jarak_tempuh', '$waktu_tempuh', '$jumlah_saudara'
    )";

    if (mysqli_query($conn, $query)) {
        header("Location: surat-perjanjian.php");
        exit;
    } else {
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>

<link rel="stylesheet" href="style.css">

<div class="form-container">
    <h2>Formulir Pendaftaran PPDB - SURAT PERJANJIAN SISWA</h2>
    <p>Yang bertanda tangan di bawah ini:</p>

    <form action="pembayaran.php" method="post" enctype="multipart/form-data" onsubmit="return cekPersetujuan();">
        <label>Nama*</label>
        <input type="text" name="nama" required>

        <label>Tempat/Tgl Lahir*</label>
        <input type="text" name="ttl" required>

        <label>Agama*</label>
        <input type="text" name="agama" required>

        <label>Alamat Rumah*</label>
        <textarea name="alamat" required></textarea>

        <h3>Pernyataan</h3>
        <p>
            Sebagai seorang siswa SMA Muhammadiyah 15 Jakarta saya berjanji dengan ikhlas dan sungguh-sungguh serta penuh tanggung jawab tanpa paksaan dari siapapun terhadap ketentuan-ketentuan yang tercantum di bawah ini:
        </p>
        <br>
        <p>
            Setelah membaca, memahami Tata Tertib dan Peraturan Akademis yang berlaku di SMA Muhammadiyah 15 Jakarta, maka dengan ini saya menyatakan MENYETUJUI DAN MENTAATI tata tertib dan peraturan akademis tersebut, dan apabila saya melanggar tata tertib dan peraturan akademis tersebut, maka saya siap menerima sanksi apapun yang diberikan sebagaimana diatur dalam tata tertib dan peraturan akademis tersebut. Demikian pernyataan ini saya buat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.
        </p>

        <div class="checkbox-agree">
            <input type="checkbox" id="setuju" name="setuju">
            <label for="setuju">Saya telah membaca dan menyetujui surat perjanjian sekolah</label>
        </div>

        <button type="submit">Lanjut Ke Pembayaran</button>
    </form>
</div>

<script>
    function cekPersetujuan() {
        const ceklis = document.getElementById("setuju");
        if (!ceklis.checked) {
            alert("Anda harus menyetujui tata tertib terlebih dahulu.");
            return false;
        }
        return true;
    }
</script>

<?php include 'footer.php'; ?>