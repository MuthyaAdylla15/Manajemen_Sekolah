<?php
require_once '../../config/functions.php';
check_login();
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

/* Validasi ID */
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

/* Ambil data kelas */
$result = mysqli_query($conn, "SELECT * FROM kelas WHERE id = $id");
$kelas = mysqli_fetch_assoc($result);

if (!$kelas) {
    header("Location: index.php");
    exit;
}

/* Proses Update */
if (isset($_POST['update'])) {
    $kode_kelas = $_POST['kode_kelas'];
    $nama_kelas = $_POST['nama_kelas'];
    $tingkat    = $_POST['tingkat'];
    $jurusan    = $_POST['jurusan'];
    $status     = $_POST['status'];

    $update = "UPDATE kelas SET
                kode_kelas = '$kode_kelas',
                nama_kelas = '$nama_kelas',
                tingkat    = '$tingkat',
                jurusan    = '$jurusan',
                status     = '$status'
               WHERE id = $id";

    if (mysqli_query($conn, $update)) {
        echo "<script>
                alert('Data kelas berhasil diperbarui');
                window.location='index.php';
              </script>";
    } else {
        echo "<script>alert('Gagal memperbarui data kelas');</script>";
    }
}
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="container-fluid px-4">

        <!-- JUDUL -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Kelas</h1>
            <a href="index.php" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm me-1"></i> Kembali
            </a>
        </div>

        <!-- CARD -->
        <div class="card shadow mb-4 border-left-success">
            <div class="card-header py-3 bg-gradient-success text-white">
                <h6 class="m-0 font-weight-bold">
                    Edit Data Kelas: <?= htmlspecialchars($kelas['nama_kelas']); ?>
                </h6>
            </div>

            <div class="card-body">
                <form method="POST">

                    <div class="row">
                        <!-- KODE KELAS -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">Kode Kelas</label>
                            <input type="text" name="kode_kelas" class="form-control"
                                value="<?= htmlspecialchars($kelas['kode_kelas']); ?>" required>
                        </div>

                        <!-- NAMA KELAS -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">Nama Kelas</label>
                            <input type="text" name="nama_kelas" class="form-control"
                                value="<?= htmlspecialchars($kelas['nama_kelas']); ?>" required>
                        </div>

                        <!-- TINGKAT -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">Tingkat</label>
                            <select name="tingkat" class="form-select" required>
                                <option value="">-- Pilih Tingkat --</option>
                                <option value="X" <?= $kelas['tingkat'] == 'X' ? 'selected' : ''; ?>>X</option>
                                <option value="XI" <?= $kelas['tingkat'] == 'XI' ? 'selected' : ''; ?>>XI</option>
                                <option value="XII" <?= $kelas['tingkat'] == 'XII' ? 'selected' : ''; ?>>XII</option>
                            </select>
                        </div>

                        <!-- JURUSAN -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">Jurusan</label>
                            <input type="text" name="jurusan" class="form-control"
                                value="<?= htmlspecialchars($kelas['jurusan']); ?>">
                        </div>

                        <!-- STATUS -->
                        <div class="col-md-6 mb-4">
                            <label class="form-label small font-weight-bold">Status</label>
                            <select name="status" class="form-select" required>
                                <option value="aktif" <?= $kelas['status'] == 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                                <option value="nonaktif" <?= $kelas['status'] == 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" name="update" class="btn btn-success px-4">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>

    <?php require_once '../../includes/footer.php'; ?>
</div>