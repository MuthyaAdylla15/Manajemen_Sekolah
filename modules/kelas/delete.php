<?php
require_once '../../config/functions.php';
check_login();

// cek id
if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// pastikan data ada
$cek = mysqli_query($conn, "SELECT id FROM kelas WHERE id = '$id'");
if (mysqli_num_rows($cek) == 0) {
    echo "<script>
            alert('Data kelas tidak ditemukan');
            window.location='index.php';
          </script>";
    exit;
}

// hapus data
$delete = "DELETE FROM kelas WHERE id = '$id'";

if (mysqli_query($conn, $delete)) {
    echo "<script>
            alert('Data kelas berhasil dihapus');
            window.location='index.php';
          </script>";
} else {
    echo "<script>
            alert('Gagal menghapus data');
            window.location='index.php';
          </script>";
}
