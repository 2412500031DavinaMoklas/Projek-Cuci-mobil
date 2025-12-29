<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-semibold mb-0">
                <i class="bi bi-droplet me-2"></i>
                Select Services
            </h5>
            <span class="badge bg-primary" id="selectedCount">0 selected</span>
        </div>

        <div class="row g-3">
            <?php foreach ($layanan as $l): ?>
                <div class="col-md-6">
                    <div class="service-card border rounded-4 p-3 h-100"
                         data-id="<?= $l['layanan_id'] ?>"
                         data-name="<?= esc($l['nama_layanan']) ?>"
                         data-price="<?= $l['harga'] ?>"
                         style="cursor:pointer">

                        <strong><?= esc($l['nama_layanan']) ?></strong>

                        <p class="text-muted small mb-2">
                            <?= esc($l['deskripsi']) ?>
                        </p>

                        <h6 class="text-success">
                            Rp <?= number_format($l['harga'],0,',','.') ?>
                        </h6>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </div>
</div>
