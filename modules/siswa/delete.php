<?php
require_once '../../config/functions.php';
check_login();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM siswa WHERE id = $id");
}

header("Location: index.php");
exit;
?>