<?php
require_once '../../config/functions.php';
check_login();
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Tambah Jadwal Kelas</h1>

        <!-- ALERT BENTROK -->
        <?php if (isset($_GET['error']) && $_GET['error'] === 'bentrok'): ?>
            <div class="alert alert-danger">
                ❌ Jadwal bentrok!
                Jadwal dengan <strong>hari, sesi, kelas, tahun ajaran, dan semester</strong> tersebut sudah ada.
            </div>
        <?php endif; ?>

        <div class="card shadow">
            <div class="card-body">
                <form action="store.php" method="POST">

                    <!-- BARIS 1 -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Hari</label>
                            <select name="hari" class="form-control" required>
                                <option value="">-- Pilih Hari --</option>
                                <?php
                                $hari = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                                foreach ($hari as $h) {
                                    echo "<option value=\"$h\">$h</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Sesi (Jam ke)</label>
                            <input type="number" name="sesi" class="form-control" required min="1">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Ruangan</label>
                            <input type="text" name="ruangan" class="form-control">
                        </div>
                    </div>

                    <!-- BARIS 2 -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label class="form-label">Kelas</label>
                            <select name="kelas_id" class="form-control" required>
                                <option value="">-- Pilih Kelas --</option>
                                <?php
                                $kelas = mysqli_query($conn, "SELECT id, nama_kelas FROM kelas WHERE status='aktif'");
                                while ($k = mysqli_fetch_assoc($kelas)) {
                                    echo "<option value=\"{$k['id']}\">{$k['nama_kelas']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Mata Pelajaran</label>
                            <select name="mapel_id" class="form-control" required>
                                <option value="">-- Pilih Mapel --</option>
                                <?php
                                $mapel = mysqli_query($conn, "SELECT id, nama_mapel FROM mata_pelajaran");
                                while ($m = mysqli_fetch_assoc($mapel)) {
                                    echo "<option value=\"{$m['id']}\">{$m['nama_mapel']}</option>";
                                }
                                ?>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Guru Pengajar</label>
                            <select name="guru_id" class="form-control" required>
                                <option value="">-- Pilih Guru --</option>
                                <?php
                                $guru = mysqli_query($conn, "
                                    SELECT id, nama_lengkap 
                                    FROM users 
                                    WHERE role='guru' AND status='aktif'
                                ");
                                while ($g = mysqli_fetch_assoc($guru)) {
                                    echo "<option value=\"{$g['id']}\">{$g['nama_lengkap']}</option>";
                                }
                                ?>
                            </select>
                        </div>
                    </div>

                    <!-- BARIS 3 -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label class="form-label">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" class="form-control"
                                value="<?= date('Y') . '/' . (date('Y') + 1) ?>" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Semester</label>
                            <select name="semester" class="form-control" required>
                                <option value="ganjil">Ganjil</option>
                                <option value="genap">Genap</option>
                            </select>
                        </div>
                    </div>

                    <!-- TOMBOL -->
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Jadwal
                    </button>

                    <a href="index.php" class="btn btn-secondary">
                        Kembali
                    </a>

                </form>
            </div>
        </div>
    </div>

    <?php require_once '../../includes/footer.php'; ?>
</div>