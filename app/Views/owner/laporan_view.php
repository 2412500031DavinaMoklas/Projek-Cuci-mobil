<?= view('layout/header', [
    'pageTitle' => 'Reports Management',
    'pageLink'  => 'owner/laporan'
]) ?>

<?= view('layout/sidebar') ?>

<main
    style="
        margin-left: 240px;
        margin-top: 30px;
        padding: 75px;
        min-height: calc(100vh - 56px);
        background: #f6f9fc;
        overflow-x: hidden;
    "
>

    <!-- FILTER + ACTION -->
    <div class="card shadow-sm rounded-4 mb-4 no-print">
        <div class="card-body">
            <form method="get" class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label">Start Date</label>
                    <input type="date"
                           name="start_date"
                           class="form-control"
                           value="<?= esc($_GET['start_date'] ?? '') ?>">
                </div>

                <div class="col-md-4">
                    <label class="form-label">End Date</label>
                    <input type="date"
                           name="end_date"
                           class="form-control"
                           value="<?= esc($_GET['end_date'] ?? '') ?>">
                </div>

                <div class="col-md-2">
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-filter"></i> Filter
                    </button>
                </div>

                <div class="col-md-2">
                    <button type="button"
                            class="btn btn-outline-secondary w-100"
                            onclick="window.print()">
                        <i class="bi bi-printer"></i> Print
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- PRINT TITLE -->
    <div class="print-title text-center fw-bold fs-4 mb-3" style="display: none;">Transaction Report </div>
    <div class="print-date mb-3" style="display: none;">Date : <?= date('d/m/Y') ?></div>

    <!-- TABLE -->
    <div class="card shadow-sm rounded-4">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Customer</th>
                            <th class="text-end">Total Payment</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                        $grandTotal = 0;
                        if (!empty($transaksi)):
                            foreach ($transaksi as $trx):
                                $grandTotal += $trx['total_bayar'];
                    ?>
                        <tr>
                            <td><?= date('d/m/Y', strtotime($trx['created_at'])) ?></td>
                            <td><?= esc($trx['nama_pelanggan'] ?? 'Guest') ?></td>
                            <td class="text-end fw-semibold">
                                Rp <?= number_format($trx['total_bayar'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    <?php endforeach; else: ?>
                        <tr>
                            <td colspan="3" class="text-center text-muted py-4">
                                No Transaction Data Available
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>

                </table>
            </div>

            <div class="total-revenue">
                <div class="row">
                    <div class="col-8 text-start fw-bold lead">Total Revenue </div>
                    <div class="col-4 text-end fw-bold">Rp <?= number_format($grandTotal, 0, ',', '.') ?></div>
                </div>
            </div>

        </div>
    </div>

</main>

<?= view('layout/footer') ?>

<style>
@media print {
    .no-print,
    aside,
    noted,
    nav {
        display: none !important;
    }

    .print-title,
    .print-date {
        display: block !important;
    }

    main {
        margin: 0 !important;
        padding: 20px !important;
        background: #fff !important;
        font-size: 14px !important;
        color: #000 !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
    }

    .table {
        border-collapse: collapse !important;
        width: 100% !important;
    }

    .table th, .table td {
        border: 1px solid #000 !important;
        padding: 8px !important;
        color: #000 !important;
        background: #fff !important;
    }

    .table th {
        background: #f8f9fa !important;
        font-weight: bold !important;
    }

    .badge {
        background: none !important;
        border: none !important;
        color: #000 !important;
        font-weight: normal !important;
    }

    .total-revenue {
        margin-top: 40px;
        padding: 10px 15px;
        border-top: 1px solid #000;
        page-break-inside: avoid;
        background: #fff;
        font-weight: bold !important;
    }

    /* Signature area */
    .total-revenue::after {
        content: "Mengetahui,\A Owner";
        display: block;
        margin-top: 50px;
        text-align: right;
        font-weight: normal;
    }
}

</style>
