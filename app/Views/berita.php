<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<div class="container-fluid">

<h3>📰 Berita & Pengumuman</h3>

<!-- FORM INPUT HANYA UNTUK ADMIN -->
<?php if(session()->get('role') == 'admin'): ?>

<div class="card mb-3 shadow-sm">
    <div class="card-header bg-warning">
        ➕ Tambah Berita
    </div>

    <div class="card-body">

        <form action="/berita/simpan" method="post" enctype="multipart/form-data">

            <input type="text"
                   name="judul"
                   class="form-control mb-2"
                   placeholder="Judul Berita"
                   required>

            <textarea name="isi"
                      class="form-control mb-2"
                      placeholder="Isi berita lebih lengkap..."
                      rows="5"
                      required></textarea>

            <input type="file"
                   name="gambar"
                   class="form-control mb-3">

            <button class="btn btn-primary">
                Simpan
            </button>

        </form>

    </div>
</div>

<?php endif; ?>


<!-- LIST BERITA -->
<?php if(!empty($berita)): ?>

    <?php foreach($berita as $b): ?>

    <div class="card mb-3 shadow-sm">

        <div class="row">

            <!-- GAMBAR -->
            <div class="col-md-3">

                <?php if(!empty($b['gambar'])): ?>

                    <img src="<?= base_url('uploads/' . $b['gambar']); ?>"
                         class="img-fluid rounded"
                         style="width:100%;height:200px;object-fit:cover;">

                <?php else: ?>

                    <img src="https://via.placeholder.com/300x200"
                         class="img-fluid rounded">

                <?php endif; ?>

            </div>


            <!-- ISI BERITA -->
            <div class="col-md-9">

                <div class="card-body">

                    <h4><?= esc($b['judul']); ?></h4>

                    <p>
                        <?= nl2br(esc($b['isi'])); ?>
                    </p>

                    <!-- TOMBOL EDIT & HAPUS HANYA UNTUK ADMIN -->
                    <?php if(session()->get('role') == 'admin'): ?>

                        <a href="<?= base_url('berita/edit/' . $b['id']); ?>"
                           class="btn btn-warning btn-sm">
                            ✏ Edit
                        </a>

                        <a href="<?= base_url('berita/delete/' . $b['id']); ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin hapus berita ini?')">
                            🗑 Hapus
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </div>

    </div>

    <?php endforeach; ?>

<?php else: ?>

    <div class="alert alert-info">
        Belum ada berita.
    </div>

<?php endif; ?>

</div>

<?= $this->endSection(); ?>