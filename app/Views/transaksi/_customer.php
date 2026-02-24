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

        <div class="d-flex align-items-center gap-2 mb-2">
            <button type="button"
                    class="btn btn-dark btn-sm"
                    onclick="setGuest()">
                <i class="bi bi-person"></i> Guest Customer
            </button>

            <button type="button"
                    class="btn btn-primary btn-sm"
                    data-bs-toggle="modal" data-bs-target="#addMemberModal">
                <i class="bi bi-person-plus"></i> Add New Member
            </button>
        </div>

        <hr>
        <strong>Customer:</strong> <span id="customerName">Guest</span>

    </div>
</div>

<!-- ADD MEMBER MODAL -->
<div class="modal fade" id="addMemberModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="post" action="<?= site_url('owner/members/store') ?>" class="modal-content">

            <!-- HEADER -->
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-plus me-2"></i> Add New Member
                </h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- BODY -->
            <div class="modal-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Member Name</label>
                        <input type="text" name="name" class="form-control"
                               placeholder="e.g. Budi Santoso" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact Number</label>
                        <input type="text" name="contact" class="form-control"
                               placeholder="08xxxxxxxxxx" required>
                    </div>

                </div>
            </div>

            <!-- FOOTER -->
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>
                <button class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> Save Member
                </button>
            </div>

        </form>
    </div>
</div>
