<?php
require_once '../../config/functions.php';
check_login();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $id AND role = 'guru'");
}
header("Location: index.php");
exit;
?>