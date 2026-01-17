<?php
require_once '../../config/functions.php';
check_login();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // =====================
    // ESCAPE INPUT
    // =====================
    $nis        = mysqli_real_escape_string($conn, $_POST['nis']);
    $nisn       = mysqli_real_escape_string($conn, $_POST['nisn']);
    $nama       = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $jk         = $_POST['jenis_kelamin'];
    $tmp_lahir  = mysqli_real_escape_string($conn, $_POST['tempat_lahir']);
    $tgl_lahir  = $_POST['tanggal_lahir'];
    $agama      = $_POST['agama'];
    $alamat     = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telp       = mysqli_real_escape_string($conn, $_POST['no_telepon']);
    $email      = mysqli_real_escape_string($conn, $_POST['email']);
    $kelas      = $_POST['kelas_id'];
    $thn_masuk  = $_POST['tahun_masuk'];

    // Data Orang Tua
    $ayah       = mysqli_real_escape_string($conn, $_POST['nama_ayah']);
    $ibu        = mysqli_real_escape_string($conn, $_POST['nama_ibu']);
    $pek_ayah   = mysqli_real_escape_string($conn, $_POST['pekerjaan_ayah']);
    $pek_ibu    = mysqli_real_escape_string($conn, $_POST['pekerjaan_ibu']);
    $telp_ortu  = mysqli_real_escape_string($conn, $_POST['no_telepon_ortu']);

    // =====================
    // CEK DUPLIKAT NIS / NISN
    // =====================
    $cek = mysqli_query($conn, "
        SELECT id FROM siswa 
        WHERE nis = '$nis' OR nisn = '$nisn'
    ");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
            alert('❌ NIS atau NISN sudah terdaftar!');
            window.location='create.php';
        </script>";
        exit;
    }

    // =====================
    // INSERT DATA
    // =====================
    $query = mysqli_query($conn, "
        INSERT INTO siswa 
        (nis, nisn, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, agama, alamat, no_telepon, email,
        kelas_id, tahun_masuk, nama_ayah, nama_ibu, pekerjaan_ayah, pekerjaan_ibu, no_telepon_ortu, status)
        VALUES
        ('$nis', '$nisn', '$nama', '$jk', '$tmp_lahir', '$tgl_lahir', '$agama', '$alamat', '$telp', '$email',
        '$kelas', '$thn_masuk', '$ayah', '$ibu', '$pek_ayah', '$pek_ibu', '$telp_ortu', 'aktif')
    ");

    if ($query) {
        echo "<script>
            alert('✅ Data siswa berhasil ditambahkan');
            window.location='index.php';
        </script>";
    } else {
        echo "<script>
            alert('❌ Gagal menyimpan data');
            window.history.back();
        </script>";
    }
}
