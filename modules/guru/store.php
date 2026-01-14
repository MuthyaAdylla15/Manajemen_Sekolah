<?php
require_once '../../config/functions.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $tmp_lahir = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tgl_lahir = $_POST['tanggal_lahir'];
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telp = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $jabatan = mysqli_real_escape_string($conn, $_POST['jabatan']);
    $bidang = mysqli_real_escape_string($conn, $_POST['bidang_studi']);
    $jk = $_POST['jenis_kelamin'];
    
    // Login Info
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $query = "INSERT INTO users 
    (username, password, nama_lengkap, jenis_kelamin, nip, tempat_lahir, tanggal_lahir, alamat, no_telepon, email, role, jabatan, bidang_studi, status) 
    VALUES 
    ('$username', '$password', '$nama', '$jk', '$nip', '$tmp_lahir', '$tgl_lahir', '$alamat', '$telp', '$email', 'guru', '$jabatan', '$bidang', 'aktif')";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>