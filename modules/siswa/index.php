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
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Manajemen Siswa</h1>
                <a href="create.php" class="btn btn-primary btn-icon-split shadow-sm">
                    <span class="icon text-white-50"><i class="fas fa-plus"></i></span>
                    <span class="text">Tambah Siswa</span>
                </a>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-gradient-primary text-white d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-white">Data Seluruh Siswa</h6>
                    <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
                        <div class="input-group">
                            <input type="text" class="form-control bg-light border-0 small" placeholder="Cari siswa..." aria-label="Search">
                            <button class="btn btn-light" type="button"><i class="fas fa-search fa-sm text-primary"></i></button>
                        </div>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                            <thead class="thead-light">
                                <tr>
                                    <th>NIS / NISN</th>
                                    <th>Nama Lengkap</th>
                                    <th>Kelas</th>
                                    <th>L/P</th>
                                    <th>No. Telepon</th>
                                    <th>Status</th>
                                    <th width="12%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT s.*, k.nama_kelas FROM siswa s LEFT JOIN kelas k ON s.kelas_id = k.id ORDER BY s.kelas_id ASC, s.nama_lengkap ASC";
                                $result = mysqli_query($conn, $query);
                                while ($row = mysqli_fetch_assoc($result)) :
                                ?>
                                    <tr>
                                        <td>
                                            <div class="font-weight-bold text-primary"><?= $row['nis'] ?></div>
                                            <div class="small text-muted"><?= $row['nisn'] ?></div>
                                        </td>
                                        <td><?= $row['nama_lengkap'] ?></td>
                                        <td><span class="badge bg-info text-white"><?= $row['nama_kelas'] ?? 'Belum ada' ?></span></td>
                                        <td><?= $row['jenis_kelamin'] ?></td>
                                        <td><?= $row['no_telepon'] ?? '-' ?></td>
                                        <td>
                                            <span class="badge rounded-pill bg-<?= $row['status'] == 'aktif' ? 'success' : 'secondary' ?>">
                                                <?= ucfirst($row['status']) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm btn-circle" title="Edit"><i class="fas fa-pen"></i></a>
                                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm btn-circle" onclick="return confirm('Hapus data?')" title="Hapus"><i class="fas fa-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php require_once '../../includes/footer.php'; ?>