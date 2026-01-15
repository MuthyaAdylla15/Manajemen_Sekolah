<?php
require_once '../../config/functions.php';
check_login();
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

/* ================= QUERY DATA ================= */
$sql = "
SELECT
    jk.id,
    jk.hari,
    jk.sesi,
    jk.ruangan,
    jk.tahun_ajaran,
    jk.semester,
    k.nama_kelas,
    mp.nama_mapel,
    u.nama_lengkap AS nama_guru
FROM jadwal_kelas jk
LEFT JOIN kelas k ON jk.kelas_id = k.id
LEFT JOIN mata_pelajaran mp ON jk.mapel_id = mp.id
LEFT JOIN users u ON jk.guru_id = u.id
ORDER BY
    FIELD(jk.hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'),
    jk.sesi ASC
";
$query = mysqli_query($conn, $sql);
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="container-fluid">

        <!-- JUDUL -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Jadwal Kelas</h1>
            <a href="create.php" class="btn btn-danger shadow-sm">
                <i class="fas fa-plus fa-sm text-white-50 me-1"></i> Tambah Jadwal
            </a>
        </div>

        <!-- CARD -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-gradient-danger text-white">
                <h6 class="m-0 font-weight-bold text-white">
                    Daftar Jadwal Kelas
                </h6>
            </div>

            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="bg-light text-center">
                        <tr>
                            <th width="40">No</th>
                            <th>Hari</th>
                            <th>Sesi</th>
                            <th>Kelas</th>
                            <th>Mata Pelajaran</th>
                            <th>Guru</th>
                            <th>Ruangan</th>
                            <th>Tahun Ajaran</th>
                            <th>Semester</th>
                            <th width="120">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (mysqli_num_rows($query) > 0): ?>
                            <?php $no = 1;
                            while ($row = mysqli_fetch_assoc($query)): ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td>
                                        <span class="badge bg-danger text-white">
                                            <?= htmlspecialchars($row['hari']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">Ke-<?= $row['sesi'] ?></td>
                                    <td><?= htmlspecialchars($row['nama_kelas']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_mapel']) ?></td>
                                    <td><?= htmlspecialchars($row['nama_guru']) ?></td>
                                    <td><?= htmlspecialchars($row['ruangan']) ?></td>
                                    <td><?= htmlspecialchars($row['tahun_ajaran']) ?></td>
                                    <td class="text-center">
                                        <span class="badge bg-secondary">
                                            <?= ucfirst($row['semester']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="edit.php?id=<?= $row['id'] ?>"
                                            class="btn btn-warning btn-sm"
                                            title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete.php?id=<?= $row['id'] ?>"
                                            class="btn btn-danger btn-sm"
                                            title="Hapus"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted">
                                    Jadwal belum tersedia
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                </table>
            </div>
        </div>

    </div>

    <?php require_once '../../includes/footer.php'; ?>
</div>