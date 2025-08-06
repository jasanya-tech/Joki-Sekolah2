<?php include 'header.php'; ?>
<div class="content">
    <div class="container">
        <div class="box">
            <div class="box-header">
                Data Pendaftaran PPDB
            </div>
            <div class="box-body">

                <form action="">
                    <div class="input-group">
                        <input type="text" name="search" placeholder="Pencarian Nama, Email, Telepon" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        <button type="submit"><i class="fa fa-search"></i></button>
                    </div>
                </form>

                <table border="1" width="100%" class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Foto</th>
                            <th>Orang Tua</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include '../koneksi.php';
                        $no = 1;

                        $where = "";
                        if (isset($_GET['search']) && $_GET['search'] != '') {
                            $search = mysqli_real_escape_string($conn, $_GET['search']);
                            $where = "WHERE p.nama_lengkap LIKE '%$search%' OR p.email LIKE '%$search%' OR p.no_hp LIKE '%$search%'";
                        }

                        $query = mysqli_query($conn, "
                            SELECT p.*, o.ayah_nama, o.ibu_nama, o.ayah_hp, o.ibu_hp, s.ttd_ortu, s.ttd_siswa
                            FROM data_pribadi p
                            LEFT JOIN data_ortu o ON p.id = o.id_pendaftar
                            LEFT JOIN surat_perjanjian s ON p.id = s.id_pendaftar
                            $where
                            ORDER BY p.nama_lengkap ASC
                        ");

                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_array($query)) {
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>" . htmlspecialchars($row['nama_lengkap']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['no_hp']) . "</td>";

                                // FOTO
                                echo "<td>";
                                if (!empty($row['foto'])) {
                                    echo "<a href='../" . htmlspecialchars($row['foto']) . "' target='_blank'><img src='../" . htmlspecialchars($row['foto']) . "' width='60'></a>";
                                } else {
                                    echo "-";
                                }
                            echo "</td>";

                                // DATA ORANG TUA
                                echo "<td>";
                                echo "<strong>Ayah:</strong> " . htmlspecialchars($row['ayah_nama']) . "<br>";
                                echo "<strong>Ibu:</strong> " . htmlspecialchars($row['ibu_nama']) . "<br>";
                                echo "<strong>Telp Ayah:</strong> " . htmlspecialchars($row['ayah_hp']) . "<br>";
                                echo "<strong>Telp Ibu:</strong> " . htmlspecialchars($row['ibu_hp']);
                                echo "</td>";

                                // AKSI
                                echo "<td>
                                    <a href='hapus.php?idpendaftar=" . $row['id'] . "' class='fa fa-trash' onclick=\"return confirm('Yakin ingin menghapus data ini?')\"> Hapus</a> |
                                    <a href='../pdf/cetak-pdf.php?id=" . $row['id'] . "' target='_blank' class='fa fa-print'> Cetak</a>
                                </td>";
                            }
                        } else {
                            echo "<tr><td colspan='8'>Tidak ada data ditemukan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
