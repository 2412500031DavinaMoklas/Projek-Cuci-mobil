<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projek Cuci Mobil - Home</title>
    <link rel="stylesheet" href="<?= base_url('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('css/w3.css') ?>">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12 text-center">
                <h1 class="display-4">Selamat Datang di Projek Cuci Mobil</h1>
                <p class="lead">Sistem Manajemen Cuci Mobil Terintegrasi</p>
                <hr class="my-4">
                <p>Kelola pelanggan, layanan cuci mobil, dan transaksi dengan mudah.</p>
                <a class="btn btn-primary btn-lg" href="<?= site_url('login') ?>" role="button">Login</a>
                <a class="btn btn-outline-primary btn-lg" href="<?= site_url('dashboard') ?>" role="button">Dashboard</a>
            </div>
        </div>
    </div>

    <script src="<?= base_url('js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
