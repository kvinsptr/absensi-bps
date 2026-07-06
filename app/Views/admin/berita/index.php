<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kelola Berita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
}

.card-box{
    background:#fff;
    border-radius:20px;
    padding:30px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
}

.table thead{
    background:linear-gradient(135deg,#174ea6,#0d6efd);
    color:white;
}

.table tbody tr:hover{
    background:#f8f9fa;
}

.btn{
    border-radius:10px;
}

.page-title{
    font-weight:700;
}

.search-box{
    max-width:300px;
}

</style>

</head>
<body>

<div class="container mt-5">

    <!-- HEADER -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="page-title">
                <i class="fa-solid fa-newspaper text-primary"></i>
                Kelola Berita
            </h2>

            <p class="text-muted">
                Kelola informasi dan pengumuman BPS
            </p>

        </div>

        <div>

            <a href="<?= base_url('admin/dashboard') ?>"
               class="btn btn-secondary">

                <i class="fa fa-arrow-left"></i>
                Dashboard

            </a>

            <a href="<?= base_url('admin/berita/create') ?>"
               class="btn btn-primary">

                <i class="fa fa-plus"></i>
                Tambah Berita

            </a>

        </div>

    </div>


    <div class="card-box">

        <!-- SEARCH -->
        <div class="row mb-4">

            <div class="col-md-4">

                <input type="text"
                       id="search"
                       class="form-control search-box"
                       placeholder="Cari berita...">

            </div>

        </div>


        <!-- TABEL -->
        <div class="table-responsive">

            <table class="table table-bordered align-middle"
                   id="tableBerita">

                <thead>

                    <tr>

                        <th width="80">No</th>
                        <th>Judul</th>
                        <th>Isi Berita</th>
                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                <?php if(!empty($berita)): ?>

                    <?php $no=1; ?>

                    <?php foreach($berita as $b): ?>

                    <tr>

                        <td><?= $no++ ?></td>

                        <td>

                            <strong>
                                <?= $b['judul'] ?>
                            </strong>

                        </td>

                        <td>

                            <?= substr(strip_tags($b['isi']),0,100) ?>

                            <?= strlen($b['isi']) > 100 ? '...' : '' ?>

                        </td>

                        <td>

                            <a href="<?= base_url('admin/berita/edit/'.$b['id']) ?>"
                               class="btn btn-warning btn-sm">

                                <i class="fa fa-edit"></i>
                                Edit

                            </a>

                            <a href="<?= base_url('admin/berita/delete/'.$b['id']) ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus berita ini?')">

                                <i class="fa fa-trash"></i>
                                Hapus

                            </a>

                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="4" class="text-center">

                            Belum ada data berita

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>


<script>

document.getElementById('search').addEventListener('keyup', function(){

    let value = this.value.toLowerCase();

    let rows = document.querySelectorAll('#tableBerita tbody tr');

    rows.forEach(function(row){

        row.style.display =
            row.innerText.toLowerCase().includes(value)
            ? ''
            : 'none';

    });

});

</script>

</body>
</html>