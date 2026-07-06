<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Absensi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background:#f4f6f9">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">
            <h3>Riwayat Absensi</h3>
        </div>

        <div class="card-body">

            <a href="<?= base_url('absensi') ?>"
               class="btn btn-secondary mb-3">
               ← Kembali
            </a>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <table class="table table-bordered table-striped">

                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>NIP</th>
                        <th>Jabatan</th>
                        <th>Divisi</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php $no=1; ?>

                <?php foreach($riwayat as $r): ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td><?= $r['tanggal'] ?? '-' ?></td>

                        <td><?= $r['nama'] ?? session()->get('nama') ?></td>

                        <td><?= $r['nip'] ?? '-' ?></td>

                        <td><?= $r['jabatan'] ?? '-' ?></td>

                        <td><?= $r['divisi'] ?? '-' ?></td>

                        <td>
                            <span class="badge bg-success">
                                <?= $r['status'] ?? '-' ?>
                            </span>
                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>