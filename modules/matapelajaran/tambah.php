<?php
require_once '../../config/functions.php';
check_login();

if (isset($_POST['simpan'])) {

    // Ambil data POST dengan aman
    $kode_mapel = mysqli_real_escape_string($conn, $_POST['kode_mapel'] ?? '');
    $nama_mapel = mysqli_real_escape_string($conn, $_POST['nama_mapel'] ?? '');
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori'] ?? '');

    // Validasi
    if ($kode_mapel == '' || $nama_mapel == '' || $kategori == '') {
        echo "<script>alert('Semua field wajib diisi!');</script>";
    } else {

        // Cek duplikat kode
        $cek = mysqli_query($conn, "SELECT id FROM mata_pelajaran WHERE kode_mapel='$kode_mapel'");
        if (mysqli_num_rows($cek) > 0) {
            echo "<script>alert('Kode mapel sudah digunakan!');</script>";
        } else {

            // INSERT DATA
            $query = "INSERT INTO mata_pelajaran (kode_mapel, nama_mapel, kategori)
                      VALUES ('$kode_mapel', '$nama_mapel', '$kategori')";

            if (mysqli_query($conn, $query)) {
                echo "<script>
                        alert('Data berhasil ditambahkan!');
                        window.location.href='index.php';
                      </script>";
                exit;
            } else {
                echo "<script>alert('Gagal menyimpan data!');</script>";
            }
        }
    }
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';
?>

<div id="content">
    <?php require_once '../../includes/navbar.php'; ?>

    <div class="container-fluid">
        <h1 class="h3 mb-4 text-gray-800">Tambah Mata Pelajaran</h1>

        <div class="card shadow">
            <div class="card-body">
                <form method="POST">

                    <div class="mb-3">
                        <label class="form-label">Kode Mata Pelajaran</label>
                        <input type="text" name="kode_mapel" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Mata Pelajaran</label>
                        <input type="text" name="nama_mapel" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-control" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="umum">Umum</option>
                            <option value="jurusan">Jurusan</option>
                            <option value="peminatan">Peminatan</option>
                            <option value="ekstrakurikuler">Ekstrakurikuler</option>
                        </select>
                    </div>

                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                    <a href="index.php" class="btn btn-secondary">Kembali</a>

                </form>
            </div>
        </div>
    </div>

    <?php require_once '../../includes/footer.php'; ?>
</div>