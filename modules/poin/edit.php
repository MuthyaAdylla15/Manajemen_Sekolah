<?php
require_once '../../config/functions.php';
check_login();
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

/*
|=========================================================
| AMBIL ID POIN
|=========================================================
*/
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

/*
|=========================================================
| AMBIL DATA POIN LAMA
|=========================================================
*/
$data = mysqli_query($conn, "
    SELECT *
    FROM poin_siswa
    WHERE id = '$id'
");

if (mysqli_num_rows($data) == 0) {
    header("Location: index.php");
    exit;
}

$poin_lama = mysqli_fetch_assoc($data);

/*
|=========================================================
| AMBIL DATA SISWA
|=========================================================
*/
$siswa = mysqli_query($conn, "
    SELECT id, nama_lengkap
    FROM siswa
    WHERE status = 'aktif'
    ORDER BY nama_lengkap ASC
");

/*
|=========================================================
| PROSES UPDATE
|=========================================================
*/
if (isset($_POST['update'])) {

    $siswa_id_baru   = $_POST['siswa_id'];
    $jenis_baru      = $_POST['jenis'];
    $keterangan_baru = $_POST['keterangan'];
    $poin_baru       = $_POST['poin'];
    $tanggal_baru    = $_POST['tanggal'];

    // ===============================
    // KURANGI TOTAL POIN LAMA
    // ===============================
    if ($poin_lama['jenis'] == 'prestasi') {
        mysqli_query($conn, "
            UPDATE siswa
            SET total_poin_prestasi = total_poin_prestasi - {$poin_lama['poin']}
            WHERE id = '{$poin_lama['siswa_id']}'
        ");
    } else {
        mysqli_query($conn, "
            UPDATE siswa
            SET total_poin_pelanggaran = total_poin_pelanggaran - {$poin_lama['poin']}
            WHERE id = '{$poin_lama['siswa_id']}'
        ");
    }

    // ===============================
    // UPDATE DATA POIN
    // ===============================
    $update = mysqli_query($conn, "
        UPDATE poin_siswa SET
            siswa_id   = '$siswa_id_baru',
            jenis      = '$jenis_baru',
            keterangan = '$keterangan_baru',
            poin       = '$poin_baru',
            tanggal    = '$tanggal_baru'
        WHERE id = '$id'
    ");

    if (!$update) {
        die('Update error: ' . mysqli_error($conn));
    }

    // ===============================
    // TAMBAH TOTAL POIN BARU
    // ===============================
    if ($jenis_baru == 'prestasi') {
        mysqli_query($conn, "
            UPDATE siswa
            SET total_poin_prestasi = total_poin_prestasi + $poin_baru
            WHERE id = '$siswa_id_baru'
        ");
    } else {
        mysqli_query($conn, "
            UPDATE siswa
            SET total_poin_pelanggaran = total_poin_pelanggaran + $poin_baru
            WHERE id = '$siswa_id_baru'
        ");
    }

    header("Location: index.php");
    exit;
}
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="container-fluid">
        <h1 class="h3 mb-3">Edit Poin</h1>

        <div class="card">
            <div class="card-body">

                <form method="POST">
                    <div class="form-group">
                        <label>Nama Siswa</label>
                        <select name="siswa_id" class="form-control" required>
                            <?php while ($row = mysqli_fetch_assoc($siswa)) : ?>
                                <option value="<?= $row['id']; ?>"
                                    <?= ($row['id'] == $poin_lama['siswa_id']) ? 'selected' : ''; ?>>
                                    <?= $row['nama_lengkap']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jenis Poin</label>
                        <select name="jenis" class="form-control" required>
                            <option value="prestasi" <?= ($poin_lama['jenis'] == 'prestasi') ? 'selected' : ''; ?>>
                                Prestasi
                            </option>
                            <option value="pelanggaran" <?= ($poin_lama['jenis'] == 'pelanggaran') ? 'selected' : ''; ?>>
                                Pelanggaran
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" required><?= $poin_lama['keterangan']; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Poin</label>
                        <input type="number" name="poin" class="form-control"
                            value="<?= $poin_lama['poin']; ?>" required min="1">
                    </div>

                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="<?= $poin_lama['tanggal']; ?>" required>
                    </div>

                    <button type="submit" name="update" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update
                    </button>
                    <a href="index.php" class="btn btn-secondary">
                        Kembali
                    </a>
                </form>

            </div>
        </div>
    </div>

    <?php require_once '../../includes/footer.php'; ?>
</div>