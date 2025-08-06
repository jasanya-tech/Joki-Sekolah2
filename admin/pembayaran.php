<?php include 'header.php'; ?>
<div class="content">
    <div class="container">
        <div class="box">
            <div class="box-header">
                Data Pembayaran Sekolah
            </div>
            <div class="box-body">

                <form action="">
                    <div class="input-group">
                        <input type="text" name="search" placeholder="Pencarian Nama" value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>">
                        <button type="submit"><i class="fa fa-search"></i></button>
                    </div>
                </form>

                <table border="1" width="100%" class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Jumlah</th>
                            <th>Tanggal Bayar</th>
                            <th>Bukti</th>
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
                            $where = "WHERE nama LIKE '%$search%'";
                        }

                        $query = mysqli_query($conn, "SELECT * FROM pembayaran $where ORDER BY tanggal_bayar DESC");

                        if (mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_array($query)) {
                                echo "<tr>";
                                echo "<td>" . $no++ . "</td>";
                                echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                                echo "<td>Rp " . number_format($row['jumlah'], 0, ',', '.') . "</td>";
                                echo "<td>" . $row['tanggal_bayar'] . "</td>";

                                // FOTO BUKTI
                                echo "<td>";
                                $bukti_path = "../uploads/bukti_pembayaran/" . htmlspecialchars($row['bukti_pembayaran']);
                                if (!empty($row['bukti_pembayaran']) && file_exists($bukti_path)) {
                                    echo "<a href='$bukti_path' target='_blank'><img src='$bukti_path' width='60'></a>";
                                } else {
                                    echo "-";
                                }
                                echo "</td>";

                                // AKSI (opsional, bisa dikembangkan: hapus, cetak, konfirmasi)
                                echo "<td>
                                    <a href='hapus.php?idpembayaran=" . $row['id'] . "' class='fa fa-trash' onclick=\"return confirm('Yakin ingin menghapus pembayaran ini?')\"> Hapus</a>
                                </td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6'>Tidak ada data pembayaran ditemukan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
<?php include 'footer.php'; ?>
