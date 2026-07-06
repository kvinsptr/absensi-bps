<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login | BPS System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#f5f7fb;
    height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    font-family:Arial, sans-serif;
}

/* CARD */
.login-card{
    width:950px;
    border:none;
    border-radius:18px;
    overflow:hidden;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

/* LEFT */
.login-left{
    background:linear-gradient(135deg,#0d6efd,#003b8e);
    color:white;
    padding:50px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.login-left h2{
    font-weight:bold;
}

/* RIGHT */
.login-right{
    padding:50px;
    background:#fff;
}

.input-group-text{
    background:#f1f3f6;
    border:none;
}

.form-control{
    border-left:none;
    background:#f8f9fa;
}

.btn-login{
    background:#0d6efd;
    color:#fff;
    border:none;
    padding:12px;
    border-radius:10px;
    font-weight:bold;
}

.btn-login:hover{
    background:#003b8e;
}

.small-text{
    font-size:13px;
    color:#666;
}

a{
    text-decoration:none;
}

</style>

</head>
<body>

<div class="card login-card">

    <div class="row g-0">

        <!-- LEFT SIDE -->
        <div class="col-md-6 login-left">

            <h2>BPS SYSTEM</h2>
            <p>Sistem Absensi & Ujian Kompetensi Pegawai</p>

            <hr style="opacity:.3">

            <small>
                Badan Pusat Statistik (BPS)<br>
                Republik Indonesia
            </small>

        </div>

        <!-- RIGHT SIDE -->
        <div class="col-md-6 login-right">

            <h4 class="mb-3">
                <i class="fa fa-lock text-primary"></i>
                Login Akun
            </h4>

            <p class="small-text">Silakan masuk menggunakan akun resmi Anda</p>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('auth/proses') ?>" method="post">

                <!-- USERNAME -->
                <div class="mb-3">
                    <label>Username / Email</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa fa-user"></i>
                        </span>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                </div>

                <!-- PASSWORD -->
                <div class="mb-3">
                    <label>Password</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fa fa-key"></i>
                        </span>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>

                <button class="btn-login w-100">
                    LOGIN
                </button>

                <hr>

                <p class="text-center small-text">
                    Belum punya akun?
                    <a href="<?= base_url('register') ?>" class="text-primary">
                        Daftar
                    </a>
                </p>

            </form>

        </div>

    </div>

</div>

</body>
</html>