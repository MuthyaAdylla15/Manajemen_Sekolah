<?php
session_start();
require_once __DIR__ . '/database.php';

function base_url($path = '') {
    $base = "http://localhost/manajemen_sekolah";
    return $path ? $base . '/' . $path : $base;
}

function check_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: " . base_url('login.php'));
        exit;
    }
}
?>