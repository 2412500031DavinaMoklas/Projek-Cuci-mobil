<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Wishy Washy Manager</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body { background:#f6f9fc; }
        .card { border:0; border-radius:18px; }
        .kpi-icon {
            width:52px; height:52px;
            display:flex; align-items:center; justify-content:center;
            border-radius:16px;
        }
        .table th {
            font-size:.75rem;
            text-transform:uppercase;
            color:#6c757d;
        }
        .badge-soft {
            padding:.35rem .7rem;
            border-radius:12px;
            font-size:.7rem;
        }
    </style>
</head>

<body>

<div class="container-fluid">
<div class="row">

<!-- ================= SIDEBAR ================= -->
<aside class="col-md-3 col-lg-2 bg-dark text-white vh-100 p-0">
    <div class="d-flex flex-column h-100">
        <div class="p-4 border-bottom border-secondary text-center">
            <h5 class="mb-0">Wishy Washy</h5>
            <small>Car Wash System</small>
        </div>

        <ul class="nav nav-pills flex-column px-3 mt-3 gap-1">
            <li class="nav-item">
                <a class="nav-link active" href="<?= site_url('dashboard') ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white-50" href="<?= site_url('transaksi') ?>">
                    <i class="bi bi-cart me-2"></i> Transactions
                </a>
            </li>

            <li class="nav-item text-uppercase small text-secondary mt-3">Management</li>
            <li class="nav-item"><a class="nav-link text-white-50" href="<?= site_url('owner/layanan') ?>"><i class="bi bi-droplet me-2"></i> Services</a></li>
            <li class="nav-item"><a class="nav-link text-white-50" href="<?= site_url('owner/members') ?>"><i class="bi bi-people me-2"></i> Members</a></li>
            <li class="nav-item"><a class="nav-link text-white-50" href="<?= site_url('owner/users') ?>"><i class="bi bi-person-badge me-2"></i> Staff</a></li>
            <li class="nav-item"><a class="nav-link text-white-50" href="<?= site_url('owner/inventory') ?>"><i class="bi bi-box me-2"></i> Inventory</a></li>
            <li class="nav-item"><a class="nav-link text-white-50" href="<?= site_url('owner/laporan') ?>"><i class="bi bi-bar-chart me-2"></i> Reports</a></li>
        </ul>

        <div class="mt-auto p-3 border-top border-secondary">
            <small>Logged in as</small><br>
            <strong><?= esc($username) ?></strong>
        </div>
    </div>
</aside>

<!-- ================= MAIN ================= -->
<main class="col-md-9 col-lg-10 px-4 py-4">

<!-- HEADER -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold mb-0">Dashboard</h3>
    <span class="text-muted">Halo, <strong><?= esc($username) ?></strong></span>
</div>

<!-- ================= KPI ================= -->
<div class="row g-4 mb-4">
<?php
$kpis = [
    ['Total Revenue','Rp '.number_format($stats['total_pendapatan'] ?? 0,0,',','.'),'currency-dollar','success'],
    ['Total Transactions',$stats['total_transaksi'] ?? 0,'cart','primary'],
    ['Active Members',$stats['new_members'] ?? 0,'people','info'],
    ['Stock Alerts',$stats['low_stock'] ?? 0,'exclamation-triangle','warning']
];
foreach($kpis as $k):
?>
    <div class="col-md-3">
        <div class="card shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted"><?= $k[0] ?></small>
                    <h4 class="fw-bold mb-0"><?= $k[1] ?></h4>
                </div>
                <div class="kpi-icon bg-<?= $k[3] ?> bg-opacity-10 text-<?= $k[3] ?>">
                    <i class="bi bi-<?= $k[2] ?> fs-4"></i>
                </div>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>

<!-- ================= CHART + INVENTORY ================= -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-graph-up me-1"></i> Revenue Overview
                </h6>
                <canvas id="revenueChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <h6 class="fw-bold mb-0">Inventory Status</h6>
                    <a href="<?= site_url('owner/inventory') ?>" class="small">View All</a>
                </div>

                <?php foreach ($inventory_summary as $i): ?>
                    <?php
                    if ($i['stock'] <= $i['threshold']) { $c='danger'; $t='Critical'; }
                    elseif ($i['stock'] <= $i['threshold']+3) { $c='warning'; $t='Low'; }
                    else { $c='success'; $t='Good'; }
                    ?>
                    <div class="border rounded-3 p-3 mb-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong><?= esc($i['name']) ?></strong><br>
                                <small class="text-muted"><?= $i['stock'].' '.$i['unit'] ?> remaining</small>
                            </div>
                            <span class="badge-soft bg-<?= $c ?> bg-opacity-10 text-<?= $c ?>">
                                <?= $t ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<!-- ================= RECENT TRANSACTIONS ================= -->
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between mb-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-clock-history me-1"></i> Recent Transactions
            </h6>
            <a href="<?= site_url('owner/laporan') ?>" class="small">See All History</a>
        </div>

        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Layanan</th>
                    <th>Pelanggan</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($recent_transactions)): ?>
                <?php foreach ($recent_transactions as $trx): ?>
                    <tr>
                        <td><?= date('D, d M', strtotime($trx['created_at'])) ?></td>
                        <td><?= esc($trx['nama_layanan'] ?? '-') ?></td>
                        <td><?= esc($trx['nama_pelanggan'] ?? 'Guest') ?></td>
                        <td class="text-end fw-semibold">
                            Rp <?= number_format($trx['total_bayar'] ?? 0, 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        Belum ada transaksi
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</main>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('revenueChart'), {
    type:'line',
    data:{
        labels: <?= json_encode($chartTanggal ?? []) ?>,
        datasets:[{
            data: <?= json_encode($chartTotal ?? []) ?>,
            borderColor:'#198754',
            backgroundColor:'rgba(25,135,84,.15)',
            fill:true,
            tension:.4
        }]
    },
    options:{ plugins:{legend:{display:false}} }
});
</script>

</body>
</html>
