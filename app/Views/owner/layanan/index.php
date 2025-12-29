<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Services Management | Wishy Washy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- MOBILE NAV -->
<nav class="navbar navbar-dark bg-dark d-md-none px-3">
    <span class="navbar-brand">Wishy Washy</span>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
        <span class="navbar-toggler-icon"></span>
    </button>
</nav>

<div class="container-fluid">
<div class="row">

<!-- ================= SIDEBAR (SAMA DENGAN DASHBOARD) ================= -->
<aside id="sidebarMenu" class="col-md-3 col-lg-2 bg-dark text-white collapse d-md-block p-0">
    <div class="d-flex flex-column vh-100">

        <div class="p-3 border-bottom border-secondary text-center">
            <h5 class="mb-0">Wishy Washy</h5>
            <small>Car Wash System</small>
        </div>

        <ul class="nav nav-pills flex-column px-2 mt-3 gap-1">
            <li class="nav-item">
                <a class="nav-link text-white-50" href="<?= site_url('dashboard') ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white-50" href="<?= site_url('transaksi') ?>">
                    <i class="bi bi-cart me-2"></i> Transactions
                </a>
            </li>

            <li class="nav-item text-uppercase small text-secondary px-2 mt-3">
                Management
            </li>

            <li class="nav-item">
                <a class="nav-link active" href="#">
                    <i class="bi bi-droplet me-2"></i> Services
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white-50" href="<?= site_url('owner/members') ?>">
                    <i class="bi bi-people me-2"></i> Members
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white-50" href="<?= site_url('owner/users') ?>">
                    <i class="bi bi-person-badge me-2"></i> Staff
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white-50" href="<?= site_url('owner/inventory') ?>">
                    <i class="bi bi-box me-2"></i> Inventory
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link text-white-50" href="<?= site_url('owner/laporan') ?>">
                    <i class="bi bi-bar-chart me-2"></i> Reports
                </a>
            </li>
        </ul>

        <div class="mt-auto p-3 border-top border-secondary">
            <div class="dropdown">
                <a class="text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-2"></i><?= esc($username) ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark">
                    <li><span class="dropdown-item-text"><?= ucfirst($role) ?></span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?= site_url('logout') ?>">Logout</a></li>
                </ul>
            </div>
        </div>
    </div>
</aside>

<!-- ================= MAIN CONTENT ================= -->
<main class="col-md-9 col-lg-10 px-md-4 py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-semibold mb-0">Services Management</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="bi bi-plus"></i> Tambah Layanan
        </button>
    </div>

    <!-- TABLE -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                <tr>
                    <th>Nama Layanan</th>
                    <th>Harga</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aksi</th>
                </tr>
                </thead>
                <tbody>

                <?php foreach ($layanan as $row): ?>
                <tr>
                    <td><?= esc($row['nama_layanan']) ?></td>
                    <td>Rp <?= number_format($row['harga'],0,',','.') ?></td>
                    <td><?= esc($row['deskripsi']) ?></td>
                    <td class="text-center">
                        <button class="btn btn-warning btn-sm"
                                data-bs-toggle="modal"
                                data-bs-target="#editModal<?= $row['id'] ?>">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <a href="<?= site_url('owner/layanan/delete/'.$row['id']) ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Hapus layanan ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>

                </tbody>
            </table>
        </div>
    </div>

</main>
</div>
</div>

<!-- ================= MODAL TAMBAH ================= -->
<div class="modal fade" id="addModal" tabindex="-1">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content rounded-4">

<form method="post" action="<?= site_url('owner/layanan/store') ?>">

<div class="modal-header">
    <h5 class="modal-title">Tambah Layanan</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <div class="mb-3">
        <label class="form-label">Nama Layanan</label>
        <input type="text" name="nama_layanan" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga" class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" class="form-control" rows="3"></textarea>
    </div>
</div>

<div class="modal-footer">
    <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>
    <button class="btn btn-primary">Simpan</button>
</div>

</form>
</div>
</div>
</div>

<!-- ================= MODAL EDIT ================= -->
<?php foreach ($layanan as $row): ?>
<div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
<div class="modal-dialog modal-dialog-centered">
<div class="modal-content rounded-4">

<form method="post" action="<?= site_url('owner/layanan/update/'.$row['id']) ?>">

<div class="modal-header">
    <h5 class="modal-title">Edit Layanan</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
    <div class="mb-3">
        <label class="form-label">Nama Layanan</label>
        <input type="text" name="nama_layanan"
               value="<?= esc($row['nama_layanan']) ?>"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number" name="harga"
               value="<?= $row['harga'] ?>"
               class="form-control" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi"
                  class="form-control"
                  rows="3"><?= esc($row['deskripsi']) ?></textarea>
    </div>
</div>

<div class="modal-footer">
    <button class="btn btn-light" data-bs-dismiss="modal">Batal</button>
    <button class="btn btn-primary">Update</button>
</div>

</form>
</div>
</div>
</div>
<?php endforeach; ?>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
