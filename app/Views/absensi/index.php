<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Absensi Pegawai BPS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

    <style>

        body{
            background:#f4f6f9;
        }

        .card{
            border:none;
            border-radius:20px;
            box-shadow:0 5px 20px rgba(0,0,0,.1);
        }

        .card-header{
            border-radius:20px 20px 0 0 !important;
        }

        canvas{
            width:100%;
            height:200px;
            border:2px dashed #ccc;
            border-radius:10px;
            background:#fff;
        }

    </style>

</head>
<body>

<div class="container mt-5 mb-5">

    <a href="<?= base_url('pegawai/dashboard') ?>"
       class="btn btn-secondary mb-3">
        ← Kembali ke Dashboard
    </a>

    <div class="card">

        <div class="card-header bg-primary text-white">

            <h3>Form Absensi Pegawai BPS</h3>

        </div>

        <div class="card-body">

            <?php if(session()->getFlashdata('success')) : ?>

                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>

            <?php endif; ?>

            <form action="<?= base_url('absensi/simpan') ?>"
                  method="post">

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nama Pegawai
                        </label>

                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="<?= session()->get('nama') ?>"
                               readonly>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            NIP
                        </label>

                        <input type="text"
                               name="nip"
                               class="form-control"
                               placeholder="Masukkan NIP"
                               required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Jabatan
                        </label>

                        <input type="text"
                               name="jabatan"
                               class="form-control"
                               placeholder="Contoh: Statistisi Ahli Pertama"
                               required>

                    </div>

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Divisi / Unit Kerja
                        </label>

                        <input type="text"
                               name="divisi"
                               class="form-control"
                               placeholder="Contoh: BPS Kabupaten Kuningan"
                               required>

                    </div>

                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Keterangan
                        </label>

                        <textarea name="keterangan"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Keterangan tambahan"></textarea>

                    </div>

                </div>


                <hr>

                <h5>Tanda Tangan Pegawai</h5>

                <p class="text-muted">
                    Silakan tanda tangan pada kolom berikut.
                </p>

                <canvas id="signature-pad"></canvas>

                <button type="button"
                        id="clear"
                        class="btn btn-danger mt-3">
                    Hapus Tanda Tangan
                </button>

                <input type="hidden"
                       name="tanda_tangan"
                       id="tanda_tangan">


                <hr>

                <button type="submit"
                        class="btn btn-success w-100">

                    Simpan Absensi

                </button>

            </form>

        </div>

    </div>

</div>


<script>

const canvas = document.getElementById('signature-pad');

const signaturePad = new SignaturePad(canvas);

function resizeCanvas() {

    const ratio = Math.max(window.devicePixelRatio || 1, 1);

    canvas.width = canvas.offsetWidth * ratio;
    canvas.height = 200 * ratio;

    canvas.getContext("2d").scale(ratio, ratio);

    signaturePad.clear();
}

window.addEventListener("resize", resizeCanvas);

resizeCanvas();

document.getElementById('clear').addEventListener('click', function () {

    signaturePad.clear();

});

document.querySelector('form').addEventListener('submit', function(e){

    if(signaturePad.isEmpty()){

        alert('Silakan isi tanda tangan terlebih dahulu');

        e.preventDefault();

        return false;
    }

    document.getElementById('tanda_tangan').value =
        signaturePad.toDataURL();

});

</script>

</body>
</html>