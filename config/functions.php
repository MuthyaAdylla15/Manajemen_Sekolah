<?php

/**
 * =================================================
 * GLOBAL FUNCTIONS - SIAP PRODUKSI
 * =================================================
 */

/* =====================
   SESSION (AMAN)
===================== */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* =====================
   DATABASE CONNECTION
===================== */
require_once __DIR__ . '/database.php';

/* =====================
   BASE URL
===================== */
function base_url(string $path = ''): string
{
    $base = 'http://localhost/Manajemen_Sekolah';

    return $path !== ''
        ? $base . '/' . ltrim($path, '/')
        : $base;
}

/* =====================
   LOGIN CHECK
===================== */
function check_login(): void
{
    if (empty($_SESSION['user_id'])) {
        header('Location: ' . base_url('login.php'));
        exit;
    }
}

/* =====================
   REDIRECT HELPER
===================== */
function redirect(string $path): void
{
    header('Location: ' . base_url($path));
    exit;
}

/* =====================
   ESCAPE OUTPUT (ANTI XSS)
===================== */
function e(?string $str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
