
<?= view('layout/header', [
    'pageTitle' => 'Laporan',
    'pageLink'  => 'owner/laporan'
]) ?>

<?= view('layout/sidebar') ?>
<<main
    style="
        margin-left: 240px;
        margin-top: 30px;
        padding: 75px;
        min-height: calc(100vh - 56px);
        background: #f6f9fc;
        overflow-x: hidden;
    "
>
    <!-- Page Title -->
    <div class="row mb-4">
        <div class="col">
            <h4 class="fw-bold">
                <i class="bi bi-bar-chart-fill"></i> Laporan Transaksi
            </h4>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="get">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" name="tanggal_awal"
                               class="form-control"
                               value="<?= $_GET['tanggal_awal'] ?? '' ?>">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir"
                               class="form-control"
                               value="<?= $_GET['tanggal_akhir'] ?? '' ?>">
                    </div>

                    <div class="col-md-4">
                        <button class="btn btn-primary w-100">
                            <i class="bi bi-search"></i> Tampilkan
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card shadow-sm">
        <div class="card-body table-responsive">

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>No Antrian</th>
                    <th>Member</th>
                    <th>Layanan</th>
                    <th>Petugas</th>
                    <th>Total Bayar</th>
                </tr>
                </thead>

                <tbody>
                <?php if (!empty($laporan)): ?>
                    <?php $no = 1; foreach ($laporan as $row): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                            <td class="text-center"><?= $row['no_antrian'] ?></td>
                            <td><?= $row['nama_member'] ?? '-' ?></td>
                            <td><?= $row['nama_layanan'] ?></td>
                            <td><?= $row['nama_petugas'] ?></td>
                            <td class="text-end fw-semibold">
                                Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?>
                            </td>
                        </tr>
                    <?php endforeach ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">
                            <i class="bi bi-info-circle"></i>
                            Data laporan belum tersedia
                        </td>
                    </tr>
                <?php endif ?>
                </tbody>
            </table>

        </div>
    </div>

</div>

<?= $this->include('layout/footer') ?>
