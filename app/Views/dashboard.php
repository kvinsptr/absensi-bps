<!DOCTYPE html>
<html>
<head>
    <title>Dashboard BPS FULL</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body { background:#f4f6f9; }

        .sidebar {
            height: 100vh;
            background: #0b3d91;
            color: white;
            padding: 20px;
        }

        .card-box {
            padding: 20px;
            border-radius: 15px;
            color: white;
        }

        .blue{background:#1e88e5;}
        .green{background:#43a047;}
        .orange{background:#fb8c00;}
        .red{background:#e53935;}

        .topbar {
            background:white;
            padding:15px;
            border-radius:10px;
            margin-bottom:20px;
        }
    </style>
</head>

<body>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar">
    <h4>BPS SYSTEM</h4>
    <hr>
    <p>Dashboard</p>
    <p>Pegawai</p>
    <p>Absensi</p>
    <p>Berita</p>
</div>

<!-- CONTENT -->
<div class="col-md-10 p-4">

<div class="topbar">
    <h4>Selamat Datang, <?= session()->get('nama'); ?></h4>
    <small>Dashboard Admin BPS</small>
</div>

<!-- CARD -->
<div class="row">

<div class="col-md-3">
    <div class="card-box blue">
        Total Pegawai
        <h3><?= $totalPegawai; ?></h3>
    </div>
</div>

<div class="col-md-3">
    <div class="card-box green">
        Hadir
        <h3><?= $hadir; ?></h3>
    </div>
</div>

<div class="col-md-3">
    <div class="card-box orange">
        Terlambat
        <h3><?= $terlambat; ?></h3>
    </div>
</div>

<div class="col-md-3">
    <div class="card-box red">
        Alpha
        <h3><?= $alpha; ?></h3>
    </div>
</div>

</div>

<!-- CHART -->
<div class="mt-4 bg-white p-4 rounded">
    <canvas id="chart"></canvas>
</div>

</div>
</div>
</div>

<script>
new Chart(document.getElementById('chart'), {
    type: 'pie',
    data: {
        labels: ['Hadir','Terlambat','Alpha'],
        datasets: [{
            data: [
                <?= $hadir ?>,
                <?= $terlambat ?>,
                <?= $alpha ?>
            ]
        }]
    }
});
</script>

</body>
</html>