<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Transaksi - Wishy Washy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { min-height: 100vh; background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #212529; color: white; }
        .sidebar .nav-link { color: rgba(255,255,255, .7); padding: 12px 20px; }
        .sidebar .nav-link:hover { color: #fff; background-color: #343a40; }
        .sidebar .nav-link.active { color: #fff; font-weight: 500; background-color: #0d6efd; }
        .sidebar .nav-link i { width: 20px; text-align: center; margin-right: 10px; }
        .content-wrapper { padding: 20px; }
        @media print {
            .sidebar, .no-print { display: none !important; }
            .content-wrapper { margin-left: 0 !important; width: 100% !important; }
            .card { border: none !important; shadow: none !important; }
        }
    </style>
</head>
<body>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse p-0">
                <div class="d-flex flex-column position-sticky pt-3 h-100">
                    <a href="<?= site_url('dashboard') ?>" class="d-flex align-items-center justify-content-center mb-3 text-white text-decoration-none">
                        <span class="fs-4">Wishy Washy</span>
                    </a>
                    <hr class="text-secondary mt-0">
                    <ul class="nav flex-column mb-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('dashboard') ?>">
                                <i class="bi bi-speedometer2"></i> Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?= site_url('transaksi') ?>">
                                <i class="bi bi-cash-coin"></i> Transaction
                            </a>
                        </li>
                        <?php if ($role === 'owner'): ?>
                            <li class="nav-item mt-2">
                                <h6 class="sidebar-heading d-flex justify-content-between align-items-center px-3 mt-2 mb-1 text-muted text-uppercase">
                                    <span>Management</span>
                                </h6>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= site_url('owner/layanan') ?>">
                                    <i class="bi bi-card-checklist"></i> Services
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= site_url('owner/members') ?>">
                                    <i class="bi bi-person-badge"></i> Members
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= site_url('owner/users') ?>">
                                    <i class="bi bi-people"></i> Staff
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= site_url('owner/inventory') ?>">
                                    <i class="bi bi-box-seam"></i> Inventory
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="<?= site_url('owner/laporan') ?>">
                                    <i class="bi bi-file-earmark-bar-graph"></i> Report
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 content-wrapper">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Laporan Transaksi</h1>
                    <div class="btn-toolbar mb-2 mb-md-0 no-print">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
                            <i class="bi bi-printer"></i> Cetak / PDF
                        </button>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="card shadow-sm mb-4 no-print">
                    <div class="card-body">
                        <form action="" method="get" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">Dari Tanggal</label>
                                <input type="date" name="start_date" class="form-control" value="<?= esc($_GET['start_date'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Sampai Tanggal</label>
                                <input type="date" name="end_date" class="form-control" value="<?= esc($_GET['end_date'] ?? '') ?>">
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-filter"></i> Filter Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Report Table -->
                <div class="card shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Pelanggan</th>
                                        <th>Plat Nomor</th>
                                        <th>Total Bayar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $grandTotal = 0;
                                    if (!empty($transaksi)): 
                                        foreach ($transaksi as $trx): 
                                            $grandTotal += $trx['harga'];
                                    ?>
                                        <tr>
                                            <td><?= date('d/m/Y', strtotime($trx['tanggal'])) ?></td>
                                            <td><?= esc($trx['nama_pelanggan']) ?></td>
                                            <td><span class="badge bg-secondary"><?= esc($trx['plat_nomor']) ?></span></td>
                                            <td>Rp <?= number_format($trx['harga'], 0, ',', '.') ?></td>
                                        </tr>
                                    <?php 
                                        endforeach; 
                                    else: 
                                    ?>
                                        <tr>
                                            <td colspan="4" class="text-center text-muted py-4">Tidak ada data transaksi pada periode ini.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                                <tfoot class="table-dark">
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Total Pendapatan:</td>
                                        <td class="fw-bold">Rp <?= number_format($grandTotal, 0, ',', '.') ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>