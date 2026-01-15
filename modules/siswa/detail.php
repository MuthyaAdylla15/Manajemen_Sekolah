<?php
session_start();
require_once '../../config/functions.php';
check_login();
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

$siswa = mysqli_fetch_assoc(
    mysqli_query($conn, "
        SELECT s.*, k.nama_kelas
        FROM siswa s
        LEFT JOIN kelas k ON s.kelas_id = k.id
        WHERE s.id = $id
    ")
);

if (!$siswa) {
    header("Location: index.php");
    exit;
}

$kelas = mysqli_query($conn, "
    SELECT * FROM kelas
    WHERE status = 'aktif'
    ORDER BY nama_kelas ASC
");
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container-fluid">

            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Detail Siswa</h1>
                <a href="index.php" class="btn btn-secondary shadow-sm">
                    <i class="fas fa-arrow-left fa-sm me-1"></i> Kembali
                </a>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-gradient-secondary text-white">
                            <h6 class="m-0 font-weight-bold">
                                Detail Data Siswa: <?= htmlspecialchars($siswa['nama_lengkap']); ?>
                            </h6>
                        </div>

                        <div class="card-body">

                            <!-- IDENTITAS -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small font-weight-bold">NIS</label>
                                    <input type="text" class="form-control"
                                        value="<?= htmlspecialchars($siswa['nis']); ?>" readonly>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label small font-weight-bold">NISN</label>
                                    <input type="text" class="form-control"
                                        value="<?= htmlspecialchars($siswa['nisn']); ?>" readonly>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small font-weight-bold">Nama Lengkap</label>
                                <input type="text" class="form-control"
                                    value="<?= htmlspecialchars($siswa['nama_lengkap']); ?>" readonly>
                            </div>

                            <!-- KONTAK -->
                            <div class="mb-3">
                                <label class="form-label small font-weight-bold">No. Telepon</label>
                                <input type="text" class="form-control"
                                    value="<?= htmlspecialchars($siswa['no_telepon']); ?>" readonly>
                            </div>

                            <!-- AKADEMIK -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label small font-weight-bold">Jenis Kelamin</label>
                                    <select class="form-select" disabled>
                                        <option>
                                            <?= $siswa['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan'; ?>
                                        </option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label small font-weight-bold">Kelas</label>
                                    <select class="form-select" disabled>
                                        <option>
                                            <?= htmlspecialchars($siswa['nama_kelas'] ?? 'Belum Ditentukan'); ?>
                                        </option>
                                    </select>
                                </div>
                            </div>

                            <!-- STATUS -->
                            <div class="mb-4">
                                <label class="form-label small font-weight-bold">Status</label>
                                <select class="form-select" disabled>
                                    <option><?= ucfirst($siswa['status']); ?></option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                                <a href="edit.php?id=<?= $siswa['id']; ?>" class="btn btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <?php require_once '../../includes/footer.php'; ?>