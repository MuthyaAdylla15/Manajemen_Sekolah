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
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Data Siswa</h1>
                <a href="tambah.php" class="btn btn-primary btn-icon-split shadow-sm">
                    <span class="icon text-white-50"><i class="fas fa-user-plus"></i></span>
                    <span class="text">Tambah Siswa</span>
                </a>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-gradient-primary text-white">
                    <h6 class="m-0 font-weight-bold text-white">Daftar Siswa</h6>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th>Profil</th>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = mysqli_query($conn, "
                                    SELECT s.*, k.nama_kelas
                                    FROM siswa s
                                    LEFT JOIN kelas k ON s.kelas_id = k.id
                                    ORDER BY s.nama_lengkap ASC
                                ");

                                while ($row = mysqli_fetch_assoc($query)) :
                                ?>
                                    <tr>
                                        <td>
                                            <img class="img-profile rounded-circle"
                                                src="https://ui-avatars.com/api/?name=<?= urlencode($row['nama_lengkap']) ?>&background=random"
                                                width="40">
                                        </td>
                                        <td><?= $row['nis']; ?></td>
                                        <td class="font-weight-bold"><?= $row['nama_lengkap']; ?></td>
                                        <td><?= $row['nama_kelas'] ?? '-'; ?></td>
                                        <td><?= $row['jenis_kelamin']; ?></td>
                                        <td>
                                            <?php if ($row['status'] == 'aktif'): ?>
                                                <span class="badge bg-success">Aktif</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Nonaktif</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-outline-info btn-sm">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-outline-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="hapus.php?id=<?= $row['id']; ?>"
                                                class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Yakin hapus data ini?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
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