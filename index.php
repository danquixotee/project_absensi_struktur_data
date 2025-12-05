<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Aplikasi Absensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">ABSENSI KELAS 4</a>
            <div>
                <a href="kelola_siswa.php" class="btn btn-info btn-sm fw-bold me-2 text-white">⚙️ Kelola Data Siswa</a>
                <a href="laporan.php" class="btn btn-warning btn-sm fw-bold text-dark">Lihat Rekap</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow">
            
            <form action="proses_absen.php" method="POST">
                
                <div class="card-header bg-white py-3">
                    <div class="row align-items-center">
                        <div class="col">
                            <h5 class="mb-0 fw-bold text-primary">Input Absensi Harian</h5>
                        </div>
                        <div class="col-auto">
                            <div class="input-group">
                                <span class="input-group-text fw-bold bg-primary text-white">Tanggal:</span>
                                <input type="date" name="tgl_absen" class="form-control fw-bold" value="<?php echo date('Y-m-d'); ?>" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle table-hover">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>Nama Siswa</th>
                                    <th width="40%">Status Kehadiran</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query = mysqli_query($koneksi, "SELECT * FROM tb_siswa ORDER BY nama_siswa ASC");
                                while ($row = mysqli_fetch_assoc($query)) :
                                ?>
                                <tr>
                                    <td class="text-center"><?php echo $no++; ?></td>
                                    <td class="fw-bold">
                                        <?php echo $row['nama_siswa']; ?>
                                        <div style="font-size:11px;" class="text-muted">NIS: <?php echo $row['nis']; ?></div>
                                    </td>
                                    <td>
                                        <div class="btn-group w-100" role="group">
                                            <input type="radio" class="btn-check" name="status[<?php echo $row['id_siswa']; ?>]" id="H<?php echo $row['id_siswa']; ?>" value="H" checked>
                                            <label class="btn btn-outline-success btn-sm" for="H<?php echo $row['id_siswa']; ?>">H</label>

                                            <input type="radio" class="btn-check" name="status[<?php echo $row['id_siswa']; ?>]" id="S<?php echo $row['id_siswa']; ?>" value="S">
                                            <label class="btn btn-outline-warning btn-sm" for="S<?php echo $row['id_siswa']; ?>">S</label>

                                            <input type="radio" class="btn-check" name="status[<?php echo $row['id_siswa']; ?>]" id="I<?php echo $row['id_siswa']; ?>" value="I">
                                            <label class="btn btn-outline-info btn-sm" for="I<?php echo $row['id_siswa']; ?>">I</label>

                                            <input type="radio" class="btn-check" name="status[<?php echo $row['id_siswa']; ?>]" id="A<?php echo $row['id_siswa']; ?>" value="A">
                                            <label class="btn btn-outline-danger btn-sm" for="A<?php echo $row['id_siswa']; ?>">A</label>
                                        </div>
                                    </td>
                                    <td>
                                        <input type="text" name="ket[<?php echo $row['id_siswa']; ?>]" class="form-control form-control-sm" placeholder="Ket...">
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="d-grid gap-2 mt-3">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold">💾 SIMPAN DATA ABSENSI</button>
                    </div>
                </div>
            </form>
            </div>
    </div>
    
    <div class="mb-5"></div> </body>
</html>