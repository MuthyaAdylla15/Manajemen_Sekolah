<?php
require_once '../../config/functions.php';
check_login();

$kode_kelas     = $_POST['kode_kelas'];
$nama_kelas     = $_POST['nama_kelas'];
$tingkat        = $_POST['tingkat'];
$jurusan        = $_POST['jurusan'];
$wali_kelas_id  = $_POST['wali_kelas_id'];
$kapasitas      = $_POST['kapasitas'];
$ruangan        = $_POST['ruangan'];
$tahun_ajaran   = $_POST['tahun_ajaran'];
$semester       = $_POST['semester'];
$status         = $_POST['status'];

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
} else {
    die("Gagal menyimpan data: " . mysqli_error($conn));
}
