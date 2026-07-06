<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

<h3>🧾 Riwayat Absensi Saya</h3>

<div class="card shadow-sm">

    <div class="card-header bg-primary text-white">
        Data Absensi Pegawai
    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped">

            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Jabatan</th>
                    <th>Divisi</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if(!empty($absensi)): ?>
                <?php $no = 1; foreach($absensi as $a): ?>

                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $a['tanggal']; ?></td>
                    <td><?= $a['jam']; ?></td>
                    <td><?= $a['jabatan']; ?></td>
                    <td><?= $a['divisi']; ?></td>
                    <td>
                        <span class="badge bg-success">
                            <?= $a['status']; ?>
                        </span>
                    </td>
                </tr>

                <?php endforeach; ?>
                <?php else: ?>

                <tr>
                    <td colspan="6" class="text-center">
                        Belum ada data absensi
                    </td>
                </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</div>

<?= $this->endSection(); ?>