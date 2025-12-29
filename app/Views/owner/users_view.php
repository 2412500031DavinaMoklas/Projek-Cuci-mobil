<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff Management | Wishy Washy</title>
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

        <!-- SIDEBAR -->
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

                    <?php if ($role === 'owner'): ?>
                        <li class="nav-item text-uppercase small text-secondary px-2 mt-3">Management</li>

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

                        <li class="nav-item">
                            <a class="nav-link active" href="<?= site_url('owner/users') ?>">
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
                <h3 class="fw-semibold mb-0">Staff Management</h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="bi bi-person-plus"></i> Add Staff
                </button>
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

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($users)): ?>
                            <?php foreach ($users as $u): ?>
                                <tr>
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

                                    <td class="text-end">
                                        <button class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal" data-bs-target="#editModal"
                                            onclick="editUser(
                                                '<?= $u['id'] ?>',
                                                '<?= esc($u['username']) ?>',
                                                '<?= esc($u['nama_lengkap']) ?>',
                                                '<?= esc($u['role']) ?>',
                                                '<?= esc($u['status']) ?>'
                                            )">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <?php if (session()->get('username') !== $u['username']): ?>
                                            <a href="<?= site_url('owner/users/delete/'.$u['id']) ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Delete this staff?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No staff data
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
