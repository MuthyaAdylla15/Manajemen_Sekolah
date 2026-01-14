<?php
require_once '../../config/functions.php';
check_login();

// Validasi parameter ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>
        alert('ID tidak ditemukan!');
        window.location='index.php';
    </script>";
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Eksekusi DELETE (hapus permanen)
$query = "DELETE FROM mata_pelajaran WHERE id = '$id'";
$hapus = mysqli_query($conn, $query);

if ($hapus) {
    echo "<script>
        alert('Data berhasil dihapus dari database!');
        window.location='index.php';
    </script>";
} else {
    echo "<script>
        alert('Gagal menghapus data!');
        window.location='index.php';
    </script>";
}
