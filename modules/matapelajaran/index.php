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
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Data Mata Pelajaran</h1>
            <a href="tambah.php" class="btn btn-primary btn-icon-split shadow-sm">
                <span class="icon text-white-50">
                    <i class="fas fa-plus"></i>
                </span>
                <span class="text">Tambah Mapel</span>
            </a>
        </div>

        <!-- CARD -->
        <div class="card shadow mb-4 border-left-primary">
            <div class="card-header py-3 bg-gradient-primary text-white">
                <h6 class="m-0 font-weight-bold text-white">Daftar Mata Pelajaran</h6>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" width="100%">
                        <thead class="thead-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Kode Mapel</th>
                                <th>Nama Mata Pelajaran</th>
                                <th>Kategori</th>
                                <th>Status</th>
                                <th width="120">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php
                            $no = 1;
                            $query = mysqli_query(
                                $conn,
                                "SELECT * FROM mata_pelajaran
                         WHERE status = 'aktif'
                         ORDER BY nama_mapel ASC"
                            );

                            if (mysqli_num_rows($query) > 0):
                                while ($data = mysqli_fetch_assoc($query)):
                            ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td class="font-weight-bold text-primary">
                                            <?= htmlspecialchars($data['kode_mapel']); ?>
                                        </td>

                                        <td><?= htmlspecialchars($data['nama_mapel']); ?></td>

                                        <td>
                                            <span class="badge bg-info text-dark">
                                                <?= ucfirst($data['kategori']); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <span class="badge bg-success">
                                                <?= ucfirst($data['status']); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <a href="edit.php?id=<?= $data['id']; ?>"
                                                class="btn btn-outline-warning btn-sm"
                                                title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <a href="delete.php?id=<?= $data['id']; ?>"
                                                class="btn btn-outline-danger btn-sm"
                                                onclick="return confirm('Yakin ingin menghapus mata pelajaran ini?')"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php
                                endwhile;
                            else:
                                ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">
                                        Data mata pelajaran belum tersedia
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>

    </div>

    <?php require_once '../../includes/footer.php'; ?>
</div>