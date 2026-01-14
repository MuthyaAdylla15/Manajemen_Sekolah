<?php
require_once '../../config/functions.php';
check_login();

$siswa_id   = $_POST['siswa_id'];
$jenis      = $_POST['jenis'];
$keterangan = $_POST['keterangan'];
$poin       = $_POST['poin'];
$tanggal    = $_POST['tanggal'];

mysqli_query($conn, "
    INSERT INTO poin_siswa
    (siswa_id, jenis, keterangan, poin, tanggal)
    VALUES
    ('$siswa_id','$jenis','$keterangan','$poin','$tanggal')
");

header("Location: index.php");
exit;
