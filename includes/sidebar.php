<nav id="sidebar">
    <div class="sidebar-brand text-center py-3">
        <i class="fas fa-school me-2"></i> MUTHYA ADYLLA
    </div>

    <ul class="list-unstyled components">

        <!-- Dashboard -->
        <li class="<?= basename($_SERVER['PHP_SELF']) == 'index.php' && strpos($_SERVER['REQUEST_URI'], 'modules') === false ? 'active' : '' ?>">
            <a href="<?= base_url('index.php') ?>">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>

        <!-- DATA AKADEMIK -->
        <div class="sidebar-heading px-3 mt-3 mb-1 text-white-50 small text-uppercase">
            Data Akademik
        </div>

        <li class="<?= strpos($_SERVER['REQUEST_URI'], 'modules/siswa') !== false ? 'active' : '' ?>">
            <a href="<?= base_url('modules/siswa/index.php') ?>">
                <i class="fas fa-fw fa-user-graduate"></i>
                <span>Data Siswa</span>
            </a>
        </li>

        <li class="<?= strpos($_SERVER['REQUEST_URI'], 'modules/guru') !== false ? 'active' : '' ?>">
            <a href="<?= base_url('modules/guru/index.php') ?>">
                <i class="fas fa-fw fa-chalkboard-teacher"></i>
                <span>Data Guru</span>
            </a>
        </li>

        <li class="<?= strpos($_SERVER['REQUEST_URI'], 'modules/kelas') !== false ? 'active' : '' ?>">
            <a href="<?= base_url('modules/kelas/index.php') ?>">
                <i class="fas fa-fw fa-door-open"></i>
                <span>Data Kelas</span>
            </a>
        </li>

        <li class="<?= strpos($_SERVER['REQUEST_URI'], 'modules/matapelajaran') !== false ? 'active' : '' ?>">
            <a href="<?= base_url('modules/matapelajaran/index.php') ?>">
                <i class="fas fa-fw fa-book"></i>
                <span>Mata Pelajaran</span>
            </a>
        </li>

        <li class="<?= strpos($_SERVER['REQUEST_URI'], 'modules/jampelajaran') !== false ? 'active' : '' ?>">
            <a href="<?= base_url('modules/jampelajaran/index.php') ?>">
                <i class="fas fa-fw fa-clock"></i>
                <span>Jam Pelajaran</span>
            </a>
        </li>

        <!-- JADWAL -->
        <li class="<?= strpos($_SERVER['REQUEST_URI'], 'modules/jadwalkelas') !== false ? 'active' : '' ?>">
            <a href="<?= base_url('modules/jadwalkelas/index.php') ?>">
                <i class="fas fa-fw fa-calendar-alt"></i>
                <span>Jadwal Kelas</span>
            </a>
        </li>

        <!-- KESISWAAN -->
        <div class="sidebar-heading px-3 mt-3 mb-1 text-white-50 small text-uppercase">
            Kesiswaan
        </div>

        <!-- POIN -->
        <li class="<?= strpos($_SERVER['REQUEST_URI'], 'modules/poin') !== false ? 'active' : '' ?>">
            <a href="<?= base_url('modules/poin/index.php') ?>">
                <i class="fas fa-fw fa-balance-scale"></i>
                <span>Poin Prestasi & Pelanggaran</span>
            </a>
        </li>

        <!-- PENGATURAN -->
        <div class="sidebar-heading px-3 mt-3 mb-1 text-white-50 small text-uppercase">
            Pengaturan
        </div>

        <li>
            <a href="<?= base_url('logout.php') ?>" onclick="return confirm('Yakin ingin logout?')">
                <i class="fas fa-fw fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </li>

    </ul>
</nav>