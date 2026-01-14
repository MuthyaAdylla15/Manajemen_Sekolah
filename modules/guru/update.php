<?php
require_once '../../config/functions.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nip = mysqli_real_escape_string($conn, $_POST['nip']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $status = $_POST['status'];

    $query = "UPDATE users SET nip='$nip', nama_lengkap='$nama', status='$status' WHERE id=$id";
    mysqli_query($conn, $query);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE users SET password='$password' WHERE id=$id");
    }

    header("Location: index.php");
}
?>