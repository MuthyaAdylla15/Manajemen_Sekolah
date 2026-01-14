<?php
require_once '../../config/functions.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $hari         = mysqli_real_escape_string($conn, $_POST['hari']);
    $sesi         = (int) $_POST['sesi'];
    $kelas_id     = (int) $_POST['kelas_id'];
    $mapel_id     = (int) $_POST['mapel_id'];
    $guru_id      = (int) $_POST['guru_id'];
    $ruangan      = mysqli_real_escape_string($conn, $_POST['ruangan']);
    $tahun_ajaran = mysqli_real_escape_string($conn, $_POST['tahun_ajaran']);
    $semester     = mysqli_real_escape_string($conn, $_POST['semester']);

    /* ================= CEK BENTROK (SAMA DENGAN UNIQUE INDEX) ================= */
    $cek_sql = "
        SELECT id FROM jadwal_kelas
        WHERE hari = '$hari'
        AND sesi = $sesi
        AND kelas_id = $kelas_id
        AND tahun_ajaran = '$tahun_ajaran'
        AND semester = '$semester'
        LIMIT 1
    ";

    $cek = mysqli_query($conn, $cek_sql);

    if (!$cek) {
        die("Cek Error: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($cek) > 0) {
        header("Location: create.php?error=bentrok");
        exit;
    }

    /* ================= INSERT ================= */
    $insert_sql = "
        INSERT INTO jadwal_kelas
        (hari, sesi, kelas_id, mapel_id, guru_id, ruangan, tahun_ajaran, semester, status)
        VALUES
        ('$hari', $sesi, $kelas_id, $mapel_id, $guru_id, '$ruangan', '$tahun_ajaran', '$semester', 'aktif')
    ";

    if (mysqli_query($conn, $insert_sql)) {
        header("Location: index.php?msg=success");
        exit;
    } else {
        die("Insert Error: " . mysqli_error($conn));
    }
}
