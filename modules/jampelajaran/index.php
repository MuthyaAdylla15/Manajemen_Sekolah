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
                <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Data Jam Pelajaran</h1>
                <a href="tambah.php" class="btn btn-sm btn-success shadow-sm">
                    <i class="fas fa-plus fa-sm text-white-50 me-2"></i>Tambah Jam
                </a>
            </div>

            <div class="card shadow mb-4 border-left-success">
                <div class="card-header py-3 bg-success text-white">
                    <h6 class="m-0 font-weight-bold">Daftar Jam Pelajaran</h6>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" width="100%">
                            <thead class="table-success text-dark">
                                <tr>
                                    <th>No</th>
                                    <th>Jam Ke</th>
                                    <th>Mulai</th>
                                    <th>Selesai</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                $query = mysqli_query($conn, "SELECT * FROM jam_pelajaran ORDER BY sesi ASC");
                                while ($row = mysqli_fetch_assoc($query)) :
                                ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td>
                                            <span class="badge bg-success">
                                                Jam Ke-<?= $row['sesi']; ?>
                                            </span>
                                        </td>
                                        <td><?= date('H:i', strtotime($row['jam_mulai'])); ?></td>
                                        <td><?= date('H:i', strtotime($row['jam_selesai'])); ?></td>
                                        <td><?= htmlspecialchars($row['keterangan']); ?></td>
                                        <td>
                                            <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="hapus.php?id=<?= $row['id']; ?>"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus?')">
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
</div>