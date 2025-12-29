<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Members | Wishy Washy</title>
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

        <!-- SIDEBAR (SAMA DENGAN DASHBOARD) -->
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
                            <a class="nav-link active" href="<?= site_url('owner/members') ?>">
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
                <h3 class="fw-semibold mb-0">Members Management</h3>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="bi bi-person-plus"></i> Add Member
                </button>
            </div>

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body">
                    <table class="table align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Visit</th>
                                <th>Point</th>
                                <th class="text-end">Action</th>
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
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-warning"
                                            data-bs-toggle="modal" data-bs-target="#editModal"
                                            onclick="editMember(
                                                '<?= $m['member_id'] ?>',
                                                '<?= esc($m['name']) ?>',
                                                '<?= esc($m['contact']) ?>',
                                                '<?= $m['visit'] ?>',
                                                '<?= $m['point'] ?>'
                                            )">
                                            <i class="bi bi-pencil"></i>
                                        </button>

                                        <a href="<?= site_url('owner/members/delete/'.$m['member_id']) ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Delete this member?')">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No members data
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

                    <div class="col-md-6">
                        <label class="form-label">Total Visits</label>
                        <input type="number" name="visit" class="form-control"
                               value="0" min="0">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Points</label>
                        <input type="number" name="point" class="form-control"
                               value="0" min="0">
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


<!-- EDIT MODAL -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <form method="post" action="<?= site_url('owner/members/update') ?>" class="modal-content">
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-header">
                <h5 class="modal-title">Edit Member</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input id="edit_name" name="name" class="form-control mb-2" required>
                <input id="edit_contact" name="contact" class="form-control mb-2" required>
                <input id="edit_visit" name="visit" type="number" class="form-control mb-2">
                <input id="edit_point" name="point" type="number" class="form-control mb-2">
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
function editMember(id, name, contact, visit, point) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_contact').value = contact;
    document.getElementById('edit_visit').value = visit;
    document.getElementById('edit_point').value = point;
}
</script>

</body>
</html>
