<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<h3>✏ Edit User</h3>

<form action="/user/update/<?= $user['id']; ?>" method="post">

<input name="nama" value="<?= $user['nama']; ?>" class="form-control mb-2">

<input name="nip" value="<?= $user['nip']; ?>" class="form-control mb-2">

<input name="jabatan" value="<?= $user['jabatan']; ?>" class="form-control mb-2">

<input name="divisi" value="<?= $user['divisi']; ?>" class="form-control mb-2">

<input name="username" value="<?= $user['username']; ?>" class="form-control mb-2">

<input name="password" type="password" class="form-control mb-2" placeholder="Password (opsional)">

<select name="role" class="form-control mb-3">
    <option value="pegawai" <?= $user['role']=='pegawai'?'selected':''; ?>>Pegawai</option>
    <option value="admin" <?= $user['role']=='admin'?'selected':''; ?>>Admin</option>
</select>

<button class="btn btn-primary">Update</button>

</form>

<?= $this->endSection(); ?>