<!DOCTYPE html>
<html>
<head>
    <title>Tata Tertib Ujian BPS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
        }

        .card-box{
            border-radius:20px;
            box-shadow:0 5px 15px rgba(0,0,0,.1);
        }

        .header{
            background:linear-gradient(90deg,#0d47a1,#1565c0);
            color:white;
            padding:30px;
            border-radius:20px;
            margin-bottom:25px;
        }

    </style>

</head>
<body>

<div class="container mt-4">

    <div class="header">

        <h2>Tata Tertib Uji Kompetensi BPS</h2>

        <p>
            Uji Kompetensi Jabatan Fungsional Statistisi dan
            Pranata Komputer Tahun 2026
        </p>

    </div>

    <!-- VIDEO -->

    <div class="card card-box mb-4">

        <div class="card-header bg-primary text-white">
            <h4>Video Tata Tertib</h4>
        </div>

        <div class="card-body">

            <!-- GANTI LINK VIDEO DI BAWAH DENGAN VIDEO AI ANDA -->

            <div class="ratio ratio-16x9">

                <iframe
                    src="https://www.youtube.com/embed/dQw4w9WgXcQ"
                    title="Video Tata Tertib"
                    allowfullscreen>
                </iframe>

            </div>

        </div>

    </div>

    <!-- TATA TERTIB -->

    <div class="card card-box">

        <div class="card-header bg-success text-white">
            <h4>Tata Tertib Peserta</h4>
        </div>

        <div class="card-body">

            <ol class="fs-5">

                <li>
                    Peserta wajib hadir paling lambat
                    <b>15 menit sebelum ujian dimulai.</b>
                </li>

                <li>
                    Peserta wajib mengisi daftar hadir sebelum ujian.
                </li>

                <li>
                    Peserta wajib menempati tempat duduk sesuai nomor peserta.
                </li>

                <li>
                    Peserta dilarang membawa atau menggunakan:
                    <ul>
                        <li>Buku atau catatan.</li>
                        <li>Kalkulator.</li>
                        <li>Telepon genggam (HP).</li>
                        <li>Smartwatch atau perangkat elektronik lainnya.</li>
                    </ul>
                </li>

                <li>
                    Peserta dilarang berbicara atau bekerja sama
                    dengan peserta lain selama ujian berlangsung.
                </li>

                <li>
                    Peserta dilarang mengambil tangkapan layar
                    (screenshot), memfoto, atau menggandakan soal ujian.
                </li>

                <li>
                    Peserta wajib mengikuti seluruh jadwal dan instruksi panitia.
                </li>

                <li>
                    Peserta yang melanggar tata tertib dapat
                    dinyatakan gugur atau didiskualifikasi.
                </li>

            </ol>

        </div>

    </div>

    <div class="mt-4 mb-5">

        <a href="<?= base_url('dashboard') ?>"
           class="btn btn-primary">

            Kembali ke Dashboard

        </a>

    </div>

</div>

</body>
</html>