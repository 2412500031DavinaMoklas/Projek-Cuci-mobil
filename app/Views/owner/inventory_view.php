<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Inventory | Wishy Washy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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

        <!-- SIDEBAR (SAMA PERSIS DENGAN STAFF) -->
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

                    <?php if (in_array($role, ['owner','admin'])): ?>
                        <li class="nav-item text-uppercase small text-secondary px-2 mt-3">
                            Management
                        </li>

                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="<?= site_url('owner/layanan') ?>">
                                <i class="bi bi-droplet me-2"></i> Services
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="<?= site_url('owner/members') ?>">
                                <i class="bi bi-people me-2"></i> Members
                            </a>
                        </li>

                        <?php if ($role === 'owner'): ?>
                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="<?= site_url('owner/users') ?>">
                                <i class="bi bi-person-badge me-2"></i> Staff
                            </a>
                        </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a class="nav-link active" href="<?= site_url('owner/inventory') ?>">
                                <i class="bi bi-box me-2"></i> Inventory
                            </a>
                        </li>

                        <?php if ($role === 'owner'): ?>
                        <li class="nav-item">
                            <a class="nav-link text-white-50" href="<?= site_url('owner/laporan') ?>">
                                <i class="bi bi-bar-chart me-2"></i> Reports
                            </a>
                        </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <div class="mt-auto p-3 border-top border-secondary">
                    <div class="dropdown">
                        <a class="text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle me-2"></i><?= esc($username) ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><span class="dropdown-item-text"><?= ucfirst($role) ?></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="<?= site_url('logout') ?>">Sign Out</a></li>
                        </ul>
                    </div>
                </div>

            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="col-md-9 col-lg-10 px-md-4 py-4">

            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-semibold mb-0">Inventory Management</h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="bi bi-plus-lg"></i> Tambah Barang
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
                                <th>Nama Barang</th>
                                <th>Stok</th>
                                <th>Satuan</th>
                                <th>Min. Stok</th>
                                <th>Status</th>
                                <th class="text-end">Aksi</th>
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
                                    <td class="text-end">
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
                                           onclick="return confirm('Hapus barang ini?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Belum ada data inventory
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

<!-- MODALS TETAP SAMA (ADD & EDIT) -->
<!-- (Tidak diubah dari file kamu) -->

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

</body>
</html>
