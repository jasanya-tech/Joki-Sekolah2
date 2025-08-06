<?php 

    include '../koneksi.php';

    if(isset($_GET['idpengguna'])){

        $delete = mysqli_query($conn, "DELETE FROM pengguna WHERE id = '".$_GET['idpengguna']."' ");
        echo "<script>window.location = 'pengguna.php' </script>";
    }

       if(isset($_GET['idpendaftaran'])){

        $pendaftaran = mysqli_query($conn, "SELECT gambar FROM pendaftaran WHERE id = '".$_GET['idpendaftaran']."' ");

        if(mysqli_num_rows($pendaftaran) > 0){

            $p = mysqli_fetch_object($pendaftaran);

            if(file_exists("../uploads/pendaftaran/".$p->$gambar)){

                unlink("../uploads/pendaftaran/".$p->$gambar);
                
            }
            
        }

        $delete = mysqli_query($conn, "DELETE FROM pendaftaran WHERE id = '".$_GET['idpendaftaran']."' ");
        echo "<script>window.location = 'pendaftaran.php' </script>";
    }

    if(isset($_GET['idgaleri'])){

        $galeri = mysqli_query($conn, "SELECT foto FROM galeri WHERE id = '".$_GET['idgaleri']."' ");

        if(mysqli_num_rows($galeri) > 0){

            $p = mysqli_fetch_object($galeri);

            if(file_exists("../uploads/galeri/".$p->$foto)){

                unlink("../uploads/galeri/".$p->$foto);
                
            }
            
        }

        $delete = mysqli_query($conn, "DELETE FROM galeri WHERE id = '".$_GET['idgaleri']."' ");
        echo "<script>window.location = 'galeri.php' </script>";
    }

    if(isset($_GET['idinformasi'])){

        $informasi = mysqli_query($conn, "SELECT gambar FROM informasi WHERE id = '".$_GET['idinformasi']."' ");

        if(mysqli_num_rows($informasi) > 0){

            $p = mysqli_fetch_object($informasi);

            if(file_exists("../uploads/informasi/".$p->$gambar)){

                unlink("../uploads/informasi/".$p->$gambar);
                
            }
            
        }

        $delete = mysqli_query($conn, "DELETE FROM informasi WHERE id = '".$_GET['idinformasi']."' ");
        echo "<script>window.location = 'informasi.php' </script>";
    }

        
    if (isset($_GET['idpendaftar'])) {
        $id = $_GET['idpendaftar'];

        // Ambil data file yang perlu dihapus
        $query = mysqli_query($conn, "
            SELECT 
                p.foto, 
                s.ttd_ortu, 
                s.ttd_siswa 
            FROM data_pribadi p
            LEFT JOIN surat_perjanjian s ON p.id = s.id_pendaftar
            WHERE p.id = '$id'
        ");

        if (mysqli_num_rows($query) > 0) {
            $data = mysqli_fetch_assoc($query);

            // Hapus file foto siswa
            if (!empty($data['foto']) && file_exists("../" . $data['foto'])) {
                unlink("../" . $data['foto']);
            }

            // Hapus file tanda tangan ortu
            if (!empty($data['ttd_ortu']) && file_exists("../uploads/ttd/" . $data['ttd_ortu'])) {
                unlink("../uploads/ttd/" . $data['ttd_ortu']);
            }

            // Hapus file tanda tangan siswa
            if (!empty($data['ttd_siswa']) && file_exists("../uploads/ttd/" . $data['ttd_siswa'])) {
                unlink("../uploads/ttd/" . $data['ttd_siswa']);
            }
        }

        // Hapus dari semua tabel yang berelasi
        mysqli_query($conn, "DELETE FROM data_ortu WHERE id_pendaftar = '$id'");
        mysqli_query($conn, "DELETE FROM surat_perjanjian WHERE id_pendaftar = '$id'");
        mysqli_query($conn, "DELETE FROM data_pribadi WHERE id = '$id'");

        echo "<script>window.location = 'data-daftar-sekolah.php';</script>";
    }

    if (isset($_GET['idpembayaran'])) {
    $id = $_GET['idpembayaran'];

    // Ambil data bukti pembayaran
    $data = mysqli_query($conn, "SELECT bukti_pembayaran FROM pembayaran WHERE id = '$id'");
    
    if (mysqli_num_rows($data) > 0) {
        $p = mysqli_fetch_object($data);

        // Hapus file jika ada
        if ($p->bukti_pembayaran && file_exists("../uploads/bukti_pembayaran/" . $p->bukti_pembayaran)) {
            unlink("../uploads/bukti_pembayaran/" . $p->bukti_pembayaran);
        }
    }

    // Hapus data dari database
    $delete = mysqli_query($conn, "DELETE FROM pembayaran WHERE id = '$id'");

    echo "<script>window.location = 'pembayaran.php'</script>";
}

?>