<?php
require_once '../../config/functions.php';
check_login();

/* Ambil ID */
$id = $_GET['id'] ?? '';
if ($id == '') {
    header('Location: index.php');
    exit;
}

/* Ambil data lama */
$query = mysqli_query($conn, "SELECT * FROM mata_pelajaran WHERE id='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header('Location: index.php');
    exit;
}

/* Proses UPDATE */
if (isset($_POST['update'])) {

    $kode_mapel = mysqli_real_escape_string($conn, $_POST['kode_mapel'] ?? '');
    $nama_mapel = mysqli_real_escape_string($conn, $_POST['nama_mapel'] ?? '');
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori'] ?? '');

    if ($kode_mapel == '' || $nama_mapel == '' || $kategori == '') {
        echo "<script>alert('Semua field wajib diisi!');</script>";
    } else {

        $cek = mysqli_query(
            $conn,
            "SELECT id FROM mata_pelajaran 
             WHERE kode_mapel='$kode_mapel' AND id != '$id'"
        );

        if (mysqli_num_rows($cek) > 0) {
            echo "<script>alert('Kode mapel sudah digunakan!');</script>";
        } else {

            $update = "UPDATE mata_pelajaran SET
                        kode_mapel = '$kode_mapel',
                        nama_mapel = '$nama_mapel',
                        kategori   = '$kategori'
                       WHERE id = '$id'";

            if (mysqli_query($conn, $update)) {
                echo "<script>
                        alert('Data berhasil diperbarui!');
                        window.location.href='index.php';
                      </script>";
                exit;
            } else {
                echo "<script>alert('Gagal memperbarui data!');</script>";
            }
        }
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="container-fluid px-4">

        <!-- JUDUL -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Mata Pelajaran</h1>
            <a href="index.php" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm me-1"></i> Kembali
            </a>
        </div>

        <!-- CARD -->
        <div class="card shadow mb-4 border-left-primary">
            <div class="card-header py-3 bg-gradient-primary text-white">
                <h6 class="m-0 font-weight-bold">
                    Edit Mapel: <?= htmlspecialchars($data['nama_mapel']); ?>
                </h6>
            </div>

            <div class="card-body">
                <form method="POST">

                    <div class="row">
                        <!-- KODE MAPEL -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">
                                Kode Mata Pelajaran
                            </label>
                            <input type="text"
                                name="kode_mapel"
                                class="form-control"
                                value="<?= htmlspecialchars($data['kode_mapel']); ?>"
                                required>
                        </div>

                        <!-- NAMA MAPEL -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label small font-weight-bold">
                                Nama Mata Pelajaran
                            </label>
                            <input type="text"
                                name="nama_mapel"
                                class="form-control"
                                value="<?= htmlspecialchars($data['nama_mapel']); ?>"
                                required>
                        </div>

                        <!-- KATEGORI -->
                        <div class="col-md-6 mb-4">
                            <label class="form-label small font-weight-bold">
                                Kategori
                            </label>
                            <select name="kategori" class="form-select" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="umum" <?= $data['kategori'] == 'umum' ? 'selected' : ''; ?>>Umum</option>
                                <option value="jurusan" <?= $data['kategori'] == 'jurusan' ? 'selected' : ''; ?>>Jurusan</option>
                                <option value="peminatan" <?= $data['kategori'] == 'peminatan' ? 'selected' : ''; ?>>Peminatan</option>
                                <option value="ekstrakurikuler" <?= $data['kategori'] == 'ekstrakurikuler' ? 'selected' : ''; ?>>Ekstrakurikuler</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" name="update" class="btn btn-primary px-4">
                            <i class="fas fa-save me-1"></i> Update Data
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>

    <?php require_once '../../includes/footer.php'; ?>
</div>