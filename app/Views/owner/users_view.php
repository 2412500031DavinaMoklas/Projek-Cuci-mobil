
<?= view('layout/header', [
    'pageTitle' => 'Staff Management',
    'pageLink'  => 'owner/users'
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
                        <i class="bi bi-person-plus"></i> Add New Staff
                    </button>
                    <?php if ($role === 'owner'): ?>
                        <button type="button" class="btn btn-secondary" onclick="window.print()">
                            <i class="bi bi-printer"></i> Print
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= session()->getFlashdata('success') ?>
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= session()->getFlashdata('error') ?>
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- PRINT TITLE -->
            <div class="print-title text-center fw-bold fs-4 mb-3" style="display: none;">Staff Report</div>
            <div class="print-date mb-3" style="display: none;">Date : <?= date('d/m/Y') ?></div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Since On</th>
                                <th class="text-end no-print">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($users)): ?>
                            <?php $no = 1; foreach ($users as $u): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= esc($u['username']) ?></td>

                                    <td>
                                        <span class="badge bg-<?= $u['role']==='owner'?'primary':($u['role']==='admin'?'info text-dark':'secondary') ?>">
                                            <?= ucfirst($u['role']) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ($u['status'] === 'Active'): ?>
                                            <span class="badge bg-success">Active</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Inactive</span>
                                        <?php endif; ?>
                                    </td>

                                    <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>

                                    <td class="text-end no-print">
                                        <button class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal" data-bs-target="#editModal"
                                            onclick="editUser(
                                                '<?= $u['id'] ?>',
                                                '<?= esc($u['username']) ?>',
                                                '<?= esc($u['nama_lengkap']) ?>',
                                                '<?= esc($u['role']) ?>',
                                                '<?= esc($u['status']) ?>',
                                                '<?= esc($u['created_at']) ?>'
                                            )">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <?php if (session()->get('username') !== $u['username']): ?>
                                            <a href="<?= site_url('owner/users/delete/'.$u['id']) ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Are you sure you want to delete this staff?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    No Staff Data Available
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

<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" action="<?= site_url('owner/users/store') ?>" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Staff</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input name="password" type="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input name="nama_lengkap" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                        <option value="owner">Owner</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-primary">Save</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT MODAL (SUDAH ADA, TIDAK DIUBAH) -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" action="<?= site_url('owner/users/update') ?>" class="modal-content">
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-header">
                <h5 class="modal-title">Edit Staff</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input id="edit_username" name="username" class="form-control mb-2" required>
                <input id="edit_nama" name="nama_lengkap" class="form-control mb-2" required>
                <input name="password" type="password" class="form-control mb-2" placeholder="New password (optional)">
                <select id="edit_role" name="role" class="form-select mb-2">
                    <option value="admin">Admin</option>
                    <option value="staff">Staff</option>
                    <option value="owner">Owner</option>
                </select>
                <select id="edit_status" name="status" class="form-select">
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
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
function editUser(id, username, nama, role, status) {
    edit_id.value = id;
    edit_username.value = username;
    edit_nama.value = nama;
    edit_role.value = role;
    edit_status.value = status;
}
</script>

</body>
</html>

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
