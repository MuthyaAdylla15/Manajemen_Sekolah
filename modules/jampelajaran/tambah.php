<?php
require_once '../../config/functions.php';
check_login();

if (isset($_POST['simpan'])) {
    // Ambil data dari form (nama input di form boleh tetap jam_ke)
    $sesi        = mysqli_real_escape_string($conn, $_POST['jam_ke']);
    $jam_mulai   = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $keterangan  = mysqli_real_escape_string($conn, $_POST['keterangan']);

    // PERBAIKAN: Nama kolom disesuaikan dengan database Anda (sesi, jam_mulai, jam_selesai, keterangan)
    // Serta menambahkan nilai default untuk kolom yang 'Not Null' di database Anda (jenis, hari, status)
    $query = "INSERT INTO jam_pelajaran (sesi, jam_mulai, jam_selesai, keterangan, jenis, hari, status) 
              VALUES ('$sesi', '$jam_mulai', '$jam_selesai', '$keterangan', 'normal', 'semua', 'aktif')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data Jam Pelajaran berhasil ditambahkan!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal: " . addslashes(mysqli_error($conn)) . "');
              </script>";
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6">
                <div class="card shadow mb-4 border-left-primary">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Tambah Jam Pelajaran</h6>
                    </div>
                    <div class="card-body">
                        <form action="" method="POST">
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Jam Ke (Sesi)</label>
                                <input type="number" name="jam_ke" class="form-control" placeholder="Contoh: 1" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Waktu Mulai</label>
                                <input type="time" name="jam_mulai" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Waktu Selesai</label>
                                <input type="time" name="jam_selesai" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label font-weight-bold">Keterangan</label>
                                <input type="text" name="keterangan" class="form-control" placeholder="Contoh: KBM atau Istirahat">
                            </div>
                            <hr>
                            <button type="submit" name="simpan" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Simpan Data
                            </button>
                            <a href="index.php" class="btn btn-secondary">Batal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php require_once '../../includes/footer.php'; ?>
</div>