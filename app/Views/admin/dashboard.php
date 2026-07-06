<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin BPS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>

    <style>

        body{
            background:#f4f6f9;
            font-family:'Segoe UI',sans-serif;
        }

        .sidebar{
            position:fixed;
            left:0;
            top:0;
            width:260px;
            height:100vh;
            background:#0d47a1;
            color:white;
            padding:30px 20px;
        }

        .sidebar h2{
            text-align:center;
            margin-bottom:40px;
            font-weight:bold;
        }

        .sidebar a{
            display:block;
            color:white;
            text-decoration:none;
            padding:15px;
            margin-bottom:10px;
            border-radius:12px;
            transition:0.3s;
        }

        .sidebar a:hover{
            background:rgba(255,255,255,0.15);
            padding-left:20px;
        }

        .main{
            margin-left:280px;
            padding:30px;
        }

        .top-card{
            background:linear-gradient(135deg,#1565c0,#42a5f5);
            color:white;
            border:none;
            border-radius:20px;
            padding:35px;
            margin-bottom:30px;
            box-shadow:0 5px 15px rgba(0,0,0,.1);
        }

        .stat-card{
            border:none;
            border-radius:20px;
            padding:25px;
            color:white;
            box-shadow:0 5px 15px rgba(0,0,0,.08);
        }

        .stat-card h2{
            font-size:38px;
            font-weight:bold;
        }

        .bg-user{
            background:linear-gradient(135deg,#1e88e5,#42a5f5);
        }

        .bg-absensi{
            background:linear-gradient(135deg,#43a047,#66bb6a);
        }

        .bg-berita{
            background:linear-gradient(135deg,#fb8c00,#ffb300);
        }

        .bg-video{
            background:linear-gradient(135deg,#8e24aa,#ab47bc);
        }

        .menu-card{
            border:none;
            border-radius:20px;
            box-shadow:0 5px 10px rgba(0,0,0,.08);
        }

        .table{
            margin-top:20px;
        }

    </style>

</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <h2>BPS ADMIN</h2>

    <a href="<?= base_url('admin') ?>">
        <i class="fa fa-home"></i>
        Dashboard
    </a>

    <a href="<?= base_url('admin/user') ?>">
        <i class="fa fa-users"></i>
        Kelola User
    </a>

    <a href="<?= base_url('admin/absensi') ?>">
        <i class="fa fa-calendar-check"></i>
        Data Absensi
    </a>

    <a href="<?= base_url('admin/berita') ?>">
        <i class="fa fa-newspaper"></i>
        Kelola Berita
    </a>

    <a href="<?= base_url('video') ?>">
        <i class="fa fa-video"></i>
        Video Tata Tertib
    </a>

    <a href="<?= base_url('logout') ?>">
        <i class="fa fa-sign-out-alt"></i>
        Logout
    </a>

</div>

<!-- MAIN -->

<div class="main">

    <div class="top-card">

        <h2>
            Selamat Datang,
            <?= session()->get('nama') ?>
        </h2>

        <p>
            Dashboard Administrator Sistem Uji Kompetensi
            Jabatan Fungsional BPS Tahun 2026
        </p>

    </div>

    <!-- Statistik -->

    <div class="row mb-4">

        <div class="col-md-3">

            <div class="stat-card bg-user">

                <i class="fa fa-users fa-2x mb-3"></i>

                <h2><?= $totalUser ?? 0 ?></h2>

                <h5>Total User</h5>

            </div>

        </div>

        <div class="col-md-3">

            <div class="stat-card bg-absensi">

                <i class="fa fa-calendar-check fa-2x mb-3"></i>

                <h2><?= $totalAbsensi ?? 0 ?></h2>

                <h5>Total Absensi</h5>

            </div>

        </div>

        <div class="col-md-3">

            <div class="stat-card bg-berita">

                <i class="fa fa-newspaper fa-2x mb-3"></i>

                <h2><?= $totalBerita ?? 0 ?></h2>

                <h5>Total Berita</h5>

            </div>

        </div>

        <div class="col-md-3">

            <div class="stat-card bg-video">

                <i class="fa fa-video fa-2x mb-3"></i>

                <h2>1</h2>

                <h5>Video Ujian</h5>

            </div>

        </div>

    </div>

    <!-- Menu Cepat -->

    <div class="card menu-card p-4">

        <h4 class="mb-4">
            <i class="fa fa-bolt"></i>
            Menu Cepat
        </h4>

        <div class="row">

            <div class="col-md-4 mb-3">

                <a href="<?= base_url('admin/user') ?>"
                   class="btn btn-primary w-100 p-3">

                    <i class="fa fa-users"></i><br>
                    Kelola User

                </a>

            </div>

            <div class="col-md-4 mb-3">

                <a href="<?= base_url('admin/absensi') ?>"
                   class="btn btn-success w-100 p-3">

                    <i class="fa fa-calendar-check"></i><br>
                    Data Absensi

                </a>

            </div>

            <div class="col-md-4 mb-3">

                <a href="<?= base_url('admin/berita') ?>"
                   class="btn btn-warning w-100 p-3">

                    <i class="fa fa-newspaper"></i><br>
                    Kelola Berita

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>