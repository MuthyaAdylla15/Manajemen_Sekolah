<?php
session_start();
require_once '../../config/functions.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nis = $_POST['nis'];
    $nisn = $_POST['nisn'];
    $nama = $_POST['nama_lengkap'];
    $jk = $_POST['jenis_kelamin'];
    $kelas = $_POST['kelas_id'];
    $status = $_POST['status'];

    $query = "UPDATE siswa SET nis='$nis', nisn='$nisn', nama_lengkap='$nama', jenis_kelamin='$jk', kelas_id='$kelas', status='$status' WHERE id=$id";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>