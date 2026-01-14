<?php
require_once '../../config/functions.php';
check_login();

// Ambil ID dari URL
$id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';

if (!empty($id)) {
    // Query Hapus
    $query = "DELETE FROM jam_pelajaran WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Data Jam Pelajaran Berhasil Dihapus!');
                window.location.href = 'index.php';
              </script>";
    } else {
        echo "<script>
                alert('Gagal Menghapus Data: " . addslashes(mysqli_error($conn)) . "');
                window.location.href = 'index.php';
              </script>";
    }
} else {
    header("Location: index.php");
}
