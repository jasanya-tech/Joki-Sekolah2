<?php include 'header.php'; ?>
<div class="content">
    <div class="container">
        <div class="box">
            <div class="box-header">
                Data Surat Perjanjian
            </div>
            <div class="box-body">

                <form action="">
                    <div class="input-group">
                        <input type="text" name="search" placeholder="Pencarian Nama atau Telepon" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        <button type="submit"><i class="fa fa-search"></i></button>
                    </div>
                </form>

                <table border="1" width="100%" class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>TTL</th>
                            <th>Agama</th>
                            <th>Alamat</th>
                            <th>Aksi</th>
                            <th>TTD Ortu</th>
                            <th>TTD Siswa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        include '../koneksi.php';
                        $no = 1;

                        $where = "";
                        if (isset($_GET['search']) && $_GET['search'] != '') {
                            $search = mysqli_real_escape_string($conn, $_GET['search']);
                            $where = "WHERE nama LIKE '%$search%' OR alamat LIKE '%$search%'";
                        }

                        $query = mysqli_query($conn, "SELECT * FROM surat_perjanjian $where ORDER BY created_at DESC");

                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_array($query)) {
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['ttl']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['agama']) . "</td>";
                                echo "<td>" . nl2br(htmlspecialchars($row['alamat'])) . "</td>";

                                // TTD ORTU
                                echo "<td>";
                                if (!empty($row['ttd_ortu']) && file_exists("../" . $row['ttd_ortu'])) {
                                    echo "<a href='../" . $row['ttd_ortu'] . "' target='_blank'><img src='../" . $row['ttd_ortu'] . "' width='100'></a>";
                                } else {
                                    echo "-";
                                }
                                echo "</td>";

                                // TTD SISWA
                                echo "<td>";
                                if (!empty($row['ttd_siswa']) && file_exists("../" . $row['ttd_siswa'])) {
                                    echo "<a href='../" . $row['ttd_siswa'] . "' target='_blank'><img src='../" . $row['ttd_siswa'] . "' width='100'></a>";
                                } else {
                                    echo "-";
                                }
                                echo "</td>";

                                // AKSI
                                echo "<td>
                                    <a href='hapus.php?idpendaftar=" . $row['id_pendaftar'] . "' class='fa fa-trash' onclick=\"return confirm('Yakin ingin menghapus data ini?')\"> Hapus</a>
                                </td>";
                                echo "</tr>";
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
