<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<h3>➕ Tambah User</h3>

<form action="/user/store" method="post">

<input name="nama" class="form-control mb-2" placeholder="Nama">

<input name="nip" class="form-control mb-2" placeholder="NIP">

<input name="jabatan" class="form-control mb-2" placeholder="Jabatan">

<input name="divisi" class="form-control mb-2" placeholder="Divisi">

<input name="username" class="form-control mb-2" placeholder="Username">

<input name="password" type="password" class="form-control mb-2" placeholder="Password">

<select name="role" class="form-control mb-3">
    <option value="pegawai">Pegawai</option>
    <option value="admin">Admin</option>
</select>

<button class="btn btn-success">Simpan</button>

</form>

<?= $this->endSection(); ?>