<!DOCTYPE html>
<html>
<head>

    <title>Data Absensi</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
}

.wrapper{
    padding:40px;
}

.card{
    border:none;
    border-radius:20px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.card-header{
    background:linear-gradient(135deg,#174ea6,#2d7ff9);
    color:white;
    border-radius:20px 20px 0 0 !important;
    padding:20px;
}

.table thead{
    background:#174ea6;
    color:white;
}

.table tbody tr:hover{
    background:#f8f9fa;
}

.ttd{
    width:100px;
}

.badge{
    font-size:14px;
    padding:8px 15px;
}

</style>

</head>
<body>

<div class="wrapper">

    <div class="card">

        <div class="card-header">

            <div class="d-flex justify-content-between align-items-center">

                <h3>
                    <i class="fa fa-calendar-check"></i>
                    Data Absensi Peserta
                </h3>

                <a href="<?= base_url('admin/dashboard') ?>"
                   class="btn btn-light">

                    <i class="fa fa-arrow-left"></i>
                    Dashboard

                </a>

            </div>

        </div>

        <div class="card-body">

            <?php if(session()->getFlashdata('success')) : ?>

                <div class="alert alert-success">

                    <?= session()->getFlashdata('success') ?>

                </div>

            <?php endif; ?>


            <form method="get" class="mb-4">

                <div class="row">

                    <div class="col-md-4">

                        <div class="input-group">

                            <input type="text"
                                   name="keyword"
                                   class="form-control"
                                   placeholder="Cari nama atau NIP">

                            <button class="btn btn-primary">

                                <i class="fa fa-search"></i>

                            </button>

                        </div>

                    </div>

                </div>

            </form>


            <div class="table-responsive">

                <table class="table table-bordered align-middle">

                    <thead>

                        <tr>

                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>NIP</th>
                            <th>Jabatan</th>
                            <th>Divisi</th>
                            <th>Status</th>
                            <th>Jam Masuk</th>
                            <th>Tanda Tangan</th>
                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if(!empty($absensi)): ?>

                        <?php $no=1; ?>

                        <?php foreach($absensi as $a): ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td><?= $a['tanggal'] ?></td>

                            <td><?= $a['nama'] ?? '-' ?></td>

                            <td><?= $a['nip'] ?? '-' ?></td>

                            <td><?= $a['jabatan'] ?? '-' ?></td>

                            <td><?= $a['divisi'] ?? '-' ?></td>

                            <td>

                                <?php if(($a['status'] ?? '') == 'hadir'): ?>

                                    <span class="badge bg-success">

                                        Hadir

                                    </span>

                                <?php elseif(($a['status'] ?? '') == 'terlambat'): ?>

                                    <span class="badge bg-warning">

                                        Terlambat

                                    </span>

                                <?php elseif(($a['status'] ?? '') == 'alpha'): ?>

                                    <span class="badge bg-danger">

                                        Alpha

                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-secondary">

                                        Tidak Ada

                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>

                                <?= $a['jam_masuk'] ?? '-' ?>

                            </td>

                            <td>

                                <?php if(!empty($a['tanda_tangan'])): ?>

                                    <img src="<?= $a['tanda_tangan'] ?>"
                                         class="ttd">

                                <?php else: ?>

                                    Tidak ada

                                <?php endif; ?>

                            </td>

                            <td>

                                <a href="<?= base_url('admin/absensi/delete/'.$a['id']) ?>"
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Hapus data ini?')">

                                    <i class="fa fa-trash"></i>

                                    Hapus

                                </a>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="10" class="text-center">

                                Tidak ada data absensi

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</body>
</html>