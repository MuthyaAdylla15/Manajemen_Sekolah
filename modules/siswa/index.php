<?php
require_once __DIR__ . '/../../config/functions.php';
check_login();

require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../includes/sidebar.php';

/* =====================
   SEARCH HANDLER (FIXED)
===================== */
$keyword = '';
$where   = '';

if (!empty($_GET['keyword'])) {
    $keyword = trim($_GET['keyword']);
    $keyword = strtolower($keyword);
    $safe    = mysqli_real_escape_string($conn, $keyword);

    $where = "
        WHERE
            LOWER(s.nama_lengkap) LIKE '%$safe%' OR
            LOWER(s.nis) LIKE '%$safe%' OR
            LOWER(s.nisn) LIKE '%$safe%' OR
            LOWER(k.nama_kelas) LIKE '%$safe%'
    ";
}
?>

<div id="content">
    <?php require_once __DIR__ . '/../../includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container-fluid">

            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 font-weight-bold">Manajemen Siswa</h1>
                <a href="create.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Siswa
                </a>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold">Data Siswa</h6>

                    <!-- 🔍 SEARCH FORM (FIXED) -->
                    <form method="GET" action="" class="form-inline">
                        <div class="input-group input-group-sm">
                            <input type="text"
                                name="keyword"
                                class="form-control"
                                placeholder="Cari Nama / NIS / Kelas"
                                value="<?= e($keyword) ?>">
                            <div class="input-group-append">
                                <button class="btn btn-light" type="submit">
                                    <i class="fas fa-search"></i>
                                </button>
                                <?php if ($keyword !== ''): ?>
                                    <a href="index.php" class="btn btn-danger">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr>
                                    <th>NIS / NISN</th>
                                    <th>Nama Lengkap</th>
                                    <th>Kelas</th>
                                    <th>L/P</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>

                                <?php
                                $sql = "
                                    SELECT s.*, k.nama_kelas
                                    FROM siswa s
                                    LEFT JOIN kelas k ON s.kelas_id = k.id
                                    $where
                                    ORDER BY s.nama_lengkap ASC
                                ";

                                $query = mysqli_query($conn, $sql);

                                if (!$query || mysqli_num_rows($query) === 0):
                                ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            Data tidak ditemukan
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php while ($row = mysqli_fetch_assoc($query)): ?>
                                        <tr>
                                            <td>
                                                <strong><?= e($row['nis']) ?></strong><br>
                                                <small><?= e($row['nisn']) ?></small>
                                            </td>
                                            <td><?= e($row['nama_lengkap']) ?></td>
                                            <td><?= e($row['nama_kelas'] ?? '-') ?></td>
                                            <td><?= e($row['jenis_kelamin']) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $row['status'] === 'aktif' ? 'success' : 'secondary' ?>">
                                                    <?= ucfirst($row['status']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="delete.php?id=<?= $row['id'] ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Yakin hapus?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php endif; ?>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <?php require_once __DIR__ . '/../../includes/footer.php'; ?>
</div>