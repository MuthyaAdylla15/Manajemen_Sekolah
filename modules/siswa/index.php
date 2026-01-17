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

            <!-- JUDUL HALAMAN -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
                    <i class="fas fa-users me-2"></i>Data Siswa
                </h1>
                <a href="create.php" class="btn btn-primary btn-icon-split shadow-sm">
                    <span class="icon text-white-50">
                        <i class="fas fa-user-plus"></i>
                    </span>
                    <span class="text">Tambah Siswa</span>
                </a>
            </div>

            <!-- TABEL DATA SISWA -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">Daftar Siswa</h6>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover align-middle">
                            <thead class="table-light text-center">
                                <tr>
                                    <th width="60">Profil</th>
                                    <th>NIS</th>
                                    <th>Nama Lengkap</th>
                                    <th>Kelas</th>
                                    <th>Jenis Kelamin</th>
                                    <th>Status</th>
                                    <th width="130">Aksi</th>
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

                                if (mysqli_num_rows($query) > 0) :
                                    while ($row = mysqli_fetch_assoc($query)) :
                                ?>
                                        <tr>
                                            <td class="text-center">
                                                <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['nama_lengkap']) ?>&background=random"
                                                    class="rounded-circle"
                                                    width="40">
                                            </td>
                                            <td><?= htmlspecialchars($row['nis']); ?></td>
                                            <td class="fw-bold"><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                                            <td><?= $row['nama_kelas'] ?? '-'; ?></td>
                                            <td class="text-center">
                                                <?= ($row['jenis_kelamin'] == 'L') ? 'Laki-laki' : 'Perempuan'; ?>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($row['status'] == 'aktif') : ?>
                                                    <span class="badge bg-success">Aktif</span>
                                                <?php else : ?>
                                                    <span class="badge bg-secondary">Nonaktif</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center">
                                                <a href="detail.php?id=<?= $row['id']; ?>" class="btn btn-info btn-sm" title="Detail">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="hapus.php?id=<?= $row['id']; ?>"
                                                    class="btn btn-danger btn-sm"
                                                    title="Hapus"
                                                    onclick="return confirm('Yakin ingin menghapus data siswa ini?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php
                                    endwhile;
                                else :
                                    ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">
                                            Data siswa belum tersedia
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <?php require_once '../../includes/footer.php'; ?>
</div>