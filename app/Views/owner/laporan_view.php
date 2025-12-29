<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi | Wishy Washy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background-color: #f8f9fa; }

        @media print {
            .sidebar,
            nav,
            .no-print {
                display: none !important;
            }

            main {
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
</head>

<body class="bg-light">

<!-- MOBILE NAV -->
<nav class="navbar navbar-dark bg-dark d-md-none px-3">
    <span class="navbar-brand">Wishy Washy</span>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
        <span class="navbar-toggler-icon"></span>
    </button>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR (SAMA DENGAN STAFF) -->
        <aside id="sidebarMenu" class="col-md-3 col-lg-2 bg-dark text-white collapse d-md-block p-0 sidebar">
            <div class="d-flex flex-column vh-100">

                <div class="p-3 border-bottom border-secondary text-center">
                    <h5 class="mb-0">Wishy Washy</h5>
                    <small>Car Wash System</small>
                </div>

                <ul class="nav nav-pills flex-column px-2 mt-3 gap-1">
                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="<?= site_url('dashboard') ?>">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="<?= site_url('transaksi') ?>">
                            <i class="bi bi-cart me-2"></i> Transactions
                        </a>
                    </li>

                    <li class="nav-item text-uppercase small text-secondary px-2 mt-3">
                        Management
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="<?= site_url('owner/layanan') ?>">
                            <i class="bi bi-droplet me-2"></i> Services
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="<?= site_url('owner/members') ?>">
                            <i class="bi bi-people me-2"></i> Members
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="<?= site_url('owner/users') ?>">
                            <i class="bi bi-person-badge me-2"></i> Staff
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white-50" href="<?= site_url('owner/inventory') ?>">
                            <i class="bi bi-box me-2"></i> Inventory
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="<?= site_url('owner/laporan') ?>">
                            <i class="bi bi-bar-chart me-2"></i> Reports
                        </a>
                    </li>
                </ul>

                <div class="mt-auto p-3 border-top border-secondary">
                    <div class="dropdown">
                        <a class="text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-2"></i><?= esc($username) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><span class="dropdown-item-text"><?= ucfirst($role) ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= site_url('logout') ?>">Sign Out</a></li>
                        </ul>
                    </div>
                </div>

            </div>
        </aside>

        <!-- MAIN -->
        <main class="col-md-9 col-lg-10 px-md-4 py-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-semibold mb-0">Laporan Transaksi</h3>
                <button class="btn btn-outline-secondary no-print" onclick="window.print()">
                    <i class="bi bi-printer"></i> Cetak / PDF
                </button>
            </div>

            <!-- FILTER -->
            <div class="card mb-4 no-print">
                <div class="card-body">
                    <form method="get" class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Dari Tanggal</label>
                            <input type="date" name="start_date" class="form-control"
                                   value="<?= esc($_GET['start_date'] ?? '') ?>">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Sampai Tanggal</label>
                            <input type="date" name="end_date" class="form-control"
                                   value="<?= esc($_GET['end_date'] ?? '') ?>">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-primary w-100">
                                <i class="bi bi-filter"></i> Filter
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- TABLE -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Nama Layanan</th>
                                <th class="text-end">Total Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php $grandTotal = 0; ?>

                        <?php if (!empty($transaksi)): ?>
                            <?php foreach ($transaksi as $trx): ?>

                                <?php
                                    $totalBayar    = $trx['total_bayar'] ?? 0;
                                    $namaPelanggan = !empty($trx['nama_pelanggan']) ? $trx['nama_pelanggan'] : 'Guest';
                                    $namaLayanan   = $trx['nama_layanan'] ?? '-';

                                    $grandTotal += $totalBayar;
                                ?>

                                <tr>
                                    <td><?= date('d/m/Y ', strtotime($trx['created_at'])) ?></td>
                                    <td><?= esc($namaPelanggan) ?></td>
                                    <td><?= esc($namaLayanan) ?></td>
                                    <td class="text-end fw-semibold">
                                        Rp <?= number_format($totalBayar, 0, ',', '.') ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Tidak ada data transaksi
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>


                        <tfoot class="table-dark">
                        <tr>
                            <td colspan="3" class="text-end fw-bold">Total Pendapatan</td>
                            <td class="text-end fw-bold">
                                Rp <?= number_format($grandTotal, 0, ',', '.') ?>
                            </td>
                        </tr>
                        </tfoot>

                    </table>
                </div>
            </div>

        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
