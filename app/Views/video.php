<?= $this->extend('layout/main'); ?>
<?= $this->section('content'); ?>

<h3>🎥 Video Tata Cara Ujian</h3>

<div class="card mb-3">
    <div class="card-body">

        <!-- VIDEO -->
        <iframe width="100%" height="400"
        src="https://www.youtube.com/embed/dQw4w9WgXcQ"
        allowfullscreen></iframe>

    </div>
</div>

<!-- TATA TERTIB DARI PDF -->
<div class="card">

    <div class="card-header bg-primary text-white">
        📄 Tata Tertib Ujian Kompetensi
    </div>

    <div class="card-body">

        <p><b>1.</b> Peserta harus duduk sesuai nomor peserta ujian.</p>

        <p><b>2.</b> Peserta dilarang:</p>
        <ul>
            <li>Membawa buku/catatan</li>
            <li>Menggunakan kalkulator</li>
            <li>Berbicara dengan peserta lain</li>
            <li>Menggunakan HP / smartwatch</li>
            <li>Print screen / duplikasi soal</li>
            <li>Keluar ruangan saat ujian</li>
        </ul>

        <p><b>3.</b> Kewajiban peserta:</p>
        <ul>
            <li>Hadir 15 menit sebelum ujian</li>
            <li>Mengisi daftar hadir</li>
            <li>Mengerjakan sesuai waktu</li>
        </ul>

        <p><b>4.</b> Waktu ujian sesuai jadwal sistem.</p>

        <p><b>5.</b> Pelanggaran dapat mengakibatkan diskualifikasi.</p>

        <hr>

        <p><b>📌 Tata Cara Ujian:</b></p>

        <ul>
            <li>Akses LMS: https://lms.bps.go.id</li>
            <li>Ujian teknis pilihan ganda: 60 menit</li>
            <li>Essay: 30 menit</li>
            <li>Manajerial: 60–90 menit</li>
            <li>Jumlah soal PG: 50 soal</li>
            <li>Essay: 2 dari 3 soal</li>
            <li>Manajerial: 54 soal</li>
        </ul>

    </div>
</div>

<?= $this->endSection(); ?>