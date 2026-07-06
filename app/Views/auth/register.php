<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Register | BPS System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fb;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
}

.card{
    width:800px;
    border:none;
    border-radius:18px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.header{
    background:#0d6efd;
    color:white;
    padding:20px;
    border-radius:18px 18px 0 0;
}

.btn-primary{
    background:#0d6efd;
    border:none;
}

</style>

</head>
<body>

<div class="card">

    <div class="header">
        <h4><i class="fa fa-user-plus"></i> Register Akun BPS</h4>
    </div>

    <div class="p-4">

        <form action="<?= base_url('auth/store') ?>" method="post">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <option value="user">User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

            </div>

            <button class="btn btn-primary w-100">
                Daftar
            </button>

            <p class="text-center mt-3">
                Sudah punya akun?
                <a href="<?= base_url('login') ?>">Login</a>
            </p>

        </form>

    </div>

</div>

</body>
</html>