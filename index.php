<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/functions.php';
check_login();

/* =====================
   EXPORT HANDLER
===================== */
if (isset($_GET['export'])) {

    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=" . $_GET['export'] . ".csv");

    $out = fopen("php://output", "w");

    switch ($_GET['export']) {

        case 'siswa':
            fputcsv($out, ['NIS', 'Nama', 'Jenis Kelamin', 'Kelas', 'Prestasi', 'Pelanggaran', 'Status']);
            $q = mysqli_query($conn, "
                SELECT s.nis, s.nama_lengkap, s.jenis_kelamin,
                       k.nama_kelas,
                       s.total_poin_prestasi,
                       s.total_poin_pelanggaran,
                       s.status
                FROM siswa s
                LEFT JOIN kelas k ON s.kelas_id = k.id
            ");
            while ($r = mysqli_fetch_assoc($q)) {
                fputcsv($out, $r);
            }
            break;

        case 'guru':
            fputcsv($out, [
                'Username',
                'Nama Lengkap',
                'NIP',
                'Jenis Kelamin',
                'Jabatan',
                'Bidang Studi',
                'Status'
            ]);

            $q = mysqli_query($conn, "
                SELECT username, nama_lengkap, nip, jenis_kelamin,
                       jabatan, bidang_studi, status
                FROM users
                WHERE role = 'guru'
                ORDER BY nama_lengkap ASC
            ");

            while ($r = mysqli_fetch_assoc($q)) {
                fputcsv($out, [
                    $r['username'],
                    $r['nama_lengkap'],
                    $r['nip'],
                    $r['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan',
                    $r['jabatan'],
                    $r['bidang_studi'],
                    ucfirst($r['status'])
                ]);
            }
            break;

        case 'kelas':
            fputcsv($out, ['Nama Kelas', 'Status']);
            $q = mysqli_query($conn, "SELECT nama_kelas, status FROM kelas");
            while ($r = mysqli_fetch_assoc($q)) {
                fputcsv($out, $r);
            }
            break;

        case 'mapel':
            fputcsv($out, ['Mata Pelajaran']);
            $q = mysqli_query($conn, "SELECT nama_mapel FROM mata_pelajaran");
            while ($r = mysqli_fetch_assoc($q)) {
                fputcsv($out, $r);
            }
            break;

        case 'jam':
            fputcsv($out, ['Jam Mulai', 'Jam Selesai']);
            $q = mysqli_query($conn, "SELECT jam_mulai, jam_selesai FROM jam_pelajaran");
            while ($r = mysqli_fetch_assoc($q)) {
                fputcsv($out, $r);
            }
            break;

        case 'poin':
            fputcsv($out, ['NIS', 'Nama', 'Prestasi', 'Pelanggaran', 'Saldo']);
            $q = mysqli_query($conn, "
                SELECT nis, nama_lengkap,
                       total_poin_prestasi,
                       total_poin_pelanggaran,
                       (total_poin_prestasi - total_poin_pelanggaran) AS saldo
                FROM siswa
            ");
            while ($r = mysqli_fetch_assoc($q)) {
                fputcsv($out, $r);
            }
            break;
    }
    fclose($out);
    exit;
}

/* =====================
   HELPER
===================== */
function getValue($conn, $sql)
{
    $q = mysqli_query($conn, $sql);
    if (!$q) return 0;
    $r = mysqli_fetch_row($q);
    return (int)$r[0];
}

/* =====================
   DATA DASHBOARD
===================== */
$siswa = getValue($conn, "SELECT COUNT(*) FROM siswa WHERE status='aktif'");
$guru  = getValue($conn, "SELECT COUNT(*) FROM users WHERE role='guru' AND status='aktif'");
$kelas = getValue($conn, "SELECT COUNT(*) FROM kelas WHERE status='aktif'");
$mapel = getValue($conn, "SELECT COUNT(*) FROM mata_pelajaran");
$jam   = getValue($conn, "SELECT COUNT(*) FROM jam_pelajaran");

$prestasi = getValue($conn, "SELECT SUM(total_poin_prestasi) FROM siswa");
$pelanggaran = getValue($conn, "SELECT SUM(total_poin_pelanggaran) FROM siswa");
$saldo = $prestasi - $pelanggaran;
?>

<?php require_once __DIR__ . '/includes/header.php'; ?>
<?php require_once __DIR__ . '/includes/sidebar.php'; ?>

<div id="content">
    <?php require_once __DIR__ . '/includes/navbar.php'; ?>

    <div class="container-fluid">

        <h1 class="h3 mb-4 font-weight-bold">Dashboard & Ekspor Data</h1>

        <!-- =====================
     DASHBOARD CARD (FITUR BARU)
===================== -->
        <div class="row mb-4">

            <div class="col-md-4 mb-3">
                <div class="card shadow border-left-primary">
                    <div class="card-body">
                        <h6 class="text-primary font-weight-bold">Siswa Aktif</h6>
                        <h2><?= $siswa ?></h2>
                        <small>Total data siswa</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow border-left-success">
                    <div class="card-body">
                        <h6 class="text-success font-weight-bold">Guru Aktif</h6>
                        <h2><?= $guru ?></h2>
                        <small>Total data guru</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow border-left-secondary">
                    <div class="card-body">
                        <h6 class="text-secondary font-weight-bold">Kelas</h6>
                        <h2><?= $kelas ?></h2>
                        <small>Total kelas aktif</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow border-left-info">
                    <div class="card-body">
                        <h6 class="text-info font-weight-bold">Mata Pelajaran</h6>
                        <h2><?= $mapel ?></h2>
                        <small>Total mapel</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow border-left-warning">
                    <div class="card-body">
                        <h6 class="text-warning font-weight-bold">Jam Pelajaran</h6>
                        <h2><?= $jam ?></h2>
                        <small>Total jam pelajaran</small>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow border-left-danger">
                    <div class="card-body">
                        <h6 class="text-danger font-weight-bold">Saldo Poin</h6>
                        <h2><?= $saldo ?></h2>
                        <small>Prestasi - Pelanggaran</small>
                    </div>
                </div>
            </div>

        </div>

        <!-- =====================
     EXPORT BUTTONS
===================== -->
        <div class="mb-4">
            <a href="?export=siswa" class="btn btn-primary btn-sm">Export Siswa</a>
            <a href="?export=guru" class="btn btn-success btn-sm">Export Guru</a>
            <a href="?export=kelas" class="btn btn-secondary btn-sm">Export Kelas</a>
            <a href="?export=mapel" class="btn btn-info btn-sm">Export Mapel</a>
            <a href="?export=jam" class="btn btn-warning btn-sm">Export Jam</a>
            <a href="?export=poin" class="btn btn-danger btn-sm">Export Poin</a>
        </div>

        <!-- =====================
     SALDO
===================== -->
        <div class="card shadow mb-4">
            <div class="card-body">
                <h5>Saldo Total Poin :
                    <span class="<?= $saldo >= 0 ? 'text-success' : 'text-danger' ?>">
                        <?= $saldo ?>
                    </span>
                </h5>
            </div>
        </div>

        <!-- =====================
     CHART
===================== -->
        <div class="card shadow">
            <div class="card-header font-weight-bold">
                Grafik Total Poin
            </div>
            <div class="card-body">
                <canvas id="chartPoin" height="120"></canvas>
            </div>
        </div>

    </div>

    <?php require_once __DIR__ . '/includes/footer.php'; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    new Chart(document.getElementById('chartPoin'), {
        type: 'bar',
        data: {
            labels: ['Prestasi', 'Pelanggaran'],
            datasets: [{
                data: [<?= $prestasi ?>, <?= $pelanggaran ?>],
                borderWidth: 2
            }]
        },
        options: {
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>