<?= view('layout/header', [
    'pageTitle' => 'Inventory',
    'pageLink'  => 'owner/inventory'
]) ?>

<?= view('layout/sidebar') ?>

<main style="
    margin-left:240px;
    margin-top:30px;
    padding:75px;
    background:#f6f9fc;
">

        <!-- MAIN CONTENT -->

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-semibold mb-0"></h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="bi bi-plus-lg"></i> Add New Item
                </button>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= session()->getFlashdata('success') ?>
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name Item</th>
                                <th>Stock</th>
                                <th>Unit</th>
                                <th>Min. Stock</th>
                                <th>Status</th>
                                <th class="text-end no-print">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($items)): ?>
                            <?php foreach ($items as $item): ?>
                                <tr>
                                    <td><?= esc($item['name']) ?></td>
                                    <td class="fw-bold"><?= esc($item['stock']) ?></td>
                                    <td><?= esc($item['unit']) ?></td>
                                    <td><?= esc($item['threshold'] ?? 5) ?></td>
                                    <td>
                                        <?php if ($item['stock'] <= ($item['threshold'] ?? 5)): ?>
                                            <span class="badge bg-danger">Low Stock</span>
                                        <?php else: ?>
                                            <span class="badge bg-success">Available</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end no-print">
                                        <button class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal" data-bs-target="#editModal"
                                            onclick="editItem(
                                                '<?= $item['id'] ?>',
                                                '<?= esc($item['name']) ?>',
                                                '<?= $item['stock'] ?>',
                                                '<?= esc($item['unit']) ?>',
                                                '<?= $item['threshold'] ?? 5 ?>'
                                            )">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <a href="<?= site_url('owner/inventory/delete/'.$item['id']) ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Is this item required?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No Inventory Data Available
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
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="post" action="<?= site_url('owner/inventory/store') ?>" class="modal-content">

            <!-- HEADER -->
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-plus-lg me-2"></i> Add New Item
                </h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- BODY -->
            <div class="modal-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Item Name</label>
                        <input type="text" name="name" class="form-control"
                               placeholder="e.g. Shampoo" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" class="form-control"
                               placeholder="0" min="0" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Unit</label>
                        <input type="text" name="unit" class="form-control"
                               placeholder="e.g. Botol, Paket" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Min. Stock</label>
                        <input type="number" name="threshold" class="form-control"
                               placeholder="5" min="0" value="5">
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
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <form method="post" action="<?= site_url('owner/inventory/update') ?>" class="modal-content">
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-header">
                <h5 class="modal-title">Edit Item</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Item Name</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Stock</label>
                        <input type="number" name="stock" id="edit_stock" class="form-control" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Unit</label>
                        <input type="text" name="unit" id="edit_unit" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Min. Stock</label>
                        <input type="number" name="threshold" id="edit_threshold" class="form-control" min="0" required>
                    </div>
                </div>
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
function editItem(id, name, stock, unit, threshold) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_stock').value = stock;
    document.getElementById('edit_unit').value = unit;
    document.getElementById('edit_threshold').value = threshold;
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

    main {
        margin: 0 !important;
        padding: 20px !important;
        background: #fff !important;
    }

    .card {
        border: none !important;
        box-shadow: none !important;
    }

    body, table, th, td, .badge {
        font-family: Arial, sans-serif !important;
        color: #333 !important;
    }

    .badge {
        background: none !important;
        border: none !important;
    }

    .table {
        border-collapse: collapse;
    }

    .table th, .table td {
        border: 1px solid #ddd;
    }
}
</style>

</body>
</html>
