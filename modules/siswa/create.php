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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="h3 mb-0 text-gray-800">Tambah Data Siswa</h3>
                <a href="index.php" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Formulir Siswa Lengkap</h6>
                </div>
                <div class="card-body">
                    <form action="store.php" method="POST" enctype="multipart/form-data">
                        <h5 class="mb-3 text-secondary border-bottom pb-2">Data Pribadi</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-3">
                                <label class="form-label">NIS</label>
                                <input type="text" name="nis" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">NISN</label>
                                <input type="text" name="nisn" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Agama</label>
                                <select name="agama" class="form-select">
                                    <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                </select>
                            </div>
                        </div>

                        <h5 class="mb-3 text-secondary border-bottom pb-2">Data Akademik & Kontak</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label">Kelas</label>
                                <select name="kelas_id" class="form-select" required>
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php
                                    $k_query = mysqli_query($conn, "SELECT * FROM kelas WHERE status='aktif'");
                                    while($k = mysqli_fetch_assoc($k_query)){
                                        echo "<option value='{$k['id']}'>{$k['nama_kelas']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tahun Masuk</label>
                                <input type="number" name="tahun_masuk" class="form-control" value="<?= date('Y') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Email Siswa</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" name="no_telepon" class="form-control">
                            </div>
                            <div class="col-md-8">
                                <label class="form-label">Alamat Lengkap</label>
                                <input type="text" name="alamat" class="form-control">
                            </div>
                        </div>

                        <h5 class="mb-3 text-secondary border-bottom pb-2">Data Orang Tua</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label">Nama Ayah</label>
                                <input type="text" name="nama_ayah" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pekerjaan Ayah</label>
                                <input type="text" name="pekerjaan_ayah" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Ibu</label>
                                <input type="text" name="nama_ibu" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pekerjaan Ibu</label>
                                <input type="text" name="pekerjaan_ibu" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon Ortu</label>
                                <input type="text" name="no_telepon_ortu" class="form-control">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary px-5"><i class="fas fa-save me-2"></i>Simpan Data Siswa</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php require_once '../../includes/footer.php'; ?>