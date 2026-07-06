<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<h3>✏️ Edit Berita</h3>

<div class="card p-3">

<form action="/berita/update/<?= $berita['id']; ?>" method="post" enctype="multipart/form-data">

    <label>Judul</label>
    <input name="judul" class="form-control mb-2" value="<?= $berita['judul']; ?>">

    <label>Isi</label>
    <textarea name="isi" class="form-control mb-2"><?= $berita['isi']; ?></textarea>

    <label>Gambar Saat Ini</label><br>
    <?php if($berita['gambar']): ?>
        <img src="/uploads/<?= $berita['gambar']; ?>" width="150">
    <?php endif; ?>

    <br><br>

    <label>Ganti Gambar</label>
    <input type="file" name="gambar" class="form-control mb-3">

    <button class="btn btn-success">Update</button>

</form>

</div>

<?= $this->endSection(); ?>