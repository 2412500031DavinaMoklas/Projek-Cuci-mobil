<style>
    @media print {
        .no-print { display: none; }
        body { font-size: 12px; }
        .receipt-container { max-width: none; }
    }
</style>

<div id="print-area" class="receipt-container bg-white p-4 border rounded">
    <div class="text-center mb-4">
        <h4>Wishy Washy Car Wash</h4>
        <p class="mb-1">Jl. Raya Cisauk No. 13, Tanggerang, Banten, 15345</p>
        <p class="mb-1">Tel: 0823476521</p>
    </div>

    <hr>

    <!-- QUEUE NUMBER (MOST PROMINENT) -->
    <div class="text-center mb-3">
        <h2 class="mb-0">NO ANTRIAN</h2>
        <h1 class="display-4 fw-bold text-primary"><?= $queue_number ?></h1>
    </div>

    <!-- SECONDARY INFO (CENTERED) -->
    <div class="text-center mb-4">
        <p class="mb-1"><strong>Order ID #<?= $transaksi['transaksi_id'] ?></strong></p>
        <p class="mb-0"><strong><?= date('d/m/Y', strtotime($transaksi['created_at'])) ?></strong></p>
    </div>

    <!-- TRANSACTION META (LEFT ALIGNED) -->
    <div class="mb-3">
        <strong>Collected By:</strong> <?= esc($cashier) ?><br>
        <strong>Customer:</strong> <?= esc($transaksi['nama_pelanggan']) ?>
    </div>

    <!-- Service Details -->
    <table class="table table-sm table-borderless">
        <thead>
            <tr>
                <th>Service</th>
                <th class="text-center">Qty</th>
                <th class="text-end">Unit Price</th>
                <th class="text-end">Total</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($details)): ?>
                <?php foreach ($details as $d): ?>
                <tr>
                    <td><?= esc($d['nama_layanan'] ?? 'Unknown Service') ?></td>
                    <td class="text-center">1x</td>
                    <td class="text-end">Rp <?= number_format($d['harga'] ?? 0, 0, ',', '.') ?></td>
                    <td class="text-end">Rp <?= number_format($d['harga'] ?? 0, 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">No services selected</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <hr>

    <!-- Payment Summary -->
    <div class="d-flex justify-content-between mb-1">
        <span>Subtotal:</span>
        <span>Rp <?= number_format($transaksi['subtotal'], 0, ',', '.') ?></span>
    </div>

    <?php if (!empty($discount_details)): ?>
        <?php foreach ($discount_details as $discount): ?>
        <div class="d-flex justify-content-between mb-1">
            <span>
                <?php if ($discount['type'] === 'point_discount'): ?>
                    Point Discount (<?= esc($discount['description']) ?>):
                <?php elseif ($discount['type'] === 'discount_percent'): ?>
                    Manual Discount (<?= esc($discount['description']) ?>%):
                <?php elseif ($discount['type'] === 'free_wash'): ?>
                    <?= esc($discount['description']) ?>:
                <?php endif; ?>
            </span>
            <span>-Rp <?= number_format($discount['amount'], 0, ',', '.') ?></span>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <div class="d-flex justify-content-between mb-1">
        <span><strong>Total:</strong></span>
        <span><strong>Rp <?= number_format($transaksi['total_bayar'], 0, ',', '.') ?></strong></span>
    </div>

    <div class="d-flex justify-content-between mb-1">
        <span>Payment Method:</span>
        <span><strong><?= strtoupper($transaksi['metode_bayar'] ?? 'CASH') ?></strong></span>
    </div>

    <?php if (($transaksi['metode_bayar'] ?? 'cash') === 'cash'): ?>
    <div class="d-flex justify-content-between mb-1">
        <span>Cash Received:</span>
        <span>Rp <?= number_format($transaksi['cash_received'], 0, ',', '.') ?></span>
    </div>

    <div class="d-flex justify-content-between mb-3">
        <span><strong>Change:</strong></span>
        <span><strong>Rp <?= number_format($change, 0, ',', '.') ?></strong></span>
    </div>
    <?php endif; ?>

    <!-- QRIS Section (Only for QRIS payments) -->
    <?php if (($transaksi['metode_bayar'] ?? 'cash') === 'qris'): ?>
    <div class="text-center mb-3">
        <p class="mb-2"><strong>Scan QRIS to complete payment</strong></p>
    </div>
    <?php endif; ?>

    <?php if ($transaksi['total_bayar'] == 0 && $transaksi['subtotal'] > 0): ?>
    <div class="text-center mb-2">
        <small class="text-muted">Loyalty Reward: Free Wash after 7 visits</small>
    </div>
    <?php endif; ?>

    <!-- Notes Section -->
    <div class="mb-3 text-center">
        <small>
            <em>Thank you for cooming</em>
        </small>
    </div>
</div>