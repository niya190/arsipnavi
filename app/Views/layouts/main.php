<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Aplikasi' ?> - Sistem Manajemen Arsip Navigasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <i class="fas fa-ship"></i>
                <span>Arsip Navigasi</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#">
                            <i class="fas fa-user"></i> 
                            <?php 
                                $nama = session()->get('user_nama') ?? 'Admin';
                                $role = session()->get('user_role') ?? 'Admin';
                                echo $nama . ' <small style="opacity: 0.7;">(' . ucfirst($role) . ')</small>';
                            ?>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/auth/logout') ?>">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- SIDEBAR -->
            <nav class="col-lg-2 sidebar" id="sidebar">
                <ul class="sidebar-menu">
                    <!-- DASHBOARD -->
                    <li><a href="<?= base_url('/') ?>">
                        <i class="fas fa-home"></i>
                        <span>Dashboard</span>
                    </a></li>

                    <hr>

                    <!-- DOKUMENTASI -->
                    <li style="padding: 0.75rem 1.5rem; color: #999; font-size: 0.8rem; font-weight: 600;">
                        <i class="fas fa-file"></i> DOKUMENTASI
                    </li>
                    
                    <li><a href="<?= base_url('/nota-dinas') ?>" class="<?= (strpos(current_url(), '/nota-dinas') !== false && strpos(current_url(), '/perlengkapan') === false && strpos(current_url(), '/arsip') === false) ? 'active' : '' ?>">
                        <i class="fas fa-file-alt"></i>
                        <span>Nota Dinas</span>
                    </a></li>
                    
                    <li><a href="<?= base_url('/arsip') ?>" class="<?= (strpos(current_url(), '/arsip') !== false) ? 'active' : '' ?>">
                        <i class="fas fa-archive"></i>
                        <span>Arsip</span>
                    </a></li>

                    <hr>

                    <!-- PERALATAN -->
                    <li style="padding: 0.75rem 1.5rem; color: #999; font-size: 0.8rem; font-weight: 600;">
                        <i class="fas fa-tools"></i> PERALATAN
                    </li>
                    
                    <li><a href="<?= base_url('/perlengkapan-navigasi') ?>" class="<?= (strpos(current_url(), '/perlengkapan-navigasi') !== false) ? 'active' : '' ?>">
                        <i class="fas fa-compass"></i>
                        <span>Perlengkapan</span>
                    </a></li>

                    <li><a href="#">
                        <i class="fas fa-wrench"></i>
                        <span>Maintenance</span>
                    </a></li>

                    <li><a href="#">
                        <i class="fas fa-check-circle"></i>
                        <span>Kalibrasi</span>
                    </a></li>

                    <hr>

                    <!-- LAPORAN -->
                    <li style="padding: 0.75rem 1.5rem; color: #999; font-size: 0.8rem; font-weight: 600;">
                        <i class="fas fa-chart"></i> LAPORAN
                    </li>

                    <li><a href="#">
                        <i class="fas fa-chart-bar"></i>
                        <span>Statistik</span>
                    </a></li>

                    <li><a href="#">
                        <i class="fas fa-chart-line"></i>
                        <span>Analisis</span>
                    </a></li>

                    <li><a href="#">
                        <i class="fas fa-download"></i>
                        <span>Export</span>
                    </a></li>

                    <hr>

                    <!-- ADMIN ONLY -->
                    <li style="padding: 0.75rem 1.5rem; color: #999; font-size: 0.8rem; font-weight: 600;">
                        <i class="fas fa-lock"></i> ADMIN
                    </li>

                    <li><a href="#">
                        <i class="fas fa-users"></i>
                        <span>Pengguna</span>
                    </a></li>

                    <li><a href="#">
                        <i class="fas fa-key"></i>
                        <span>Hak Akses</span>
                    </a></li>

                    <li><a href="#">
                        <i class="fas fa-cog"></i>
                        <span>Pengaturan</span>
                    </a></li>

                    <li><a href="#">
                        <i class="fas fa-database"></i>
                        <span>Backup</span>
                    </a></li>

                    <li><a href="#">
                        <i class="fas fa-clock"></i>
                        <span>Log Aktivitas</span>
                    </a></li>
                </ul>
            </nav>

            <!-- MAIN CONTENT -->
            <main class="col-lg-10 main-content">
                <div class="content-area">
                    <!-- Alerts -->
                    <?php if(session()->has('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle"></i> <?= session('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <?php if(session()->has('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle"></i> <?= session('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <?php endif; ?>

                    <!-- Content -->
                    <?= $this->renderSection('content') ?>
                </div>
            </main>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container-fluid">
            <p>&copy; 2026 Sistem Manajemen Arsip Navigasi. Semua hak dilindungi.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
