<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Tata Tertib Ujian BPS</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
}

.card-custom{
    border:none;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
}

.card-header{
    border-radius:20px 20px 0 0 !important;
}

.rule-box{
    background:#ffffff;
    border-left:6px solid #0d6efd;
    padding:18px;
    border-radius:12px;
    margin-bottom:12px;
    box-shadow:0 3px 10px rgba(0,0,0,.05);
    transition:0.3s;
}

.rule-box:hover{
    transform:translateX(5px);
    box-shadow:0 8px 20px rgba(0,0,0,.08);
}

.btn-lanjut{
    pointer-events:none;
    opacity:.5;
}

</style>

</head>
<body>

<div class="container mt-5 mb-5">

    <!-- BACK -->
    <a href="<?= base_url('pegawai/dashboard') ?>"
       class="btn btn-secondary mb-3">

        <i class="fa fa-arrow-left"></i>
        Kembali ke Dashboard

    </a>

    <div class="card card-custom">

        <!-- HEADER -->
        <div class="card-header bg-primary text-white p-4">

            <h3>
                <i class="fa fa-book"></i>
                Tata Tertib Ujian Kompetensi BPS
            </h3>

        </div>

        <div class="card-body p-4">

            <!-- VIDEO -->
            <h4 class="mb-3">
                <i class="fa fa-video"></i>
                Video Pembacaan Tata Tertib
            </h4>

            <div class="ratio ratio-16x9 mb-4">

                <iframe
                    src="https://www.youtube.com/embed/VIDEO_ID"
                    title="Video Tata Tertib"
                    allowfullscreen>
                </iframe>

            </div>

            <hr>

            <!-- TATA TERTIB -->
            <h4 class="mb-4">
                <i class="fa fa-gavel"></i>
                Tata Tertib Pelaksanaan Ujian
            </h4>

            <div class="rule-box">
                <strong>1.</strong> Peserta wajib hadir paling lambat 30 menit sebelum ujian dimulai dan melakukan registrasi.
            </div>

            <div class="rule-box">
                <strong>2.</strong> Peserta wajib melakukan absensi sebelum mengikuti ujian.
            </div>

            <div class="rule-box">
                <strong>3.</strong> Peserta wajib mengenakan pakaian rapi dan sopan sesuai ketentuan BPS.
            </div>

            <div class="rule-box">
                <strong>4.</strong> Peserta wajib menyiapkan perangkat dan koneksi internet yang stabil.
            </div>

            <div class="rule-box">
                <strong>5.</strong> Peserta hanya boleh membuka aplikasi ujian selama pelaksanaan.
            </div>

            <div class="rule-box">
                <strong>6.</strong> Dilarang menggunakan HP, catatan, atau bantuan pihak lain.
            </div>

            <div class="rule-box">
                <strong>7.</strong> Peserta wajib menjaga ketertiban selama ujian berlangsung.
            </div>

            <div class="rule-box">
                <strong>8.</strong> Segala bentuk kecurangan akan dikenakan sanksi tegas.
            </div>

            <div class="rule-box">
                <strong>9.</strong> Peserta tidak boleh meninggalkan ruang ujian tanpa izin.
            </div>

            <div class="rule-box">
                <strong>10.</strong> Gangguan teknis wajib segera dilaporkan ke panitia.
            </div>

            <div class="rule-box">
                <strong>11.</strong> Peserta wajib mengikuti seluruh arahan pengawas.
            </div>

            <div class="rule-box">
                <strong>12.</strong> Semua keputusan panitia bersifat mutlak.
            </div>

            <hr>

            <!-- CHECKBOX -->
            <div class="form-check mt-4">

                <input class="form-check-input" type="checkbox" id="setuju">

                <label class="form-check-label">
                    Saya telah membaca dan menyetujui seluruh tata tertib ujian.
                </label>

            </div>

            <!-- BUTTON -->
            <div class="mt-4">

                <a href="<?= base_url('absensi') ?>"
                   id="btnLanjut"
                   class="btn btn-success btn-lg btn-lanjut">

                    <i class="fa fa-check"></i>
                    Lanjut ke Absensi

                </a>

            </div>

        </div>

    </div>

</div>

<script>

document.getElementById('setuju').addEventListener('change', function(){

    let btn = document.getElementById('btnLanjut');

    if(this.checked){
        btn.style.pointerEvents = 'auto';
        btn.style.opacity = '1';
    } else {
        btn.style.pointerEvents = 'none';
        btn.style.opacity = '.5';
    }

});

</script>

</body>
</html>