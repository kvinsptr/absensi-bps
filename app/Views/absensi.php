<!DOCTYPE html>
<html>
<head>
    <title>Absensi Pegawai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow">

<h3>Halo, <?= session()->get('nama'); ?></h3>

<a href="/absensi/masuk" class="btn btn-success">Absen Masuk</a>
<a href="/absensi/keluar" class="btn btn-danger">Absen Keluar</a>

<hr>

<table class="table table-bordered">
<tr>
    <th>Tanggal</th>
    <th>Masuk</th>
    <th>Keluar</th>
    <th>Status</th>
</tr>

<?php foreach($absensi as $a): ?>
<tr>
    <td><?= $a['tanggal'] ?></td>
    <td><?= $a['jam_masuk'] ?></td>
    <td><?= $a['jam_keluar'] ?></td>
    <td><?= $a['status'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>

</div>

</body>
</html>