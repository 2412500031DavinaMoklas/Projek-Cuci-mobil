<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body">

        <h5 class="fw-semibold mb-3">
            <i class="bi bi-person-plus me-2"></i>
            Select Customer
        </h5>

        <!-- SEARCH MEMBER -->
        <input type="text"
                id="memberSearch"
                class="form-control mb-2"
                placeholder="Search member by name or phone...">

        <div id="memberResult" class="list-group mb-2"></div>

        <button type="button"
                class="btn btn-dark btn-sm"
                onclick="setGuest()">
            <i class="bi bi-person"></i> Guest Customer
        </button>

        <hr>
        <strong>Customer:</strong> <span id="customerName">Guest</span>

        <input type="hidden" id="memberId" name="member_id">
        <input type="hidden" id="namaPelanggan" name="nama_pelanggan">

    </div>
</div>
