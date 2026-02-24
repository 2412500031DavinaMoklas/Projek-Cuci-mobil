<?= view('layout/header', [
    'pageTitle' => 'Dashboard',
    'pageLink'  => 'dashboard',
]) ?>

<?= view('layout/sidebar') ?>

<main style="
    margin-left:240px;
    margin-top:30px;
    padding:75px;
    background:#f6f9fc;
">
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
                    <a href="<?= site_url('owner/inventory') ?>" class="small"></a>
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
                    <th>Services</th>
                    <th>Customer</th>
                    <th class="text-end">Total Payment</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!empty($recent_transactions)): ?>
                <?php foreach ($recent_transactions as $trx): ?>
                    <tr>
                        <td><?= date('D, d M', strtotime($trx['created_at'])) ?></td>
                        <td class="layanan-cell">
                            <?php
                            $services = $trx['nama_layanan'] ?? '';
                            if (empty($services)) {
                                echo '-';
                            } else {
                                $serviceList = explode(', ', $services);
                                $serviceCount = count($serviceList);
                                if ($serviceCount <= 2) {
                                    $display = $services;
                                } else {
                                    $display = $serviceList[0] . ', ' . $serviceList[1] . ' (+' . ($serviceCount - 2) . ' more)';
                                }
                                // Limit display length to prevent overflow
                                if (strlen($display) > 40) {
                                    $display = substr($display, 0, 37) . '...';
                                }
                                echo '<span title="' . esc($services) . '">' . esc($display) . '</span>';
                            }
                            ?>
                        </td>
                        <td><?= esc($trx['member_name'] ?? 'Guest') ?></td>
                        <td class="text-end fw-semibold">
                            Rp <?= number_format($trx['total_bayar'] ?? 0, 0, ',', '.') ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center text-muted py-4">
                        No transaction data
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
