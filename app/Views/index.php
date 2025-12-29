<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wishy Washy | Car Wash System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light d-flex align-items-center min-vh-100">

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-body text-center p-5">

                    <div class="mb-4 text-primary">
                        <i class="bi bi-car-front-fill fs-1"></i>
                    </div>

                    <h1 class="fw-bold mb-3">Wishy Washy</h1>

                    <p class="text-muted mb-4">
                        Sistem Manajemen Cuci Mobil Profesional untuk mengelola
                        transaksi, layanan, member, dan laporan secara efisien.
                    </p>

                    <a href="<?= site_url('login') ?>" class="btn btn-primary btn-lg px-4">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Login ke Sistem
                    </a>

                </div>
            </div>

            <p class="text-center text-muted mt-4 small">
                © <?= date('Y') ?> Wishy Washy Car Wash System
            </p>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
