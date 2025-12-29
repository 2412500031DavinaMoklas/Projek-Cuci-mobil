<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Wishy Washy</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- Navbar Mobile -->
<nav class="navbar navbar-dark bg-dark d-md-none px-3">
    <span class="navbar-brand">Wishy Washy</span>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
        <span class="navbar-toggler-icon"></span>
    </button>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-dark text-white collapse p-0">
            <div class="d-flex flex-column vh-100">

                <div class="text-center py-3 border-bottom border-secondary">
                    <h5 class="mb-0">Wishy Washy</h5>
                </div>

                <ul class="nav nav-pills flex-column mb-auto px-2 mt-3">
                    <li class="nav-item">
                        <a href="<?= site_url('dashboard') ?>" class="nav-link active">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('transaksi') ?>" class="nav-link text-white-50">
                            <i class="bi bi-cash-coin me-2"></i> Transaksi
                        </a>
                    </li>

                    <?php if ($role === 'owner'): ?>
                        <li class="nav-item mt-3 text-uppercase small text-secondary px-2">Management</li>
                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="<?= site_url('owner/layanan') ?>">
                                <i class="bi bi-card-checklist me-2"></i> Layanan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="<?= site_url('owner/members') ?>">
                                <i class="bi bi-person-badge me-2"></i> Member
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="<?= site_url('owner/users') ?>">
                                <i class="bi bi-people me-2"></i> User
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="<?= site_url('owner/inventory') ?>">
                                <i class="bi bi-box-seam me-2"></i> Inventory
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="<?= site_url('owner/laporan') ?>">
                                <i class="bi bi-bar-chart me-2"></i> Laporan
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>

                <div class="dropdown p-3 border-top border-secondary">
                    <a class="text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-2"></i><?= esc($username) ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark">
                        <li><span class="dropdown-item-text"><?= ucfirst($role) ?></span></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?= site_url('logout') ?>">Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- CONTENT -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Dashboard</h2>
                <span class="text-muted">
                    Halo, <strong><?= esc($username) ?></strong> (<?= ucfirst($role) ?>)
                </span>
            </div>

            <!-- KPI -->
            <div class="row g-3 mb-4">
                <?php if ($role === 'owner'): ?>
                    <div class="col-md-3">
                        <div class="card text-white bg-success h-100">
                            <div class="card-body d-flex justify-content-between">
                                <div>
                                    <small>Total Pendapatan</small>
                                    <h5>Rp <?= number_format($stats['total_pendapatan'],0,',','.') ?></h5>
                                </div>
                                <i class="bi bi-cash-stack fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-info h-100">
                            <div class="card-body d-flex justify-content-between">
                                <div>
                                    <small>Total Transaksi</small>
                                    <h5><?= $stats['total_transaksi'] ?></h5>
                                </div>
                                <i class="bi bi-receipt fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card bg-warning h-100">
                            <div class="card-body d-flex justify-content-between">
                                <div>
                                    <small>Bulan Ini</small>
                                    <h5>Rp <?= number_format($stats['pendapatan_bulan_ini'],0,',','.') ?></h5>
                                </div>
                                <i class="bi bi-graph-up fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card text-white bg-primary h-100">
                            <div class="card-body d-flex justify-content-between">
                                <div>
                                    <small>Member Baru</small>
                                    <h5><?= $stats['new_members'] ?></h5>
                                </div>
                                <i class="bi bi-person-plus fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- CHART -->
            <div class="row g-3 mb-4">
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="card-header bg-white fw-semibold">
                            Pendapatan 7 Hari
                            <div class="small text-muted">Berdasarkan transaksi aktual</div>
                        </div>
                        <div class="card-body">
                            <canvas id="revenueChart"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header bg-white fw-semibold">
                            Layanan Terlaris
                        </div>
                        <div class="card-body">
                            <canvas id="serviceChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TABLE + INVENTORY -->
            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="card">
                        <div class="card-header bg-white fw-semibold">Recent Transactions</div>
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Plat</th>
                                        <th>Member</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php if ($recent_transactions): ?>
                                    <?php foreach ($recent_transactions as $trx): ?>
                                        <tr>
                                            <td><?= esc($trx['created_at']) ?></td>
                                            <td><?= esc($trx['plat_nomor']) ?></td>
                                            <td><?= esc($trx['member_name'] ?? 'Guest') ?></td>
                                            <td>Rp <?= number_format($trx['harga'],0,',','.') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">
                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                            Belum ada transaksi
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card">
                        <div class="card-header bg-white fw-semibold">Inventory Overview</div>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($inventory_summary as $item): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?= esc($item['name']) ?>
                                    <span class="badge <?= $item['stock'] <= $item['threshold'] ? 'bg-danger' : 'bg-success' ?>">
                                        <?= esc($item['stock']) ?>
                                    </span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const chartTanggal = <?= json_encode($chartTanggal) ?>;
const chartTotal   = <?= json_encode($chartTotal) ?>;
const chartLayanan = <?= json_encode($chartLayanan) ?>;
const chartJumlah  = <?= json_encode($chartJumlah) ?>;

new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: chartTanggal,
        datasets: [{
            data: chartTotal,
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13,110,253,.15)',
            fill: true,
            tension: .4
        }]
    },
    options: {
        plugins: { legend: { display: false } }
    }
});

new Chart(document.getElementById('serviceChart'), {
    type: 'doughnut',
    data: {
        labels: chartLayanan,
        datasets: [{ data: chartJumlah }]
    }
});
</script>

</body>
</html>
