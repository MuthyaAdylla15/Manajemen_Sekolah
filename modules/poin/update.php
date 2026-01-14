<?php
require_once '../../config/functions.php';
check_login();

$id         = $_POST['id'];
$keterangan = $_POST['keterangan'];
$poin       = $_POST['poin'];
$tanggal    = $_POST['tanggal'];

mysqli_query($conn, "
    UPDATE poin_siswa SET
    keterangan='$keterangan',
    poin='$poin',
    tanggal='$tanggal'
    WHERE id='$id'
");

header("Location: index.php");
exit;
