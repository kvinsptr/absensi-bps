<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<div class="card">

    <div class="card-header bg-danger">
        Tata Cara Ujian Kompetensi
    </div>

    <div class="card-body">

        <video width="100%" controls>
            <source src="<?= base_url('uploads/video/tutorial.mp4'); ?>">
        </video>

        <hr>

        <h5>Tata Tertib Ujian</h5>

        <ul>
            <li>Peserta hadir 30 menit sebelum ujian.</li>
            <li>Peserta wajib membawa identitas.</li>
            <li>Dilarang menggunakan alat komunikasi.</li>
            <li>Peserta wajib mematuhi pengawas.</li>
        </ul>

    </div>

</div>

<?= $this->endSection(); ?>