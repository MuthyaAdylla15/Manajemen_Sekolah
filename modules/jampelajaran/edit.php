<?php
require_once '../../config/functions.php';
check_login();

$id = $_GET['id'] ?? '';
if ($id == '') {
    header("Location: index.php");
    exit;
}

$data = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT * FROM jam_pelajaran WHERE id='$id'")
);

if (!$data) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $sesi        = $_POST['sesi'];
    $jam_mulai   = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $keterangan  = $_POST['keterangan'];

    mysqli_query($conn, "UPDATE jam_pelajaran SET
        sesi='$sesi',
        jam_mulai='$jam_mulai',
        jam_selesai='$jam_selesai',
        keterangan='$keterangan'
        WHERE id='$id'
    ");

    echo "<script>
        alert('Data berhasil diperbarui');
        window.location='index.php';
    </script>";
}
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="container-fluid px-4">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Jam Pelajaran</h1>
            <a href="index.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card shadow col-lg-6 border-left-warning">
            <div class="card-header bg-warning text-dark">
                <h6 class="m-0 font-weight-bold">Edit Jam Ke-<?= $data['sesi']; ?></h6>
            </div>

            <div class="card-body">
                <form method="POST">

                    <div class="mb-3">
                        <label>Jam Ke</label>
                        <input type="number" name="sesi" class="form-control"
                            value="<?= $data['sesi']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control"
                            value="<?= $data['jam_mulai']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control"
                            value="<?= $data['jam_selesai']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label>Keterangan</label>
                        <input type="text" name="keterangan" class="form-control"
                            value="<?= $data['keterangan']; ?>">
                    </div>

                    <button type="submit" name="update" class="btn btn-warning">
                        <i class="fas fa-save"></i> Simpan
                    </button>

                </form>
            </div>
        </div>
    </div>

    <?php require_once '../../includes/footer.php'; ?>
</div>