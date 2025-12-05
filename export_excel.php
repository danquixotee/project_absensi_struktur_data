<?php
include 'koneksi.php';

$bulan_pilih = isset($_GET['bulan']) ? $_GET['bulan'] : date('m');
$tahun_pilih = isset($_GET['tahun']) ? $_GET['tahun'] : date('Y');

header("Content-Description: File Transfer"); 
header("Content-Disposition: attachment; filename=Rekap_Absen_$bulan_pilih-$tahun_pilih.csv"); 
header("Content-Type: application/csv; ");

$file = fopen('php://output', 'w');

$header = ['No', 'Nama Siswa', 'Hadir', 'Sakit', 'Izin', 'Alpha'];
fputcsv($file, $header);

$sql = "SELECT tb_siswa.nama_siswa,
        (SELECT COUNT(*) FROM tb_absensi WHERE id_siswa=tb_siswa.id_siswa AND status='H' AND MONTH(tanggal)='$bulan_pilih' AND YEAR(tanggal)='$tahun_pilih') as H,
        (SELECT COUNT(*) FROM tb_absensi WHERE id_siswa=tb_siswa.id_siswa AND status='S' AND MONTH(tanggal)='$bulan_pilih' AND YEAR(tanggal)='$tahun_pilih') as S,
        (SELECT COUNT(*) FROM tb_absensi WHERE id_siswa=tb_siswa.id_siswa AND status='I' AND MONTH(tanggal)='$bulan_pilih' AND YEAR(tanggal)='$tahun_pilih') as I,
        (SELECT COUNT(*) FROM tb_absensi WHERE id_siswa=tb_siswa.id_siswa AND status='A' AND MONTH(tanggal)='$bulan_pilih' AND YEAR(tanggal)='$tahun_pilih') as A
        FROM tb_siswa ORDER BY nama_siswa ASC";

$query = mysqli_query($koneksi, $sql);
$no = 1;

while ($row = mysqli_fetch_assoc($query)) {
    // Tulis baris data ke dalam CSV
    $data_baris = [
        $no++,
        $row['nama_siswa'],
        $row['H'],
        $row['S'],
        $row['I'],
        $row['A']
    ];
    fputcsv($file, $data_baris);
}

fclose($file);
exit;
?>