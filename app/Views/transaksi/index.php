<?= view('layout/header', [
    'pageTitle' => 'Transactions',
    'pageLink'  => 'transaksi'
]) ?>

<?= view('layout/sidebar') ?>

<main style="
    margin-left:240px;
    margin-top:30px;
    padding:75px;
    background:#f6f9fc;
">
<?php if (isset($_GET['printed']) && $_GET['printed'] == '1'): ?>
<script>
    alert('Receipt printed successfully');
    // Clean the URL to prevent repeated alerts on refresh
    if (window.history.replaceState) {
        window.history.replaceState(null, null, window.location.pathname);
    }
</script>
<?php endif; ?>

    <style>
        @media print {
            body * { visibility: hidden; }
            #print-area, #print-area * { visibility: visible; }
            #print-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
    </style>


        
        <div class="row g-4">
            <div class="col-lg-8">
                <?= view('transaksi/_customer') ?>
                <?= view('transaksi/_services') ?>
            </div>
            <div class="col-lg-4">
                <?= view('transaksi/_order_summary') ?>
            </div>
        </div>

        <!-- Receipt Modal -->
        <div class="modal fade" id="receiptModal" tabindex="-1" aria-labelledby="receiptModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="receiptModalLabel">Receipt</h5>
                        <button type="button" class="btn-close" onclick="closeModal()" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="receiptContent">
                        <!-- Receipt content will be loaded here -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" onclick="printReceipt()">Print Receipt</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Free Wash Reward Modal -->
        <div class="modal fade" id="freeWashModal" tabindex="-1" aria-labelledby="freeWashModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="freeWashModalLabel">🎉 Free Wash Reward!</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body text-center">
                        <p class="mb-3">This member has earned a <strong>FREE WASH</strong> reward after 7 visits!</p>
                        <p class="text-muted small">Would you like to claim it for this transaction?</p>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-success" onclick="claimFreeWashNow()">
                            <i class="bi bi-check-circle me-1"></i> Claim Free Wash
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="bi bi-clock me-1"></i> Use Later
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </main>

  </div>
</div>

<?= view('layout/footer') ?>
<?= view('transaksi/_script') ?>
