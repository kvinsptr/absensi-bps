<!DOCTYPE html>
<html>
<head>
    <title>Tambah Berita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-4">

    <div class="card shadow">

        <div class="card-body">

            <h3>Tambah Berita</h3>

            <form action="<?= base_url('admin/berita/simpan') ?>" method="post">

                <div class="mb-3">
                    <label>Judul</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Isi Berita</label>
                    <textarea name="isi" class="form-control" rows="5" required></textarea>
                </div>

                <button class="btn btn-primary">Simpan</button>

                <a href="<?= base_url('admin/berita') ?>" class="btn btn-secondary">Kembali</a>

            </form>

        </div>

    </div>

</div>

</body>
</html>