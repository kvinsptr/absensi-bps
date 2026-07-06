<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard BPS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    background:#f4f6f9;
    font-family:'Segoe UI',sans-serif;
}

/* SIDEBAR */

.sidebar{
    position:fixed;
    left:0;
    top:0;
    width:260px;
    height:100%;
    background:linear-gradient(180deg,#0d47a1,#1565c0);
    padding:20px;
    color:#fff;
    z-index:1000;
}

.logo{
    text-align:center;
    margin-bottom:30px;
}

.logo h2{
    font-weight:bold;
}

.sidebar ul{
    list-style:none;
    padding:0;
}

.sidebar ul li{
    margin-bottom:10px;
}

.sidebar ul li a{
    color:#fff;
    text-decoration:none;
    display:block;
    padding:14px 15px;
    border-radius:12px;
    transition:.3s;
}

.sidebar ul li a:hover{
    background:rgba(255,255,255,.15);
    transform:translateX(5px);
}

.sidebar ul li a i{
    width:25px;
}

/* CONTENT */

.main{
    margin-left:260px;
    padding:30px;
}

/* TOPBAR */

.topbar{
    background:#fff;
    border-radius:20px;
    padding:25px;
    box-shadow:0 3px 10px rgba(0,0,0,.08);
    margin-bottom:30px;
}

.topbar h3{
    font-weight:bold;
}

/* CARD */

.stat-card{
    border:none;
    border-radius:20px;
    color:#fff;
    padding:25px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.bg-blue{
    background:#1e88e5;
}

.bg-green{
    background:#43a047;
}

.bg-orange{
    background:#fb8c00;
}

.bg-red{
    background:#e53935;
}

.stat-card i{
    font-size:40px;
    opacity:.3;
}

.chart-box{
    background:#fff;
    border-radius:20px;
    padding:25px;
    margin-top:30px;
    box-shadow:0 3px 10px rgba(0,0,0,.08);
}

.info-box{
    background:#fff;
    border-radius:20px;
    padding:25px;
    margin-top:30px;
    box-shadow:0 3px 10px rgba(0,0,0,.08);
}

</style>

</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">
        <h2>BPS SYSTEM</h2>
        <small>Dashboard Enterprise</small>
    </div>

    <ul>

        <li>
            <a href="<?= base_url('dashboard') ?>">
                <i class="fas fa-home"></i>
                Dashboard
            </a>
        </li>

        <li>
            <a href="<?= base_url('pegawai') ?>">
                <i class="fas fa-users"></i>
                Pegawai
            </a>
        </li>

        <li>
            <a href="<?= base_url('absensi') ?>">
                <i class="fas fa-calendar-check"></i>
                Absensi
            </a>
        </li>

        <li>
            <a href="<?= base_url('berita') ?>">
                <i class="fas fa-newspaper"></i>
                Berita
            </a>
        </li>

        <li>
            <a href="<?= base_url('video') ?>">
                <i class="fas fa-video"></i>
                Video Pembekalan
            </a>
        </li>

        <li>
            <a href="<?= base_url('tata-tertib') ?>">
                <i class="fas fa-book"></i>
                Tata Tertib
            </a>
        </li>

        <li>
            <a href="<?= base_url('logout') ?>">
                <i class="fas fa-sign-out-alt"></i>
                Logout
            </a>
        </li>

    </ul>

</div>

<!-- CONTENT -->

<div class="main">

    <!-- TOPBAR -->

    <div class="topbar">

        <h3>
            Selamat Datang,
            <?= session()->get('nama') ?>
        </h3>

        <p>
            Dashboard Sistem Uji Kompetensi
            Badan Pusat Statistik
        </p>

    </div>

    <!-- CARD -->

    <div class="row">

        <div class="col-md-3 mb-3">

            <div class="stat-card bg-blue">

                <div class="d-flex justify-content-between">

                    <div>
                        <h6>Total Pegawai</h6>
                        <h1><?= $totalPegawai ?></h1>
                    </div>

                    <i class="fas fa-users"></i>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="stat-card bg-green">

                <div class="d-flex justify-content-between">

                    <div>
                        <h6>Hadir</h6>
                        <h1><?= $hadir ?></h1>
                    </div>

                    <i class="fas fa-check-circle"></i>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="stat-card bg-orange">

                <div class="d-flex justify-content-between">

                    <div>
                        <h6>Terlambat</h6>
                        <h1><?= $terlambat ?></h1>
                    </div>

                    <i class="fas fa-clock"></i>

                </div>

            </div>

        </div>

        <div class="col-md-3 mb-3">

            <div class="stat-card bg-red">

                <div class="d-flex justify-content-between">

                    <div>
                        <h6>Alpha</h6>
                        <h1><?= $alpha ?></h1>
                    </div>

                    <i class="fas fa-times-circle"></i>

                </div>

            </div>

        </div>

    </div>

    <!-- CHART -->

    <div class="chart-box">

        <h4>Statistik Kehadiran</h4>
        <hr>

        <canvas id="myChart"></canvas>

    </div>

    <!-- INFO -->

    <div class="info-box">

        <h4>Informasi Sistem</h4>

        <hr>

        <ul>

            <li>Pastikan seluruh peserta telah melakukan absensi.</li>

            <li>Periksa tata tertib sebelum pelaksanaan ujian.</li>

            <li>Lakukan monitoring pelaksanaan ujian secara berkala.</li>

        </ul>

    </div>

</div>


<script>

const ctx = document.getElementById('myChart');

new Chart(ctx, {

    type:'bar',

    data:{

        labels:[
            'Hadir',
            'Terlambat',
            'Alpha'
        ],

        datasets:[{

            label:'Jumlah Peserta',

            data:[
                <?= $hadir ?>,
                <?= $terlambat ?>,
                <?= $alpha ?>
            ],

            backgroundColor:[
                '#43a047',
                '#fb8c00',
                '#e53935'
            ]

        }]

    }

});

</script>

</body>
</html>