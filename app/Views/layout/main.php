<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>BPS - Sistem Absensi</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">

    <style>
        body {
            background: #f4f6f9;
        }

        .main-sidebar {
            background: #0b3a66 !important;
        }

        .brand-link {
            background: #082c4a !important;
            color: white !important;
        }

        .nav-sidebar .nav-link {
            color: #fff;
        }

        .nav-sidebar .nav-link:hover {
            background: #1e5aa8;
        }

        .content-wrapper {
            padding: 20px;
        }

        .card-modern {
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .navbar {
            background: white;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">

<div class="wrapper">

    <!-- NAVBAR -->
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#">
                    <i class="fas fa-bars"></i>
                </a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <a href="/logout" class="nav-link text-danger">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </li>
        </ul>
    </nav>

    <!-- SIDEBAR -->
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <a href="/dashboard" class="brand-link text-center">
            <span class="brand-text">BPS ABSENSI</span>
        </a>

        <div class="sidebar">
            <nav class="mt-3">
                <ul class="nav nav-pills nav-sidebar flex-column">

                    <li class="nav-item">
                        <a href="/dashboard" class="nav-link">
                            <i class="nav-icon fas fa-home"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/absensi" class="nav-link">
                            <i class="nav-icon fas fa-check-circle"></i>
                            <p>Absensi</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/absensi/riwayat" class="nav-link">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Riwayat</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/video" class="nav-link">
                            <i class="nav-icon fas fa-video"></i>
                            <p>Video</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/berita" class="nav-link">
                            <i class="nav-icon fas fa-newspaper"></i>
                            <p>Berita</p>
                        </a>
                    </li>

                    <?php if(session()->get('role') == 'admin'): ?>
                        <li class="nav-header">ADMIN</li>

                        <li class="nav-item">
                            <a href="/user" class="nav-link text-warning">
                                <i class="nav-icon fas fa-users"></i>
                                <p>Kelola User</p>
                            </a>
                        </li>
                    <?php endif; ?>

                </ul>
            </nav>
        </div>

    </aside>

    <!-- CONTENT -->
    <div class="content-wrapper">

        <?= $this->renderSection('content'); ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/jquery/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

</body>
</html>