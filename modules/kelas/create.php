<?php
require_once '../../config/functions.php';
check_login();
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="main-content">
        <div class="container-fluid">
            <h3 class="h3 mb-4 text-gray-800">Tambah Kelas</h3>

            <!-- =====================
                 ALERT ERROR DUPLIKAT
            ====================== -->
            <?php if (isset($_GET['error']) && $_GET['error'] == 'kode'): ?>
                <div class="alert alert-danger">
                    ❌ Kode kelas sudah digunakan. Silakan gunakan kode lain.
                </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-body">

                    <form action="store.php" method="POST">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Kode Kelas <span class="text-danger">*</span></label>
                                <input type="text" name="kode_kelas" class="form-control" required
                                    placeholder="Contoh: XII-IPA-1">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nama Kelas</label>
                                <input type="text" name="nama_kelas" class="form-control" required
                                    placeholder="Contoh: XII IPA 1">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Tingkat</label>
                                <select name="tingkat" class="form-select" required>
                                    <option value="">-- Pilih Tingkat --</option>
                                    <option value="X">X</option>
                                    <option value="XI">XI</option>
                                    <option value="XII">XII</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Jurusan</label>
                                <input type="text" name="jurusan" class="form-control"
                                    placeholder="IPA / IPS / RPL">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Wali Kelas</label>
                                <select name="wali_kelas_id" class="form-select" required>
                                    <option value="">-- Pilih Wali Kelas --</option>
                                    <?php
                                    $guru = mysqli_query($conn, "
                                        SELECT id, nama_lengkap 
                                        FROM users 
                                        WHERE role = 'guru' 
                                        AND status = 'aktif'
                                        ORDER BY nama_lengkap ASC
                                    ");
                                    while ($g = mysqli_fetch_assoc($guru)) {
                                        echo "<option value='{$g['id']}'>{$g['nama_lengkap']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Kapasitas</label>
                                <input type="number" name="kapasitas" class="form-control" value="30" min="1">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Ruangan</label>
                                <input type="text" name="ruangan" class="form-control"
                                    placeholder="Ruang 1 / Lab Komputer">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label">Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" class="form-control"
                                    value="<?= date('Y') . '/' . (date('Y') + 1); ?>" readonly>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Semester</label>
                                <select name="semester" class="form-select" required>
                                    <option value="ganjil">Ganjil</option>
                                    <option value="genap">Genap</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select" required>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>

                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Kelas
                            </button>
                            <a href="index.php" class="btn btn-secondary">
                                Kembali
                            </a>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    </div>

    <?php require_once '../../includes/footer.php'; ?>