<?php
require_once '../../config/functions.php';
check_login();

/* =====================
   AMBIL DATA
===================== */
$kode_kelas     = mysqli_real_escape_string($conn, $_POST['kode_kelas']);
$nama_kelas     = mysqli_real_escape_string($conn, $_POST['nama_kelas']);
$tingkat        = mysqli_real_escape_string($conn, $_POST['tingkat']);
$jurusan        = mysqli_real_escape_string($conn, $_POST['jurusan']);
$wali_kelas_id  = intval($_POST['wali_kelas_id']);
$kapasitas      = intval($_POST['kapasitas']);
$ruangan        = mysqli_real_escape_string($conn, $_POST['ruangan']);
$tahun_ajaran   = mysqli_real_escape_string($conn, $_POST['tahun_ajaran']);
$semester       = mysqli_real_escape_string($conn, $_POST['semester']);
$status         = mysqli_real_escape_string($conn, $_POST['status']);

/* =====================
   CEK DUPLIKAT KODE KELAS
===================== */
$cek = mysqli_query($conn, "
    SELECT id 
    FROM kelas 
    WHERE kode_kelas = '$kode_kelas'
");

if (mysqli_num_rows($cek) > 0) {
    header("Location: create.php?error=kode");
    exit;
}

/* =====================
   INSERT DATA
===================== */
$query = mysqli_query($conn, "
INSERT INTO kelas (
    kode_kelas, nama_kelas, tingkat, jurusan,
    wali_kelas_id, kapasitas, ruangan,
    tahun_ajaran, semester, status
) VALUES (
    '$kode_kelas', '$nama_kelas', '$tingkat', '$jurusan',
    '$wali_kelas_id', '$kapasitas', '$ruangan',
    '$tahun_ajaran', '$semester', '$status'
)
");

if ($query) {
    header("Location: index.php?success=1");
    exit;
} else {
    die("Gagal menyimpan data: " . mysqli_error($conn));
}
