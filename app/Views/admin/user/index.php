<!DOCTYPE html>
<html>
<head>
    <title>Kelola User</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<style>

body{
    background:#f4f6f9;
}

.sidebar{
    position:fixed;
    width:250px;
    height:100%;
    background:#0d47a1;
    padding:20px;
}

.sidebar h2{
    color:white;
    margin-bottom:40px;
}

.sidebar a{
    display:block;
    color:white;
    padding:15px;
    text-decoration:none;
    border-radius:10px;
    margin-bottom:10px;
}

.sidebar a:hover{
    background:rgba(255,255,255,.2);
}

.main{
    margin-left:270px;
    padding:30px;
}

.card-custom{
    border:none;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(0,0,0,.1);
}

</style>

</head>
<body>

<div class="sidebar">

    <h2>BPS ADMIN</h2>

    <a href="<?= base_url('admin') ?>">
        <i class="fa fa-home"></i> Dashboard
    </a>

    <a href="<?= base_url('admin/user') ?>">
        <i class="fa fa-users"></i> Kelola User
    </a>

    <a href="<?= base_url('admin/absensi') ?>">
        <i class="fa fa-calendar-check"></i> Data Absensi
    </a>

    <a href="<?= base_url('admin/berita') ?>">
        <i class="fa fa-newspaper"></i> Kelola Berita
    </a>

    <a href="<?= base_url('logout') ?>">
        <i class="fa fa-sign-out-alt"></i> Logout
    </a>

</div>

<div class="main">

    <div class="card card-custom p-4">

        <div class="d-flex justify-content-between mb-3">

            <h3>
                <i class="fa fa-users"></i>
                Kelola User
            </h3>

            <a href="<?= base_url('admin/user/create') ?>"
            class="btn btn-primary">

                <i class="fa fa-plus"></i>
                Tambah User

            </a>

        </div>

        <?php if(session()->getFlashdata('success')): ?>

            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>

        <?php endif; ?>

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th width="180">Aksi</th>
                </tr>

            </thead>

            <tbody>

            <?php $no=1; foreach($users as $u): ?>

                <tr>

                    <td><?= $no++ ?></td>

                    <td><?= $u['nama'] ?></td>

                    <td><?= $u['username'] ?></td>

                    <td>

                        <?php if($u['role']=='admin'): ?>

                            <span class="badge bg-danger">
                                Admin
                            </span>

                        <?php else: ?>

                            <span class="badge bg-success">
                                User
                            </span>

                        <?php endif; ?>

                    </td>

                    <td>

                        <a href="<?= base_url('admin/user/edit/'.$u['id']) ?>"
                        class="btn btn-warning btn-sm">

                            <i class="fa fa-edit"></i>

                        </a>

                        <a href="<?= base_url('admin/user/delete/'.$u['id']) ?>"
                        onclick="return confirm('Hapus user?')"
                        class="btn btn-danger btn-sm">

                            <i class="fa fa-trash"></i>

                        </a>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>