<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<h3>👥 Kelola User</h3>

<a href="/user/create" class="btn btn-primary mb-3">+ Tambah User</a>

<div class="card shadow-sm">

<div class="card-body">

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>NIP</th>
    <th>Jabatan</th>
    <th>Divisi</th>
    <th>Username</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php $no=1; foreach($users as $u): ?>

<tr>
    <td><?= $no++; ?></td>
    <td><?= $u['nama']; ?></td>
    <td><?= $u['nip']; ?></td>
    <td><?= $u['jabatan']; ?></td>
    <td><?= $u['divisi']; ?></td>
    <td><?= $u['username']; ?></td>
    <td>
        <span class="badge bg-success">
            <?= $u['role']; ?>
        </span>
    </td>
    <td>
        <a href="/user/edit/<?= $u['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

        <a href="/user/delete/<?= $u['id']; ?>"
           onclick="return confirm('Hapus user ini?')"
           class="btn btn-danger btn-sm">
           Delete
        </a>
    </td>
</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>
</div>

<?= $this->endSection(); ?>