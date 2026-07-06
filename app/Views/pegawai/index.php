<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Absensi Pegawai BPS</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{
            background: linear-gradient(135deg,#e3f2fd,#f4f6f9);
            min-height:100vh;
        }

        .card{
            border:none;
            border-radius:25px;
            overflow:hidden;
            box-shadow:0 10px 30px rgba(0,0,0,.1);
        }

        .card-header{
            background:linear-gradient(135deg,#1565c0,#42a5f5);
            color:white;
            padding:25px;
        }

        .card-header h3{
            margin:0;
            font-weight:600;
        }

        .form-label{
            font-weight:600;
        }

        .form-control{
            border-radius:12px;
            padding:12px;
            border:1px solid #ddd;
        }

        .form-control:focus{
            box-shadow:none;
            border-color:#1976d2;
        }

        canvas{
            width:100%;
            height:220px;
            border:2px dashed #bdbdbd;
            border-radius:15px;
            background:#fff;
        }

        .btn{
            border-radius:12px;
            padding:10px 20px;
            font-weight:600;
        }

        .btn-success{
            background:linear-gradient(135deg,#28a745,#4caf50);
            border:none;
        }

        .btn-success:hover{
            transform:translateY(-2px);
            transition:.3s;
        }

        .btn-secondary{
            border-radius:12px;
        }

        .info-box{
            background:#f8f9fa;
            border-radius:15px;
            padding:15px;
            margin-bottom:20px;
            border-left:5px solid #1976d2;
        }

    </style>

</head>
<body>

<div class="container py-5">

    <a href="<?= base_url('pegawai/dashboard') ?>"
       class="btn btn-secondary mb-4">

       <i class="fa fa-arrow-left"></i>
       Kembali ke Dashboard

    </a>

    <div class="card">

        <div class="card-header">

            <h3>
                <i class="fa fa-calendar-check"></i>
                Form Absensi Pegawai BPS
            </h3>

        </div>

        <div class="card-body p-4">

            <?php if(session()->getFlashdata('success')) : ?>

                <div class="alert alert-success">

                    <?= session()->getFlashdata('success') ?>

                </div>

            <?php endif; ?>


            <div class="info-box">

                <strong>Nama Pegawai :</strong>
                <?= session()->get('nama'); ?>

            </div>


            <form action="<?= base_url('absensi/simpan') ?>"
                  method="post">

                <?= csrf_field() ?>

                <div class="row">

                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Nama Pegawai
                        </label>

                        <input type="text"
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
                               placeholder="Contoh : Statistisi Ahli Pertama"
                               required>

                    </div>


                    <div class="col-md-6 mb-3">

                        <label class="form-label">
                            Divisi / Unit Kerja
                        </label>

                        <input type="text"
                               name="divisi"
                               class="form-control"
                               placeholder="Contoh : BPS Kabupaten Kuningan"
                               required>

                    </div>


                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Keterangan
                        </label>

                        <textarea name="keterangan"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Masukkan keterangan jika ada"></textarea>

                    </div>

                </div>


                <hr>

                <h5 class="mb-3">
                    <i class="fa fa-signature"></i>
                    Tanda Tangan Pegawai
                </h5>

                <canvas id="signature-pad"></canvas>

                <button type="button"
                        id="clear"
                        class="btn btn-danger mt-3">

                    <i class="fa fa-trash"></i>
                    Hapus Tanda Tangan

                </button>


                <input type="hidden"
                       name="tanda_tangan"
                       id="tanda_tangan">


                <hr>

                <button type="submit"
                        class="btn btn-success w-100">

                    <i class="fa fa-save"></i>
                    Simpan Absensi

                </button>

            </form>

        </div>

    </div>

</div>


<script>

const canvas = document.getElementById('signature-pad');

const signaturePad = new SignaturePad(canvas);

function resizeCanvas(){

    const ratio = Math.max(window.devicePixelRatio || 1,1);

    canvas.width = canvas.offsetWidth * ratio;
    canvas.height = 220 * ratio;

    canvas.getContext("2d").scale(ratio,ratio);

    signaturePad.clear();
}

window.addEventListener('resize', resizeCanvas);

resizeCanvas();


document.getElementById('clear').addEventListener('click', function(){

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
```
