<?php 
include 'koneksi.php'; 


if (isset($_GET['hapus_id'])) {
    $id = $_GET['hapus_id'];
    
    mysqli_query($koneksi, "DELETE FROM tb_absensi WHERE id_siswa='$id'");
    
    $hapus = mysqli_query($koneksi, "DELETE FROM tb_siswa WHERE id_siswa='$id'");
    
    if ($hapus) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='kelola_siswa.php';</script>";
    }
}

if (isset($_POST['simpan_siswa'])) {
    $nis  = $_POST['nis'];
    $nama = $_POST['nama'];
    $jk   = $_POST['jk'];
    
    $tambah = mysqli_query($koneksi, "INSERT INTO tb_siswa (nis, nama_siswa, jenis_kelamin) VALUES ('$nis','$nama','$jk')");
    
    if ($tambah) {
        echo "<script>alert('Siswa berhasil ditambahkan!'); window.location='kelola_siswa.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Data Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-secondary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">⬅️ Kembali ke Absen</a>
            <span class="navbar-text text-white">Manajemen Data</span>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow border-0">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-secondary">Daftar Siswa</h5>
                <button type="button" class="btn btn-success btn-sm fw-bold" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    + Tambah Siswa
                </button>
            </div>
            <div class="card-body">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>No</th>
                            <th>NIS</th>
                            <th>Nama Lengkap</th>
                            <th>L/P</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM tb_siswa ORDER BY nama_siswa ASC");
                        while ($row = mysqli_fetch_assoc($query)) :
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $row['nis']; ?></td>
                            <td class="fw-bold"><?php echo $row['nama_siswa']; ?></td>
                            <td><?php echo $row['jenis_kelamin']; ?></td>
                            <td class="text-center">
                                <a href="kelola_siswa.php?hapus_id=<?php echo $row['id_siswa']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin hapus? Data absen siswa ini juga akan hilang.')">
                                   Hapus 🗑️
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Tambah Siswa Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">NIS</label>
                            <input type="number" name="nis" class="form-control" required placeholder="Contoh: 1001">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select name="jk" class="form-select" required>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan_siswa" class="btn btn-success">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>