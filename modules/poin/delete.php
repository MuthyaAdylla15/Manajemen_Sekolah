<?php
require_once '../../config/functions.php';
check_login();

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM poin_siswa WHERE id=$id");

header("Location: index.php?msg=deleted");
exit;
