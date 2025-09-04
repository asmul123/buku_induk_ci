<!DOCTYPE html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= $judul ?></title>
    <!-- Favicon icon -->
    <link rel="icon" type="image/png" sizes="16x16" href="public/images/favicon.png">
    <link href="public/css/style.css" rel="stylesheet">

</head>

<body class="h-100">
    <div class="authincation h-100">
        <div class="container-fluid h-100">
            <div class="row justify-content-center h-100 align-items-center">
                <div class="col-md-5">
                    <div class="authincation-content">
                        <div class="row no-gutters">
                            <div class="col-xl-12">
                                <div class="auth-form">
                                    <h4 class="text-center mb-4">Daftar Akun</h4>
                                    <form method="post" action="<?= base_url('registrasi'); ?>">
                                        <div class="form-group">
                                            <label><strong>Nama Lengkap</strong></label>
                                            <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" value="<?= set_value('name'); ?>" autofocus>
                                            <small class="text-danger"><?= form_error('name'); ?></small>
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Email</strong></label>
                                            <input type="email" name="email" class="form-control" placeholder="hello@example.com" value="<?= set_value('email'); ?>">
                                            <small class="text-danger"><?= form_error('email'); ?></small>
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Kata Sandi</strong></label>
                                            <input type="password" name="password" class="form-control" placeholder="Kata Sandi">
                                            <small class=" text-danger"><?= form_error('password'); ?></small>
                                        </div>
                                        <div class="form-group">
                                            <label><strong>Ulangi Kata Sandi</strong></label>
                                            <input type="password" name="password2" class="form-control" placeholder="Ulangi Kata Sandi">
                                            <small class=" text-danger"><?= form_error('password2'); ?></small>
                                        </div>
                                        <div class="text-center mt-4">
                                            <button type="submit" class="btn btn-primary btn-block">Daftar</button>
                                        </div>
                                    </form>
                                    <div class="new-account mt-3">
                                        <p>sudah punya akun? <a class="text-primary" href="login">Login</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="public/vendor/global/global.min.js"></script>
    <script src="public/js/quixnav-init.js"></script>
    <!--endRemoveIf(production)-->
</body>

</html>