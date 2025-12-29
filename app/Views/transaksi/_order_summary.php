<form method="post" action="<?= site_url('transaksi/store') ?>">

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
        </div>

        <div id="orderItems" class="small text-muted mb-3">
            No services selected
        </div>

        <div class="d-flex justify-content-between mb-2">
            <span>Subtotal</span>
            <strong id="totalText">Rp 0</strong>
        </div>

        <!-- HIDDEN INPUT -->
        <input type="hidden" name="total" id="totalInput">
        <input type="hidden" name="services" id="servicesInput">
        <input type="hidden" name="member_id" id="memberId" value="">
        <input type="hidden" name="nama_pelanggan" id="namaPelanggan" value="Guest">

        <hr>

        <label class="form-label small">Cash Received</label>
        <input type="number" class="form-control mb-2" id="cash">

        <div class="d-flex justify-content-between mb-3">
            <span>Change</span>
            <strong id="changeText">Rp 0</strong>
        </div>

        <button class="btn btn-success w-100">
            <i class="bi bi-cash-stack me-2"></i>
            Pay & Print
        </button>

    </div>
</div>

</form>
