<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $tgl = $_POST['tgl_absen']; 
    
    $status_array = $_POST['status']; 
    $ket_array    = $_POST['ket'];    

    foreach ($status_array as $id_siswa => $status) {
        
        $keterangan = $ket_array[$id_siswa];

        mysqli_query($koneksi, "DELETE FROM tb_absensi WHERE id_siswa='$id_siswa' AND tanggal='$tgl'");

        $simpan = mysqli_query($koneksi, "INSERT INTO tb_absensi (id_siswa, tanggal, status, keterangan) 
                                          VALUES ('$id_siswa', '$tgl', '$status', '$keterangan')");
    }

    if ($simpan) {
        echo "<script>
                alert('Berhasil! Data Absensi Tanggal $tgl telah disimpan.');
                window.location.href = 'laporan.php'; 
              </script>";
    } else {
        echo "Gagal menyimpan: " . mysqli_error($koneksi);
    }

} else {
    header("Location: index.php");
}
?>