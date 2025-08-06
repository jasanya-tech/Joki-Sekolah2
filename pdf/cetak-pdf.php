<?php
require '../dompdf/autoload.inc.php';
use Dompdf\Dompdf;

// Include your database connection file
include '../koneksi.php';

// Check if the 'id' parameter is set in the URL
if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

// Sanitize and validate the 'id' parameter
$id = intval($_GET['id']);
if ($id <= 0) {
    die("ID tidak valid.");
}

// Prepare the SQL query to fetch data from three tables
// using LEFT JOIN to ensure all data_pribadi records are included
// even if there's no matching data in data_ortu or surat_perjanjian
$query = mysqli_query($conn, "
    SELECT 
        p.*, 
        o.ayah_nama,
        o.ayah_nik,
        o.ayah_ttl,
        o.ayah_pendidikan,
        o.ayah_pekerjaan,
        o.ayah_hp, 
        o.ibu_nama,
        o.ibu_nik,
        o.ibu_ttl,
        o.ibu_pendidikan,
        o.ibu_pekerjaan,  
        o.ibu_hp,
        o.tinggi_badan,
        o.berat_badan,
        o.golongan_darah,
        o.jarak_tempuh,
        o.waktu_tempuh,
        o.jumlah_saudara, 
        s.ttd_ortu, 
        s.ttd_siswa
    FROM data_pribadi p
    LEFT JOIN data_ortu o ON p.id = o.id_pendaftar
    LEFT JOIN surat_perjanjian s ON p.id = s.id_pendaftar
    WHERE p.id = $id
");

// Check if data was found
$data = mysqli_fetch_assoc($query);
if (!$data) {
    die("Data tidak ditemukan untuk ID: " . htmlspecialchars($id));
}

// Prepare photo path if available and exists
$fotoPath = '';
// Check if 'foto' key exists and is not empty, then check if the file exists
if (isset($data['foto']) && !empty($data['foto']) && file_exists("../" . $data['foto'])) {
    // Read the file content and encode it to base64 for embedding in HTML
    $fotoPath = 'data:image/jpeg;base64,' . base64_encode(file_get_contents("../" . $data['foto']));
}

// Start building the HTML content for the PDF
$html = '
    <h2 style="text-align:center;">Formulir Pendaftaran Peserta Didik Baru (PPDB)</h2>
    <table width="100%" border="1" cellspacing="0" cellpadding="8">
        <tr><th>1. Nama Lengkap sesuai Akte Kelahiran</th><td>' . htmlspecialchars($data['nama_lengkap'] ?? '') . '</td></tr>
        <tr><th>2. Jenis Kelamin</th><td>' . htmlspecialchars($data['jenis_kelamin'] ?? '') . '</td></tr>
        <tr><th>3. No. Registrasi Akte Kelahiran</th><td>' . htmlspecialchars($data['no_reg_akte'] ?? '') . '</td></tr>
        <tr><th>4. NIK</th><td>' . htmlspecialchars($data['nik'] ?? '') . '</td></tr>
        <tr><th>5. NISN</th><td>' . htmlspecialchars($data['nisn'] ?? '') . '</td></tr>
        <tr><th>6. Tempat Tanggal Lahir</th><td>' . htmlspecialchars($data['ttl'] ?? '') . '</td></tr>
        <tr><th>7. Agama</th><td>' . htmlspecialchars($data['agama'] ?? '') . '</td></tr>
        <tr><th>8. Asal Sekolah</th><td>' . htmlspecialchars($data['asal_sekolah'] ?? '') . '</td></tr>
        <tr><th>9. No. Seri Ijazah</th><td>' . htmlspecialchars($data['seri_ijazah'] ?? '') . '</td></tr>
        <tr><th>10. No. Seri SKHUN</th><td>' . htmlspecialchars($data['seri_skhun'] ?? '') . '</td></tr>
        <tr><th>11. Berkebutuhan Khusus</th><td>' . htmlspecialchars($data['kebutuhan_khusus'] ?? '') . '</td></tr>
        <tr><th>12. Alamat Lengkap</th><td>' . nl2br(htmlspecialchars($data['alamat_lengkap'] ?? '')) . '</td></tr>
        <tr><th>13. Kelurahan</th><td>' . htmlspecialchars($data['kelurahan'] ?? '') . '</td></tr>
        <tr><th>14. Kecamatan</th><td>' . htmlspecialchars($data['kecamatan'] ?? '') . '</td></tr>
        <tr><th>15. Tempat Tinggal</th><td>' . htmlspecialchars($data['tempat_tinggal'] ?? '') . '</td></tr>
        <tr><th>16. Transportasi</th><td>' . htmlspecialchars($data['transportasi'] ?? '') . '</td></tr>
        <tr><th>17. No. HP Calon Siswa</th><td>' . htmlspecialchars($data['no_hp'] ?? '') . '</td></tr>
        <tr><th>18. E-mail Pribadi</th><td>' . htmlspecialchars($data['email'] ?? '') . '</td></tr>
        <tr><th>19. Penerima Bantuan</th><td>' . htmlspecialchars($data['bantuan'] ?? '') . '</td></tr>';

        if (!empty($data['jenis_bantuan'])) {
            $html .= '<tr><th>&emsp;&emsp;Jenis Bantuan</th><td>' . htmlspecialchars($data['jenis_bantuan']) . '</td></tr>';
        }

        $html .= '
            <tr><th>20. Kewarganegaraan</th><td>' . htmlspecialchars($data['kewarganegaraan'] ?? '') . '</td></tr>';

        if (!empty($data['negara_asing'])) {
            $html .= '<tr><th>&emsp;&emsp;Negara Asing</th><td>' . htmlspecialchars($data['negara_asing']) . '</td></tr>';
        }
        if ($fotoPath) {
            $html .= '<tr><th>Foto</th><td><img src="' . $fotoPath . '" width="100"></td></tr>';
        }
$html .= '</table>';

$html .= '
    <div style="page-break-before: always;"></div>

    <h2 style="text-align:center;">Data Orang Tua / Wali </h2>
    <table width="100%" border="1" cellspacing="0" cellpadding="8">
        <tr><th colspan="2" style="background-color:#f0f0f0;">Data Ayah Kandung</th></tr>
        <tr><th>1. Nama Ayah</th><td>' . htmlspecialchars($data['ayah_nama'] ?? '') . '</td></tr>
        <tr><th>2. NIK</th><td>' . htmlspecialchars($data['ayah_nik'] ?? '') . '</td></tr>
        <tr><th>3. Tempat Tanggal Lahir</th><td>' . htmlspecialchars($data['ayah_ttl'] ?? '') . '</td></tr>
        <tr><th>4. Pendidikan</th><td>' . htmlspecialchars($data['ayah_pendidikan'] ?? '') . '</td></tr>
        <tr><th>5. Pekerjaan</th><td>' . htmlspecialchars($data['ayah_pekerjaan'] ?? '') . '</td></tr>
        <tr><th>6. No. HP</th><td>' . htmlspecialchars($data['ayah_hp'] ?? '') . '</td></tr>

        <tr><th colspan="2" style="background-color:#f0f0f0;">Data Ibu Kandung</th></tr>
        <tr><th>1. Nama Ibu</th><td>' . htmlspecialchars($data['ibu_nama'] ?? '') . '</td></tr>
        <tr><th>2. NIK</th><td>' . htmlspecialchars($data['ibu_nik'] ?? '') . '</td></tr>
        <tr><th>3. Tempat Tanggal Lahir</th><td>' . htmlspecialchars($data['ibu_ttl'] ?? '') . '</td></tr>
        <tr><th>4. Pendidikan</th><td>' . htmlspecialchars($data['ibu_pendidikan'] ?? '') . '</td></tr>
        <tr><th>5. Pekerjaan</th><td>' . htmlspecialchars($data['ibu_pekerjaan'] ?? '') . '</td></tr>
        <tr><th>6. No. HP</th><td>' . htmlspecialchars($data['ibu_hp'] ?? '') . '</td></tr>

        <tr><th colspan="2" style="background-color:#f0f0f0;">Data Wali (Opsional)</th></tr>
        <tr><th>1. Nama Wali</th><td>' . htmlspecialchars($data['wali_nama'] ?? '') . '</td></tr>
        <tr><th>2. NIK</th><td>' . htmlspecialchars($data['wali_nik'] ?? '') . '</td></tr>
        <tr><th>3. Tahun Lahir</th><td>' . htmlspecialchars($data['wali_tahun_lahir'] ?? '') . '</td></tr>
        <tr><th>4. Pendidikan</th><td>' . htmlspecialchars($data['wali_pendidikan'] ?? '') . '</td></tr>
        <tr><th>5. Pekerjaan</th><td>' . htmlspecialchars($data['wali_pekerjaan'] ?? '') . '</td></tr>

        <tr><th colspan="2" style="background-color:#f0f0f0;">Data Rinci Peserta Didik</th></tr>
        <tr><th>1. Tinggi Badan (cm)</th><td>' . htmlspecialchars($data['tinggi_badan'] ?? '') . '</td></tr>
        <tr><th>2. Berat Badan (kg)</th><td>' . htmlspecialchars($data['berat_badan'] ?? '') . '</td></tr>
        <tr><th>3. Golongan Darah</th><td>' . htmlspecialchars($data['golongan_darah'] ?? '') . '</td></tr>
        <tr><th>4. Jarak Tempat Tinggal ke Sekolah</th><td>' . htmlspecialchars($data['jarak_tempuh'] ?? '') . '</td></tr>
        <tr><th>5. Jumlah Saudara Kandung</th><td>' . htmlspecialchars($data['jumlah_saudara'] ?? '') . '</td></tr>';
$html .= '</table>';

$html .= '
    <div style="page-break-before: always;"></div>

    <h2 style="text-align:center;">Surat Perjanjian</h2>
    <table width="100%" border="1" cellspacing="0" cellpadding="8">
        <tr>
            <th width="30%">Nama</th>
            <td>' . htmlspecialchars($data['nama_lengkap'] ?? '') . '</td>
        </tr>
        <tr>
            <th>Tempat/Tgl Lahir</th>
            <td>' . htmlspecialchars($data['ttl'] ?? '') . '</td>
        </tr>
        <tr>
            <th>Agama</th>
            <td>' . htmlspecialchars($data['agama'] ?? '') . '</td>
        </tr>
        <tr>
            <th>Alamat Rumah</th>
            <td>' . nl2br(htmlspecialchars($data['alamat_lengkap'] ?? '')) . '</td>
        </tr>
    </table>

        <h3>Pernyataan</h3>
        <p>
            Sebagai seorang siswa SMA Muhammadiyah 15 Jakarta saya berjanji dengan ikhlas dan sungguh-sungguh serta penuh tanggung jawab tanpa paksaan dari siapapun terhadap ketentuan-ketentuan yang tercantum di bawah ini:
        </p>

        <p>
            Setelah membaca, memahami Tata Tertib dan Peraturan Akademis yang berlaku di SMA Muhammadiyah 15 Jakarta, maka dengan ini saya menyatakan MENYETUJUI DAN MENTAATI tata tertib dan peraturan akademis tersebut, dan apabila saya melanggar tata tertib dan peraturan akademis tersebut, maka saya siap menerima sanksi apapun yang diberikan sebagaimana diatur dalam tata tertib dan peraturan akademis tersebut. Demikian pernyataan ini saya buat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.
        </p>

    <h3 style="margin-top:20px;">Tanda Tangan</h3>
    <table width="100%" cellspacing="0" cellpadding="8">
        <tr>
            <td align="center">
                <p>Tanda Tangan Orang Tua/Wali:</p>';

if (!empty($data['ttd_ortu']) && file_exists('../uploads/' . $data['ttd_ortu'])) {
    $ttd_ortu_base64 = base64_encode(file_get_contents('../uploads/' . $data['ttd_ortu']));
    $ext_ortu = pathinfo($data['ttd_ortu'], PATHINFO_EXTENSION);
    $html .= '<img src="data:image/' . $ext_ortu . ';base64,' . $ttd_ortu_base64 . '" width="150">';
} else {
    $html .= '<br><br><br><br><p></p>';
}

$html .= '
            </td>
            <td align="center">
                <p>Tanda Tangan Siswa:</p>';

if (!empty($data['ttd_siswa']) && file_exists('../uploads/' . $data['ttd_siswa'])) {
    $ttd_siswa_base64 = base64_encode(file_get_contents('../uploads/' . $data['ttd_siswa']));
    $ext_siswa = pathinfo($data['ttd_siswa'], PATHINFO_EXTENSION);
    $html .= '<img src="data:image/' . $ext_siswa . ';base64,' . $ttd_siswa_base64 . '" width="150">';
} else {
    $html .= '<br><br><br><br><p></p>';
}


$html .= '
            </td>
        </tr>
    </table>
';


// Instantiate Dompdf
$dompdf = new Dompdf();

// Load the HTML into Dompdf
$dompdf->loadHtml($html);

// Set paper size and orientation
$dompdf->setPaper('A4', 'portrait');

// Render the PDF (generate the output)
$dompdf->render();

// Generate a filename for the download history
// Safely get nama_lengkap, replacing non-alphanumeric characters for a clean filename
$filename = "pendaftaran_" . preg_replace('/[^a-zA-Z0-9]/', '_', $data['nama_lengkap'] ?? 'unknown_applicant') . ".pdf";

// Insert download history into the database
// Using prepared statements is highly recommended for security, but sticking to original style for now.
// Ensure your 'riwayat_unduh' table has 'id_pendaftar' and 'nama_file' columns.
$insert_query = "INSERT INTO riwayat_unduh (id_pendaftar, nama_file) VALUES (?, ?)";
$stmt = mysqli_prepare($conn, $insert_query);
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "is", $id, $filename);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} else {
    error_log("Failed to prepare statement for riwayat_unduh: " . mysqli_error($conn));
}


// Stream the PDF to the browser
// The first parameter is the filename suggested to the browser.
// The second parameter controls if the PDF is downloaded (true) or displayed in the browser (false).
$dompdf->stream($filename, ["Attachment" => false]);
exit; // Terminate script execution after streaming the PDF
?>
