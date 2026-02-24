<?= view('layout/header', [
    'pageTitle' => 'Members Management',
    'pageLink'  => 'owner/members',
]) ?>

<?= view('layout/sidebar') ?>

<main style="
    margin-left:240px;
    margin-top:30px;
    padding:75px;
    background:#f6f9fc;
">

        <!-- MAIN CONTENT -->
            <div class="d-flex justify-content-between align-items-center mb-4 no-print">
                <h3 class="fw-semibold mb-0"></h3>
                <div>
                    <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#addModal">
                        <i class="bi bi-person-plus"></i> Add New Member
                    </button>
                    <button type="button" class="btn btn-secondary" onclick="window.print()">
                        <i class="bi bi-printer"></i> Print
                    </button>
                </div>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= session()->getFlashdata('error') ?>
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- PRINT TITLE -->
            <div class="print-title text-center fw-bold fs-4 mb-3" style="display: none;">Member Report</div>
            <div class="print-date mb-3" style="display: none;">Date : <?= date('d/m/Y') ?></div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Visit</th>
                                <th>Point</th>
                                <th>Free Wash</th>
                                <th>Status</th>
                                <th class="text-end no-print">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($members)): ?>
                            <?php foreach ($members as $m): ?>
                                <tr>
                                    <td><?= esc($m['name']) ?></td>
                                    <td><?= esc($m['contact']) ?></td>
                                    <td><?= esc($m['visit']) ?></td>
                                    <td><?= esc($m['point']) ?></td>
                                    <td>
                                        <span class="badge bg-info">
                                            <?= $m['free_wash_available'] ?> claims
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($m['status'] == 'active'): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end no-print">
                                        <?php if (session()->get('role') === 'owner'): ?>
                                            <button class="btn btn-sm btn-warning"
                                                data-bs-toggle="modal" data-bs-target="#editModal"
                                                onclick="editMember(
                                                    '<?= $m['member_id'] ?>',
                                                    '<?= esc($m['name']) ?>',
                                                    '<?= esc($m['contact']) ?>',
                                                    '<?= $m['visit'] ?>',
                                                    '<?= $m['point'] ?>',
                                                    '<?= $m['status'] ?>'
                                                )">
                                                <i class="bi bi-pencil"></i>
                                            </button>

                                            <a href="<?= site_url('owner/members/delete/'.$m['member_id']) ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Are you sure you want to delete this member?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No Member Data Available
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

<!-- ADD MEMBER MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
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
                    <i class="bi bi-save me-1"></i> Save 
                </button>
            </div>

        </form>
    </div>
</div>


<!-- EDIT MODAL -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <form method="post" id="editForm" class="modal-content">
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-header">
                <h5 class="modal-title">Edit Member</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <label for="edit_name">Name</label>
                <input id="edit_name" name="name" class="form-control mb-2" required>
                <label for="edit_contact">Contact</label>
                <input id="edit_contact" name="contact" class="form-control mb-2" required>
                <label for="edit_visit">Visit</label>
                <input id="edit_visit" name="visit" type="number" class="form-control mb-2" min="0" required>
                <label for="edit_point">Point</label>
                <input id="edit_point" name="point" type="number" class="form-control mb-2" min="0" required>
                <label for="edit_status">Status</label>
                <select id="edit_status" name="status" class="form-control mb-2" required>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editMember(id, name, contact, visit, point, status) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_contact').value = contact;
    document.getElementById('edit_visit').value = visit;
    document.getElementById('edit_point').value = point;
    document.getElementById('edit_status').value = status;
    document.getElementById('editForm').action = '<?= site_url('owner/members/update/') ?>' + id;
}
</script>

<style>
@media print {
    .no-print,
    aside,
    nav,
    .modal,
    .btn,
    .alert {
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

    /* Signature area */
    .card-body::after {
        content: "Mengetahui,\A Owner";
        display: block;
        margin-top: 50px;
        text-align: right;
        font-weight: normal;
    }
}
</style>

</body>
</html>
