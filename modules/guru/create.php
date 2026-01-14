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
                <h3 class="h3 mb-0 text-gray-800">Tambah Guru Baru</h3>
                <a href="index.php" class="btn btn-secondary btn-sm">Kembali</a>
            </div>

            <div class="card shadow mb-4">
                <div class="card-body">
                    <form action="store.php" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">NIP (Nomor Induk Pegawai)</label>
                                <input type="text" name="nip" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" name="nama_lengkap" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select">
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">No. Telepon</label>
                                <input type="text" name="no_telepon" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" class="form-control">
                            </div>
                            
                            <h6 class="col-12 mt-4 mb-2 text-primary font-weight-bold">Info Jabatan & Login</h6>
                            
                            <div class="col-md-6">
                                <label class="form-label">Jabatan</label>
                                <input type="text" name="jabatan" class="form-control" placeholder="Guru Mapel / Wali Kelas">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Bidang Studi</label>
                                <input type="text" name="bidang_studi" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Password</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary px-5">Simpan Data Guru</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php require_once '../../includes/footer.php'; ?>