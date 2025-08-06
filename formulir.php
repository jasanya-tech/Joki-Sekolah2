<?php include 'header.php'; ?>
<link rel="stylesheet" href="style.css">
<?php
// Pastikan user telah menyetujui tata tertib
if (!isset($_GET['setuju'])) {
    header("Location: tatib.php");
    exit;
}
?>

<div class="form-container">
    <h2 class=form-title>Formulir Pendaftaran PPDB</h2>
    A. Data Pribadi (Wajib Diisi)

    <form action="data-ortu.php" method="post" enctype="multipart/form-data">
        <label>1. Nama Lengkap sesuai Akte Kelahiran*</label>
        <input type="text" name="nama_lengkap" required>

        <label>2. Jenis Kelamin*</label>
        <select name="jenis_kelamin" required>
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="Laki-laki">Laki-laki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        <label>3. No. Registrasi Akte Kelahiran*</label>
        <input type="text" name="no_reg_akte" required>

        <label>4. Nomor Induk Kependudukan (NIK)*</label>
        <input type="text" name="nik" required>

        <label>5. NISN </label>
        <input type="text" name="nisn">

        <label>6. Tempat Tanggal Lahir*</label>
        <input type="text" name="ttl" required>

        <label>7. Agama*</label>
        <input type="text" name="agama" value="Islam" readonly>

        <label>8. Asal Sekolah*</label>
        <input type="text" name="asal_sekolah" required>

        <label>9. No. Seri Ijazah*</label>
        <select name="seri_ijazah" required>
            <option value="">-- Pilih Jenjang --</option>
            <option value="SD">SD</option>
            <option value="SMP">SMP</option>
        </select>

        <label>10. No. Seri SKHUN*</label>
        <select name="seri_skhun" required>
            <option value="">-- Pilih Jenjang --</option>
            <option value="SD">SD</option>
            <option value="SMP">SMP</option>
        </select>

        <label>11. Berkebutuhan Khusus*</label>
        <select name="kebutuhan_khusus" required>
            <option value="">-- Pilih --</option>
            <option>Tidak</option>
            <option>Down Sindrom</option>
            <option>Autis</option>
            <option>Hiper Aktif</option>
            <option>Indigo</option>
            <option>Tuna Rungu</option>
            <option>Tuna Wicara</option>
            <option>Tuna Daksa</option>
            <option>Grahita</option>
            <option>Cerdas Istimewa</option>
            <option>Kesulitan Belajar</option>
        </select>

        <label>12. Alamat Lengkap*</label>
        <textarea name="alamat_lengkap" required></textarea>

        <label>13. Kelurahan*</label>
        <input type="text" name="kelurahan" required>

        <label>14. Kecamatan*</label>
        <input type="text" name="kecamatan" required>

        <label>15. Tempat Tinggal*</label>
        <select name="tempat_tinggal" required>
            <option value="">-- Pilih --</option>
            <option>Bersama orang tua</option>
            <option>Wali</option>
            <option>Kost</option>
            <option>Asrama</option>
            <option>Panti Asuhan</option>
        </select>

        <label>16. Transportasi*</label>
        <select name="transportasi" required>
            <option value="">-- Pilih --</option>
            <option>Jalan kaki</option>
            <option>Kendaraan umum</option>
            <option>Sepeda motor</option>
            <option>Kendaraan pribadi</option>
        </select>

        <label>17. No. HP Calon Siswa*</label>
        <input type="text" name="no_hp" required>

        <label>18. E-mail Pribadi*</label>
        <input type="email" name="email" required>

        <label>19. Penerima KPS/KKS/PKHIP/KJP*</label>
        <select name="bantuan" id="bantuan" onchange="tampilkanOpsiBantuan()" required>
            <option value="">-- Pilih --</option>
            <option value="Tidak">Tidak</option>
            <option value="Ya">Ya</option>
        </select>

        <div id="opsiBantuan" style="display: none;">
            <label>Pilih Jenis Bantuan</label>
            <select name="jenis_bantuan">
                <option value="">-- Pilih --</option>
                <option>KPS</option>
                <option>KKS</option>
                <option>PKHIP</option>
                <option>KJP</option>
            </select>
        </div>

        <label>20. Kewarganegaraan*</label>
        <select name="kewarganegaraan" id="kewarganegaraan" onchange="tampilkanNegara()" required>
            <option value="">-- Pilih --</option>
            <option value="Indonesia">Indonesia</option>
            <option value="Asing">Asing</option>
        </select>

        <div id="negaraLain" style="display: none;">
            <label>Negara Asing</label>
            <input type="text" name="negara_asing">
        </div>

        <label>Upload Foto 3x4* (Maksimal 2MB)</label>
        <input type="file" name="foto" accept="image/*" required>

        <button type="submit">Lanjut ke Data Orang Tua</button>
    </form>
</div>

<script>
function tampilkanOpsiBantuan() {
    const bantuan = document.getElementById('bantuan');
    const opsi = document.getElementById('opsiBantuan');
    opsi.style.display = bantuan.value === 'Ya' ? 'block' : 'none';
}

function tampilkanNegara() {
    const kewarganegaraan = document.getElementById('kewarganegaraan');
    const negara = document.getElementById('negaraLain');
    negara.style.display = kewarganegaraan.value === 'Asing' ? 'block' : 'none';
}

// Validasi ukuran file foto maksimal 2MB
document.querySelector('form').addEventListener('submit', function(e) {
    const fileInput = document.querySelector('input[name="foto"]');
    const file = fileInput.files[0];

    if (file && file.size > 2 * 1024 * 1024) {
        alert('Ukuran foto tidak boleh lebih dari 2MB.');
        e.preventDefault();
    }
});
</script>

<?php include 'footer.php'; ?>
