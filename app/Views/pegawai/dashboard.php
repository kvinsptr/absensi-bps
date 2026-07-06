<!DOCTYPE html>
<html>
<head>

    <title>Dashboard Pegawai BPS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
}

.sidebar{
    position:fixed;
    width:260px;
    height:100%;
    background:#1565c0;
    padding:20px;
}

.sidebar h2{
    color:white;
    text-align:center;
    margin-bottom:40px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:15px;
    margin-bottom:10px;
    border-radius:10px;
    transition:.3s;
}

.sidebar a:hover{
    background:rgba(255,255,255,.2);
}

.main{
    margin-left:280px;
    padding:30px;
}

.card-menu{
    border:none;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
}

.card-menu:hover{
    transform:translateY(-3px);
    transition:.3s;
}

.berita-card{
    border-left:5px solid #1565c0;
    padding-left:15px;
}

</style>

</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <h2>BPS SYSTEM</h2>

    <a href="<?= base_url('pegawai/dashboard') ?>">
        <i class="fa fa-home"></i>
        Dashboard
    </a>

    <a href="<?= base_url('absensi') ?>">
        <i class="fa fa-calendar-check"></i>
        Absensi
    </a>

    <a href="<?= base_url('tata-tertib') ?>">
        <i class="fa fa-book"></i>
        Tata Tertib
    </a>

    <a href="<?= base_url('berita') ?>">
        <i class="fa fa-newspaper"></i>
        Berita
    </a>

    <a href="<?= base_url('logout') ?>">
        <i class="fa fa-sign-out-alt"></i>
        Logout
    </a>

</div>

<!-- CONTENT -->

<div class="main">

    <!-- WELCOME -->

    <div class="card p-4 mb-4 card-menu">

        <h2>
            Selamat Datang,
            <?= session()->get('nama') ?>
        </h2>

        <p>
            Sistem Uji Kompetensi Jabatan Fungsional BPS Tahun 2026
        </p>

    </div>


    <!-- MENU -->

    <div class="row">

        <!-- ABSENSI -->

        <div class="col-md-6 mb-4">

            <div class="card p-4 card-menu">

                <h4>
                    <i class="fa fa-calendar-check"></i>
                    Absensi
                </h4>

                <p>
                    Lakukan absensi sebelum mengikuti ujian.
                </p>

                <a href="<?= base_url('absensi') ?>"
                class="btn btn-primary w-100">

                    Buka Absensi

                </a>

            </div>

        </div>


        <!-- TATA TERTIB -->

        <div class="col-md-6 mb-4">

            <div class="card p-4 card-menu">

                <h4>
                    <i class="fa fa-book"></i>
                    Tata Tertib Ujian
                </h4>

                <p>
                    Tonton video pembacaan dan pelajari tata tertib ujian.
                </p>

                <a href="<?= base_url('tata-tertib') ?>"
                class="btn btn-warning w-100">

                    Buka Tata Tertib

                </a>

            </div>

        </div>

    </div>


    <!-- BERITA -->

    <div class="card p-4 card-menu">

        <h4>
            <i class="fa fa-newspaper"></i>
            Berita Terbaru
        </h4>

        <hr>

        <?php if(!empty($berita)): ?>

            <?php foreach($berita as $b): ?>

                <div class="berita-card mb-4">

                    <h5>
                        <?= $b['judul'] ?>
                    </h5>

                    <small class="text-muted">
                        <?= date('d M Y') ?>
                    </small>

                    <p class="mt-2">
                        <?= $b['isi'] ?>
                    </p>

                </div>

                <hr>

            <?php endforeach; ?>

        <?php else: ?>

            <div class="alert alert-info">

                Belum ada berita.

            </div>

        <?php endif; ?>

    </div>

</div>

</body>
</html>