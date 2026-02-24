<form method="post" action="<?= site_url('transaksi/store') ?>" id="formTransaksi">

<div class="card border-0 shadow-sm rounded-4 sticky-top" style="top:20px">
    <div class="card-body">

        <h5 class="fw-semibold mb-3">
            <i class="bi bi-receipt me-2"></i>
            Current Order
        </h5>

        <!-- CUSTOMER INFO -->
        <div class="mb-2 small">
            <strong>Customer:</strong>
            <span id="currentCustomer">Guest</span>
            <div id="memberClaimsInfo" class="mt-1" style="display: none;">
                <span class="badge bg-info">
                    <span id="remainingClaims">0</span> Free wash claims remaining
                </span>
            </div>
        </div>

        <div id="orderItems" class="small text-muted mb-3">
            No Services Selected
        </div>

        <div class="d-flex justify-content-between mb-2">
            <span>Subtotal</span>
            <strong id="subtotalText">Rp 0</strong>
        </div>

        <!-- DISCOUNT DISPLAY -->
        <div id="discountSection" style="display: none;">
            <div class="d-flex justify-content-between mb-2">
                <span id="discountLabel">Discount</span>
                <strong id="discountText">-Rp 0</strong>
            </div>
        </div>

        <!-- MANUAL DISCOUNT -->
        <div class="mb-2">
            <label class="form-label small">Manual Discount (%)</label>
            <input type="number" class="form-control" id="discountPercent" name="discount_percent" min="0" max="100" value="">
        </div>

        <!-- FREE WASH CHECKBOX (hidden by default) -->
        <div class="mb-2" id="freeWashSection" style="display: none;">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="claimFreeWash" name="claim_free_wash" value="1">
                <label class="form-check-label small" for="claimFreeWash">
                    Claim Free Wash (7x Visit Reward)
                </label>
            </div>
        </div>

        <div class="d-flex justify-content-between mb-2">
            <span>Total </span>
            <strong id="totalText">Rp 0</strong>
        </div>

        <!-- HIDDEN INPUT -->
        <input type="hidden" name="total_bayar" id="totalInput">
        <input type="hidden" name="services" id="servicesInput">
        <input type="hidden" name="member_id" id="memberId" value="">
        <input type="hidden" name="nama_pelanggan" id="namaPelanggan" value="Guest">
        <input type="hidden" name="claimed_service_id" id="claimedServiceId" value="">
        <input type="hidden" id="freeWashEligible" value="0">
        <input type="hidden" id="autoDiscountPercent" value="0">
        <input type="hidden" id="discountTier" value="0">

        <hr>

        <!-- PAYMENT METHOD SELECTION -->
        <label class="form-label small mb-2">Payment Method</label>
        <div class="btn-group w-100 mb-3" role="group" aria-label="Payment method">
            <input type="radio" class="btn-check" name="payment_method" id="cashMethod" value="cash" autocomplete="off" checked>
            <label class="btn btn-outline-primary" for="cashMethod">
                <i class="bi bi-cash me-1"></i>Cash
            </label>

            <input type="radio" class="btn-check" name="payment_method" id="qrisMethod" value="qris" autocomplete="off">
            <label class="btn btn-outline-primary" for="qrisMethod">
                <i class="bi bi-qr-code me-1"></i>QRIS
            </label>
        </div>

        <!-- CASH RECEIVED (only for cash) -->
        <div id="cashSection">
            <label class="form-label small">Cash Received</label>
            <input type="number" class="form-control mb-2" id="cash" name="cash_received">

            <div class="d-flex justify-content-between mb-3">
                <span>Change</span>
                <strong id="changeText">Rp 0</strong>
            </div>
        </div>

        <button type="button" class="btn btn-success w-100" onclick="submitTransaction()">
            <i class="bi bi-cash-stack me-2"></i>
            Pay & Print
        </button>

    </div>
</div>

</form>
