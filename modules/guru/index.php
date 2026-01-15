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
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Data Guru & Staf</h1>
                <a href="create.php" class="btn btn-success btn-icon-split shadow-sm">
                    <span class="icon text-white-50"><i class="fas fa-user-plus"></i></span>
                    <span class="text">Tambah Guru</span>
                </a>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-gradient-success text-white">
                    <h6 class="m-0 font-weight-bold text-white">Daftar Pengajar</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Profil</th>
                                    <th>NIP</th>
                                    <th>Nama & Jabatan</th>
                                    <th>Bidang Studi</th>
                                    <th>Kontak</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM users WHERE role = 'guru' ORDER BY nama_lengkap ASC";
                                $result = mysqli_query($conn, $query);
                                while ($row = mysqli_fetch_assoc($result)) :
                                ?>
                                    <tr>
                                        <td>
                                            <img class="img-profile rounded-circle" src="https://ui-avatars.com/api/?name=<?= urlencode($row['nama_lengkap']) ?>&background=random" width="40">
                                        </td>
                                        <td><?= $row['nip'] ?? '-' ?></td>
                                        <td>
                                            <div class="font-weight-bold"><?= $row['nama_lengkap'] ?></div>
                                            <div class="small text-muted"><?= $row['jabatan'] ?? 'Guru' ?></div>
                                        </td>
                                        <td><?= $row['bidang_studi'] ?? '-' ?></td>
                                        <td><?= $row['no_telepon'] ?? '-' ?></td>
                                        <td>
                                            <?php if ($row['status'] == 'aktif'): ?>
                                                <span class="badge bg-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-outline-warning btn-sm"><i class="fas fa-edit"></i></a>
                                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Hapus?')"><i class="fas fa-trash"></i></a>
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