<?php
require_once '../../config/functions.php';
check_login();
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="container-fluid px-4">

        <!-- JUDUL -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Data Kelas</h1>
            <a href="create.php" class="btn btn-danger btn-icon-split shadow-sm">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Tambah Kelas</span>
            </a>
        </div>

        <!-- CARD -->
        <div class="card shadow mb-4 border-left-danger">
            <div class="card-header py-3 bg-gradient-danger text-white">
                <h6 class="m-0 font-weight-bold text-white">Daftar Kelas</h6>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" width="100%">
                        <thead class="thead-light">
                            <tr>
                                <th>Kode Kelas</th>
                                <th>Nama Kelas</th>
                                <th>Tingkat</th>
                                <th>Jurusan</th>
                                <th>Status</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>

                            <?php
                            $query = "SELECT * FROM kelas ORDER BY tingkat, nama_kelas ASC";
                            $result = mysqli_query($conn, $query);
                            while ($row = mysqli_fetch_assoc($result)) :
                            ?>

                                <tr>
                                    <td class="font-weight-bold text-danger">
                                        <?= htmlspecialchars($row['kode_kelas']); ?>
                                    </td>

                                    <td><?= htmlspecialchars($row['nama_kelas']); ?></td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= htmlspecialchars($row['tingkat']); ?>
                                        </span>
                                    </td>

                                    <td><?= $row['jurusan'] ?: '-'; ?></td>

                                    <td>
                                        <?php if ($row['status'] == 'aktif'): ?>
                                            <span class="badge bg-success">Aktif</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">Nonaktif</span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <a href="edit.php?id=<?= $row['id']; ?>"
                                            class="btn btn-outline-warning btn-sm"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <a href="delete.php?id=<?= $row['id']; ?>"
                                            class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Hapus kelas ini?')"
                                            title="Hapus">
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

    <?php require_once '../../includes/footer.php'; ?>
</div>