<?php
require_once '../../config/functions.php';
check_login();

$id = $_POST['id'];
$hari = $_POST['hari'];
$sesi = $_POST['sesi'];
$kelas_id = $_POST['kelas_id'];
$mapel_id = $_POST['mapel_id'];
$guru_id = $_POST['guru_id'];
$ruangan = $_POST['ruangan'];
$tahun_ajaran = $_POST['tahun_ajaran'];
$semester = $_POST['semester'];

$query = mysqli_query($conn, "
    UPDATE jadwal_kelas SET
        hari='$hari',
        sesi='$sesi',
        kelas_id='$kelas_id',
        mapel_id='$mapel_id',
        guru_id='$guru_id',
        ruangan='$ruangan',
        tahun_ajaran='$tahun_ajaran',
        semester='$semester'
    WHERE id='$id'
");

if ($query) {
    header("Location: index.php?update=success");
} else {
    die("Gagal Update: " . mysqli_error($conn));
}
