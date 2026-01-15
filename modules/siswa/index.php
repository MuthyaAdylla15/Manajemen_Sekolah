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
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Siswa</h1>
                <a href="index.php" class="btn btn-secondary shadow-sm">
                    <i class="fas fa-arrow-left fa-sm me-1"></i> Kembali
                </a>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="card shadow mb-4">
                        <div class="card-header py-3 bg-gradient-warning text-white">
                            <h6 class="m-0 font-weight-bold">
                                Edit Data Siswa: <?= htmlspecialchars($siswa['nama_lengkap']); ?>
                            </h6>
                        </div>

                        <div class="card-body">
                            <form action="update.php" method="POST">
                                <input type="hidden" name="id" value="<?= $siswa['id']; ?>">

                                <!-- ================= IDENTITAS ================= -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small font-weight-bold">NIS</label>
                                        <input type="text" name="nis" class="form-control"
                                            value="<?= htmlspecialchars($siswa['nis']); ?>" required>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small font-weight-bold">NISN</label>
                                        <input type="text" name="nisn" class="form-control"
                                            value="<?= htmlspecialchars($siswa['nisn']); ?>" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label small font-weight-bold">Nama Lengkap</label>
                                    <input type="text" name="nama_lengkap" class="form-control"
                                        value="<?= htmlspecialchars($siswa['nama_lengkap']); ?>" required>
                                </div>

                                <!-- ================= KONTAK ================= -->
                                <div class="mb-3">
                                    <label class="form-label small font-weight-bold">No. Telepon</label>
                                    <input type="text" name="no_telepon" class="form-control"
                                        value="<?= htmlspecialchars($siswa['no_telepon']); ?>">
                                </div>

                                <!-- ================= AKADEMIK ================= -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small font-weight-bold">Jenis Kelamin</label>
                                        <select name="jenis_kelamin" class="form-select" required>
                                            <option value="L" <?= $siswa['jenis_kelamin'] == 'L' ? 'selected' : ''; ?>>
                                                Laki-laki
                                            </option>
                                            <option value="P" <?= $siswa['jenis_kelamin'] == 'P' ? 'selected' : ''; ?>>
                                                Perempuan
                                            </option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label small font-weight-bold">Kelas</label>
                                        <select name="kelas_id" class="form-select">
                                            <option value="">Belum Ditentukan</option>
                                            <?php while ($k = mysqli_fetch_assoc($kelas)): ?>
                                                <option value="<?= $k['id']; ?>"
                                                    <?= ($siswa['kelas_id'] == $k['id']) ? 'selected' : ''; ?>>
                                                    <?= htmlspecialchars($k['nama_kelas']); ?>
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- ================= STATUS ================= -->
                                <div class="mb-4">
                                    <label class="form-label small font-weight-bold">Status</label>
                                    <select name="status" class="form-select">
                                        <option value="aktif" <?= $siswa['status'] == 'aktif' ? 'selected' : ''; ?>>
                                            Aktif
                                        </option>
                                        <option value="alumni" <?= $siswa['status'] == 'alumni' ? 'selected' : ''; ?>>
                                            Alumni
                                        </option>
                                        <option value="keluar" <?= $siswa['status'] == 'keluar' ? 'selected' : ''; ?>>
                                            Keluar
                                        </option>
                                    </select>
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-warning px-4">
                                        <i class="fas fa-save me-1"></i> Update Data
                                    </button>
                                </div>

                            </form>
                        </div>

                    </div>

                </div>
            </div>

        </div>
    </div>

    <?php require_once '../../includes/footer.php'; ?>