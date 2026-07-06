<!DOCTYPE html>
<html>
<head>
    <title>Berita & Pengumuman BPS</title>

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
    width:240px;
    height:100%;
    background:#0d47a1;
    padding:20px;
}

.sidebar h3{
    color:white;
    text-align:center;
    margin-bottom:30px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:12px;
    margin-bottom:8px;
    border-radius:10px;
}

.sidebar a:hover{
    background:rgba(255,255,255,.15);
}

.main{
    margin-left:260px;
    padding:30px;
}

.card-box{
    border:none;
    border-radius:20px;
    box-shadow:0 3px 10px rgba(0,0,0,.08);
}

.berita-card{
    border:none;
    border-radius:18px;
    box-shadow:0 3px 10px rgba(0,0,0,.08);
    transition:.3s;
}

.berita-card:hover{
    transform:translateY(-5px);
}

.badge-bps{
    background:#1565c0;
}

</style>

</head>
<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <h3>BPS SYSTEM</h3>

    <a href="<?= base_url('pegawai/dashboard') ?>">
        <i class="fa fa-home"></i>
        Dashboard
    </a>

    <a href="<?= base_url('absensi') ?>">
        <i class="fa fa-calendar-check"></i>
        Absensi
    </a>

    <a href="<?= base_url('absensi/riwayat') ?>">
        <i class="fa fa-clock-rotate-left"></i>
        Riwayat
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


<div class="main">

    <div class="card p-4 mb-4 card-box">

        <div class="d-flex justify-content-between">

            <div>
                <h2>
                    <i class="fa fa-newspaper text-primary"></i>
                    Berita & Pengumuman
                </h2>

                <p class="text-muted">
                    Informasi terbaru pelaksanaan Uji Kompetensi BPS
                </p>
            </div>

            <div>
                <a href="<?= base_url('pegawai/dashboard') ?>"
                class="btn btn-secondary">
                    <i class="fa fa-arrow-left"></i>
                    Kembali
                </a>
            </div>

        </div>

    </div>


    <div class="row">

        <?php if(empty($berita)): ?>

            <div class="col-12">

                <div class="alert alert-info text-center p-5">

                    <h4>
                        <i class="fa fa-circle-info"></i>
                        Belum Ada Berita
                    </h4>

                    <p>
                        Saat ini belum terdapat pengumuman terbaru.
                    </p>

                </div>

            </div>

        <?php else: ?>

            <?php foreach($berita as $b): ?>

            <div class="col-md-6 mb-4">

                <div class="card berita-card h-100">

                    <div class="card-body">

                        <span class="badge badge-bps mb-3">
                            Pengumuman BPS
                        </span>

                        <h4>
                            <?= esc($b['judul']) ?>
                        </h4>

                        <hr>

                        <p style="text-align:justify">
                            <?= nl2br(esc($b['isi'])) ?>
                        </p>

                    </div>

                    <div class="card-footer bg-white">

                        <small class="text-muted">

                            <i class="fa fa-calendar"></i>

                            <?= date('d F Y',
                                strtotime($b['created_at'] ??
                                date('Y-m-d'))) ?>

                        </small>

                    </div>

                </div>

            </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</div>

</body>
</html>