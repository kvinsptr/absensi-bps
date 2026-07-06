<!DOCTYPE html>
<html>
<head>
    <title>Riwayat Absensi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
        }

        .container{
            margin-top:50px;
        }

        .card{
            border:none;
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,.1);
        }

        .table th{
            background:#174ea6;
            color:white;
        }

    </style>

</head>
<body>

<div class="container">

    <div class="card p-4">

        <div class="d-flex justify-content-between mb-4">

            <h3>Riwayat Absensi Saya</h3>

            <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary">
                Kembali
            </a>

        </div>

        <?php if(session()->getFlashdata('success')): ?>

            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>

        <?php endif; ?>

        <table class="table table-bordered table-hover">

            <thead>

                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Jam Masuk</th>
                    <th>Jam Keluar</th>
                    <th>NIP</th>
                    <th>Jabatan</th>
                    <th>Divisi</th>
                    <th>Keterangan</th>
                </tr>

            </thead>

            <tbody>

            <?php if(!empty($absensi)): ?>

                <?php $no = 1; ?>

                <?php foreach($absensi as $a): ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td><?= $a['tanggal'] ?></td>

                        <td><?= ucfirst($a['status']) ?></td>

                        <td><?= $a['jam_masuk'] ?></td>

                        <td>
                            <?= !empty($a['jam_keluar']) ? $a['jam_keluar'] : '-' ?>
                        </td>

                        <td><?= $a['nip'] ?></td>

                        <td><?= $a['jabatan'] ?></td>

                        <td><?= $a['divisi'] ?></td>

                        <td><?= $a['keterangan'] ?></td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9" class="text-center">
                        Belum ada data absensi.
                    </td>
                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>