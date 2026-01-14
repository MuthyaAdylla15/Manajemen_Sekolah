<?php
require_once '../../config/functions.php';
check_login();
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

/*
|=========================================================
| AMBIL DATA SISWA UNTUK DROPDOWN
|=========================================================
*/
$siswa = mysqli_query($conn, "
    SELECT id, nama_lengkap 
    FROM siswa 
    WHERE status = 'aktif'
    ORDER BY nama_lengkap ASC
");

if (!$siswa) {
    die('Query siswa error: ' . mysqli_error($conn));
}

/*
|=========================================================
| SIMPAN DATA
|=========================================================
*/
if (isset($_POST['simpan'])) {

    $siswa_id   = $_POST['siswa_id'];
    $jenis      = $_POST['jenis'];
    $keterangan = $_POST['keterangan'];
    $poin       = $_POST['poin'];
    $tanggal    = $_POST['tanggal'];

    // insert ke tabel poin_siswa
    $insert = mysqli_query($conn, "
        INSERT INTO poin_siswa 
        (siswa_id, jenis, keterangan, poin, tanggal)
        VALUES
        ('$siswa_id', '$jenis', '$keterangan', '$poin', '$tanggal')
    ");

    if (!$insert) {
        die('Insert error: ' . mysqli_error($conn));
    }

    /*
    |=====================================================
    | UPDATE TOTAL POIN SISWA
    |=====================================================
    */
    if ($jenis == 'prestasi') {
        mysqli_query($conn, "
            UPDATE siswa 
            SET total_poin_prestasi = total_poin_prestasi + $poin
            WHERE id = '$siswa_id'
        ");
    } else {
        mysqli_query($conn, "
            UPDATE siswa 
            SET total_poin_pelanggaran = total_poin_pelanggaran + $poin
            WHERE id = '$siswa_id'
        ");
    }

    header("Location: index.php");
    exit;
}
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="container-fluid">
        <h1 class="h3 mb-3">Tambah Poin</h1>

        <div class="card">
            <div class="card-body">

                <form method="POST">
                    <div class="form-group">
                        <label>Nama Siswa</label>
                        <select name="siswa_id" class="form-control" required>
                            <option value="">-- Pilih Siswa --</option>
                            <?php while ($row = mysqli_fetch_assoc($siswa)) : ?>
                                <option value="<?= $row['id']; ?>">
                                    <?= $row['nama_lengkap']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Jenis Poin</label>
                        <select name="jenis" class="form-control" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="prestasi">Prestasi</option>
                            <option value="pelanggaran">Pelanggaran</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="3" required></textarea>
                    </div>

                    <div class="form-group">
                        <label>Jumlah Poin</label>
                        <input type="number" name="poin" class="form-control" required min="1">
                    </div>

                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control"
                            value="<?= date('Y-m-d'); ?>" required>
                    </div>

                    <button type="submit" name="simpan" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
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