<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <div class="jumbotron bg-white shadow-sm">

        <h2>
            Selamat Datang,
            <?= session()->get('nama'); ?>
        </h2>

        <p class="lead">
            Sistem Absensi Ujian Kompetensi Pegawai BPS
        </p>

        <hr>

        <p>
            Silakan melakukan absensi dan membaca tata cara ujian.
        </p>

        <a href="/absensi" class="btn btn-primary">
            Absen Sekarang
        </a>

    </div>

</div>

<?= $this->endSection(); ?>