<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

    <h3 class="mb-4">
        Dashboard Admin
    </h3>

    <div class="row">

        <div class="col-lg-4">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3><?= $totalUser ?></h3>
                    <p>Total Pegawai</p>
                </div>
                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3><?= $totalAbsensi ?></h3>
                    <p>Total Absensi</p>
                </div>
                <div class="icon">
                    <i class="fas fa-check"></i>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3><?= $hadirHariIni ?></h3>
                    <p>Hadir Hari Ini</p>
                </div>
                <div class="icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
            </div>
        </div>

    </div>

</div>

<?= $this->endSection(); ?>