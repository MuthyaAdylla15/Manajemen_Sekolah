<?php
require_once '../../config/functions.php';
check_login();

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit;
}

// Ambil data jadwal
$query = mysqli_query($conn, "SELECT * FROM jadwal_kelas WHERE id = '$id'");
$data = mysqli_fetch_assoc($query);

// Data dropdown
$kelas = mysqli_query($conn, "SELECT * FROM kelas");
$mapel = mysqli_query($conn, "SELECT * FROM mata_pelajaran");
$guru  = mysqli_query($conn, "SELECT * FROM users WHERE role = 'guru'");
?>

<?php require_once '../../includes/header.php'; ?>
<?php require_once '../../includes/sidebar.php'; ?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="container-fluid">

        <!-- JUDUL -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Jadwal Kelas</h1>
            <a href="index.php" class="btn btn-secondary shadow-sm">
                <i class="fas fa-arrow-left fa-sm"></i> Kembali
            </a>
        </div>

        <!-- CARD -->
        <div class="card shadow mb-4 border-left-success col-lg-8">
            <div class="card-header py-3 bg-gradient-success text-white">
                <h6 class="m-0 font-weight-bold text-white">
                    Form Edit Jadwal
                </h6>
            </div>

            <div class="card-body">
                <form action="update.php" method="POST">
                    <input type="hidden" name="id" value="<?= $data['id'] ?>">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold small">Hari</label>
                            <select name="hari" class="form-control" required>
                                <?php
                                $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                foreach ($hari as $h):
                                ?>
                                    <option value="<?= $h ?>" <?= $data['hari'] == $h ? 'selected' : '' ?>>
                                        <?= $h ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold small">Sesi / Jam Ke</label>
                            <input type="number" name="sesi" class="form-control"
                                value="<?= $data['sesi'] ?>" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold small">Kelas</label>
                            <select name="kelas_id" class="form-control" required>
                                <?php while ($k = mysqli_fetch_assoc($kelas)): ?>
                                    <option value="<?= $k['id'] ?>"
                                        <?= $data['kelas_id'] == $k['id'] ? 'selected' : '' ?>>
                                        <?= $k['nama_kelas'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold small">Mata Pelajaran</label>
                            <select name="mapel_id" class="form-control" required>
                                <?php while ($m = mysqli_fetch_assoc($mapel)): ?>
                                    <option value="<?= $m['id'] ?>"
                                        <?= $data['mapel_id'] == $m['id'] ? 'selected' : '' ?>>
                                        <?= $m['nama_mapel'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold small">Guru</label>
                            <select name="guru_id" class="form-control" required>
                                <?php while ($g = mysqli_fetch_assoc($guru)): ?>
                                    <option value="<?= $g['id'] ?>"
                                        <?= $data['guru_id'] == $g['id'] ? 'selected' : '' ?>>
                                        <?= $g['nama_lengkap'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold small">Ruangan</label>
                            <input type="text" name="ruangan" class="form-control"
                                value="<?= htmlspecialchars($data['ruangan']) ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold small">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" class="form-control"
                                value="<?= htmlspecialchars($data['tahun_ajaran']) ?>">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label font-weight-bold small">Semester</label>
                            <select name="semester" class="form-control">
                                <option value="ganjil" <?= $data['semester'] == 'ganjil' ? 'selected' : '' ?>>Ganjil</option>
                                <option value="genap" <?= $data['semester'] == 'genap' ? 'selected' : '' ?>>Genap</option>
                            </select>
                        </div>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-save me-1"></i> Update Jadwal
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>

    <?php require_once '../../includes/footer.php'; ?>
</div>