<?php include 'koneksi.php'; ?>

<?php
$bulan_ini = date('m');
$tahun_ini = date('Y');

if (isset($_GET['filter'])) {
    $bulan_pilih = $_GET['bulan'];
    $tahun_pilih = $_GET['tahun'];
} else {
    $bulan_pilih = $bulan_ini;
    $tahun_pilih = $tahun_ini;
}

$nama_bulan = [
    '01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', 
    '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', 
    '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap & Detail Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary mb-4 no-print">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">SISTEM ABSENSI KELAS 4</a>
            <a href="index.php" class="btn btn-light btn-sm fw-bold">Kembali ke Absen</a>
        </div>
    </nav>

    <div class="container mb-5">
        <div class="card shadow">
            <div class="card-header bg-white no-print">
                <h5 class="mb-3 fw-bold text-primary">Laporan Absensi Bulanan</h5>
                
                <form method="GET" class="row g-2 align-items-center">
                    <div class="col-auto"><label class="fw-bold">Pilih Periode:</label></div>
                    <div class="col-auto">
                        <select name="bulan" class="form-select form-select-sm">
                            <?php foreach($nama_bulan as $key => $val): ?>
                                <option value="<?= $key ?>" <?= ($key==$bulan_pilih)?'selected':'' ?>><?= $val ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-auto">
                        <select name="tahun" class="form-select form-select-sm">
                            <?php 
                            for($i=2024; $i<=2029; $i++){
                                $sel = ($i == $tahun_pilih) ? 'selected' : '';
                                echo "<option value='$i' $sel>$i</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" name="filter" class="btn btn-primary btn-sm">Tampilkan</button>
                    </div>
                    <div class="col-auto ms-auto">
                        <a href="export_excel.php?bulan=<?php echo $bulan_pilih; ?>&tahun=<?php echo $tahun_pilih; ?>" target="_blank" class="btn btn-success btn-sm me-1">
                            📥 Export Excel
                        </a>
                    </div>
                </form>
            </div>

            <div class="card-body">
                
                <div class="text-center mb-4">
                    <h4 class="fw-bold text-uppercase">Laporan Kehadiran Siswa</h4>
                    <p class="mb-0">Periode: <?php echo $nama_bulan[$bulan_pilih] . " " . $tahun_pilih; ?></p>
                </div>

                <h6 class="fw-bold text-primary"><i class="bi bi-table"></i> A. Rekapitulasi Jumlah Kehadiran</h6>
                <table class="table table-bordered table-sm text-center align-middle mb-5">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Siswa</th>
                            <th class="bg-success">Hadir</th>
                            <th class="bg-warning text-dark">Sakit</th>
                            <th class="bg-info text-dark">Izin</th>
                            <th class="bg-danger">Alpha</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $sql = "SELECT tb_siswa.nama_siswa,
                                (SELECT COUNT(*) FROM tb_absensi WHERE id_siswa=tb_siswa.id_siswa AND status='H' AND MONTH(tanggal)='$bulan_pilih' AND YEAR(tanggal)='$tahun_pilih') as H,
                                (SELECT COUNT(*) FROM tb_absensi WHERE id_siswa=tb_siswa.id_siswa AND status='S' AND MONTH(tanggal)='$bulan_pilih' AND YEAR(tanggal)='$tahun_pilih') as S,
                                (SELECT COUNT(*) FROM tb_absensi WHERE id_siswa=tb_siswa.id_siswa AND status='I' AND MONTH(tanggal)='$bulan_pilih' AND YEAR(tanggal)='$tahun_pilih') as I,
                                (SELECT COUNT(*) FROM tb_absensi WHERE id_siswa=tb_siswa.id_siswa AND status='A' AND MONTH(tanggal)='$bulan_pilih' AND YEAR(tanggal)='$tahun_pilih') as A
                                FROM tb_siswa ORDER BY nama_siswa ASC";
                        $query = mysqli_query($koneksi, $sql);
                        while ($row = mysqli_fetch_assoc($query)) :
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td class="text-start fw-bold ps-3"><?php echo $row['nama_siswa']; ?></td>
                            <td><?php echo $row['H']; ?></td>
                            <td><?php echo $row['S']; ?></td>
                            <td><?php echo $row['I']; ?></td>
                            <td><?php echo $row['A']; ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>

                <hr class="my-4 border-2">

                <h6 class="fw-bold text-primary">B. Rincian Harian & Keterangan (Log Harian)</h6>
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th class="text-center" width="15%">Tanggal</th>
                            <th width="30%">Nama Siswa</th>
                            <th class="text-center" width="10%">Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        // Query ini mengambil data detail, diurutkan dari tanggal terbaru
                        $no_detail = 1;
                        $sql_detail = "SELECT tb_siswa.nama_siswa, tb_absensi.tanggal, tb_absensi.status, tb_absensi.keterangan 
                                       FROM tb_absensi 
                                       JOIN tb_siswa ON tb_absensi.id_siswa = tb_siswa.id_siswa
                                       WHERE MONTH(tanggal)='$bulan_pilih' AND YEAR(tanggal)='$tahun_pilih'
                                       ORDER BY tb_absensi.tanggal DESC, tb_siswa.nama_siswa ASC";
                        
                        $query_detail = mysqli_query($koneksi, $sql_detail);
                        
                        if(mysqli_num_rows($query_detail) > 0):
                            while ($row = mysqli_fetch_assoc($query_detail)) :
                                if($row['status']=='H') $badge = '<span class="badge bg-success">Hadir</span>';
                                elseif($row['status']=='S') $badge = '<span class="badge bg-warning text-dark">Sakit</span>';
                                elseif($row['status']=='I') $badge = '<span class="badge bg-info text-dark">Izin</span>';
                                else $badge = '<span class="badge bg-danger">Alpha</span>';
                                
                                $tgl_indo = date('d-m-Y', strtotime($row['tanggal']));
                        ?>
                        <tr>
                            <td class="text-center"><?php echo $no_detail++; ?></td>
                            <td class="text-center fw-bold"><?php echo $tgl_indo; ?></td>
                            <td><?php echo $row['nama_siswa']; ?></td>
                            <td class="text-center"><?php echo $badge; ?></td>
                            <td>
                                <?php 
                                if(!empty($row['keterangan'])) {
                                    echo "<em>".$row['keterangan']."</em>";
                                } else {
                                    echo "-";
                                }
                                ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">Belum ada data absensi pada bulan ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

            </div>
        </div>
    </div>

</body>
</html>