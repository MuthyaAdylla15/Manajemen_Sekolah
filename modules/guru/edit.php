<?php
require_once '../../config/functions.php';
check_login();
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);
$data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $id AND role = 'guru'"));

if (!$data) {
    header("Location: index.php");
    exit;
}
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="container-fluid px-4">

        <!-- JUDUL -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Data Guru</h1>
            <a href="index.php" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm me-1"></i> Kembali
            </a>
        </div>

        <!-- CARD -->
        <div class="card shadow mb-4 border-left-danger">
            <div class="card-header py-3 bg-gradient-danger text-white">
                <h6 class="m-0 font-weight-bold">
                    Edit Guru: <?= htmlspecialchars($data['nama_lengkap']); ?>
                </h6>
            </div>

            <div class="card-body">
                <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?= $data['id']; ?>">

                    <div class="row">
                        <!-- NIP -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">NIP</label>
                            <input type="text" name="nip" class="form-control"
                                value="<?= htmlspecialchars($data['nip']); ?>">
                        </div>

                        <!-- NAMA -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="form-control"
                                value="<?= htmlspecialchars($data['nama_lengkap']); ?>" required>
                        </div>

                        <!-- JABATAN -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">Jabatan</label>
                            <input type="text" name="jabatan" class="form-control"
                                value="<?= htmlspecialchars($data['jabatan']); ?>" placeholder="Guru / Wali Kelas / Staf">
                        </div>

                        <!-- BIDANG STUDI -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">Bidang Studi</label>
                            <input type="text" name="bidang_studi" class="form-control"
                                value="<?= htmlspecialchars($data['bidang_studi']); ?>">
                        </div>

                        <!-- NO TELEPON -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">No. Telepon</label>
                            <input type="text" name="no_telepon" class="form-control"
                                value="<?= htmlspecialchars($data['no_telepon']); ?>">
                        </div>

                        <!-- USERNAME -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">Username</label>
                            <input type="text" name="username" class="form-control"
                                value="<?= htmlspecialchars($data['username']); ?>" readonly>
                        </div>

                        <!-- PASSWORD -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">
                                Password <span class="text-muted">(Kosongkan jika tidak diganti)</span>
                            </label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <!-- STATUS -->
                        <div class="col-md-6 mb-4">
                            <label class="form-label small font-weight-bold">Status</label>
                            <select name="status" class="form-select">
                                <option value="aktif" <?= $data['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="nonaktif" <?= $data['status'] == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-danger px-4">
                            <i class="fas fa-save me-1"></i> Update Data
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>

    <?php require_once '../../includes/footer.php'; ?>
</div>