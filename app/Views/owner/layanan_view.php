<?= view('layout/header', [
    'pageTitle' => 'Services Management',
    'pageLink'  => 'owner/layanan',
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
                    <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#serviceModal" onclick="resetForm()">
                        <i class="bi bi-plus-lg"></i> Add New Service
                    </button>
                    
                </div>
            </div>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= session()->getFlashdata('success') ?>
                    <button class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- PRINT TITLE -->
            <div class="print-title text-center fw-bold fs-4 mb-3" style="display: none;">Service Report</div>
            <div class="print-date mb-3" style="display: none;">Date : <?= date('d/m/Y') ?></div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name Service</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th class="text-end no-print">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($layanan)): ?>
                            <?php foreach ($layanan as $l): ?>
                                <tr>
                                    <td><?= esc($l['nama_layanan']) ?></td>
                                    <td>Rp <?= number_format($l['harga'],0,',','.') ?></td>
                                    <td><?= esc($l['deskripsi']) ?></td>
                                    <td class="text-end no-print">
                                        <button class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal" data-bs-target="#serviceModal"
                                            onclick="editLayanan(
                                                '<?= $l['layanan_id'] ?>',
                                                '<?= esc($l['nama_layanan']) ?>',
                                                '<?= $l['harga'] ?>',
                                                '<?= esc($l['deskripsi']) ?>'
                                            )">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <a href="<?= site_url('owner/layanan/delete/'.$l['layanan_id']) ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Are you sure you want to delete this service?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    No Service Data Available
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

<!-- SERVICE MODAL -->
<div class="modal fade" id="serviceModal">
    <div class="modal-dialog">
        <form method="post" action="" class="modal-content" id="serviceForm">
            <input type="hidden" name="id" id="service_id">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add New Service</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input name="nama_layanan" id="nama_layanan" class="form-control mb-2" placeholder="Service Name" required>
                <input name="harga" id="harga" type="number" class="form-control mb-2" placeholder="Price" required>
                <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3" placeholder="Description"></textarea>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="submitBtn">Save</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function resetForm() {
    document.getElementById('serviceForm').action = '<?= site_url('owner/layanan/store') ?>';
    document.getElementById('service_id').value = '';
    document.getElementById('nama_layanan').value = '';
    document.getElementById('harga').value = '';
    document.getElementById('deskripsi').value = '';
    document.getElementById('modalTitle').textContent = 'Add Service';
    document.getElementById('submitBtn').textContent = 'Save';
}

function editLayanan(layanan_id, nama, harga, deskripsi) {
    document.getElementById('serviceForm').action = '<?= site_url('owner/layanan/update/') ?>' + layanan_id;
    document.getElementById('service_id').value = layanan_id;
    document.getElementById('nama_layanan').value = nama;
    document.getElementById('harga').value = harga;
    document.getElementById('deskripsi').value = deskripsi;
    document.getElementById('modalTitle').textContent = 'Edit Service';
    document.getElementById('submitBtn').textContent = 'Update';
}
</script>



