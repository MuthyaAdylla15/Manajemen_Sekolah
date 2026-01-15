<?php
require_once '../../config/functions.php';
check_login();
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

/*
|====================================================
| FILTER NAMA / NIS
|====================================================
*/
$where = "";
$keyword = "";

if (isset($_GET['q']) && $_GET['q'] != '') {
    $keyword = mysqli_real_escape_string($conn, $_GET['q']);
    $where = "WHERE s.nama_lengkap LIKE '%$keyword%' 
              OR s.nis LIKE '%$keyword%'";
}

/*
|====================================================
| TOTAL POIN (SESUIKAN DENGAN FILTER)
|====================================================
*/
$total_prestasi = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(ps.poin) AS total
    FROM poin_siswa ps
    JOIN siswa s ON ps.siswa_id = s.id
    $where AND ps.jenis = 'prestasi'
"))['total'] ?? 0;

$total_pelanggaran = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT SUM(ps.poin) AS total
    FROM poin_siswa ps
    JOIN siswa s ON ps.siswa_id = s.id
    $where AND ps.jenis = 'pelanggaran'
"))['total'] ?? 0;

$saldo = $total_prestasi - $total_pelanggaran;

/*
|====================================================
| DATA RIWAYAT POIN
|====================================================
*/
$data = mysqli_query($conn, "
    SELECT ps.*, s.nama_lengkap, s.nis
    FROM poin_siswa ps
    JOIN siswa s ON ps.siswa_id = s.id
    $where
    ORDER BY ps.tanggal DESC
");
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="container-fluid">

        <!-- ================= JUDUL ================= -->
        <h1 class="h3 mb-2">Poin Prestasi & Pelanggaran</h1>
        <p class="text-muted mb-4">
            Input & rekap riwayat poin siswa berdasarkan prestasi dan pelanggaran.
        </p>

        <!-- ================= RINGKASAN ================= -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">Total Prestasi</small>
                        <h3><?= $total_prestasi ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">Total Pelanggaran</small>
                        <h3><?= $total_pelanggaran ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">Saldo</small>
                        <h3><?= $saldo ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= TOMBOL INPUT ================= -->
        <a href="create.php" class="btn btn-primary mb-3">
            <i class="fas fa-plus"></i> Input Poin
        </a>

        <!-- ================= FILTER ================= -->
        <div class="card mb-4">
            <div class="card-body">
                <h6>Filter (Nama / NIS)</h6>
                <form method="GET" class="row">
                    <div class="col-md-4">
                        <input type="text" name="q" class="form-control"
                            placeholder="Cari Nama atau NIS"
                            value="<?= htmlspecialchars($keyword); ?>">
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-dark">
                            Terapkan Filter
                        </button>
                        <a href="index.php" class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- ================= TABEL RIWAYAT ================= -->
        <div class="card">
            <div class="card-body">
                <h6>Riwayat Poin</h6>

                <table class="table table-bordered table-hover">
                    <thead class="text-center">
                        <tr>
                            <th width="50">No</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th width="120">Jenis</th>
                            <th width="80">Poin</th>
                            <th width="120">Tanggal</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (mysqli_num_rows($data) > 0):
                            while ($row = mysqli_fetch_assoc($data)):
                        ?>
                                <tr>
                                    <td class="text-center"><?= $no++; ?></td>
                                    <td><?= $row['nis']; ?></td>
                                    <td><?= $row['nama_lengkap']; ?></td>
                                    <td class="text-center">
                                        <span class="badge badge-<?= $row['jenis'] == 'prestasi' ? 'success' : 'danger'; ?>">
                                            <?= ucfirst($row['jenis']); ?>
                                        </span>
                                    </td>
                                    <td class="text-center"><?= $row['poin']; ?></td>
                                    <td class="text-center">
                                        <?= date('d-m-Y', strtotime($row['tanggal'])); ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete.php?id=<?= $row['id']; ?>"
                                            onclick="return confirm('Yakin ingin menghapus data ini?')"
                                            class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php
                            endwhile;
                        else:
                            ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Data tidak ditemukan
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <?php require_once '../../includes/footer.php'; ?>
</div>