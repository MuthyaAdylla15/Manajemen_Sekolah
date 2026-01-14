<?php
require_once '../../config/functions.php';
check_login();

/* ================= VALIDASI PARAMETER ================= */
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = (int) $_GET['id'];

/* ================= CEK DATA ================= */
$cek = mysqli_query($conn, "SELECT id FROM jadwal_kelas WHERE id = $id");
if (mysqli_num_rows($cek) === 0) {
    header("Location: index.php");
    exit;
}

/* ================= HARD DELETE ================= */
$hapus = mysqli_query($conn, "DELETE FROM jadwal_kelas WHERE id = $id");

if ($hapus) {
    header("Location: index.php?msg=deleted");
    exit;
} else {
    die("Gagal menghapus data: " . mysqli_error($conn));
}
