<aside
    id="sidebarMenu"
    class="bg-dark text-white"
    style="
        position: fixed;
        top: 0;
        left: 0;
        width: 240px;
        height: 100vh;
        overflow-y: auto;
        z-index: 1000;
    "
>
    <div class="d-flex flex-column h-100">

        <div class="p-3 border-bottom border-secondary text-center">
            <h5 class="mb-0">Wishy Washy</h5>
            <small>Car Wash System</small>
        </div>

        <?php
            $uri1 = service('uri')->getSegment(1);
            $uri2 = service('uri')->getSegment(2);
        ?>

        <ul class="nav nav-pills flex-column px-2 mt-3 gap-1">

            <li class="nav-item">
                <a class="nav-link <?= $uri1 === 'dashboard' ? 'active' : 'text-white-50' ?>"
                   href="<?= site_url('dashboard') ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link <?= $uri1 === 'transaksi' ? 'active' : 'text-white-50' ?>"
                   href="<?= site_url('transaksi') ?>">
                    <i class="bi bi-cart me-2"></i> Transactions
                </a>
            </li>

            <?php if (session()->get('role') === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $uri2 === 'members' ? 'active' : 'text-white-50' ?>"
                       href="<?= site_url('owner/members') ?>">
                        <i class="bi bi-people me-2"></i> Members
                    </a>
                </li>
            <?php endif; ?>

            <?php if (session()->get('role') === 'owner'): ?>
                <li class="nav-item text-uppercase small text-secondary px-2 mt-3">
                    Management
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $uri2 === 'layanan' ? 'active' : 'text-white-50' ?>"
                       href="<?= site_url('owner/layanan') ?>">
                        <i class="bi bi-droplet me-2"></i> Services
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $uri2 === 'members' ? 'active' : 'text-white-50' ?>"
                       href="<?= site_url('owner/members') ?>">
                        <i class="bi bi-people me-2"></i> Members
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $uri2 === 'users' ? 'active' : 'text-white-50' ?>"
                       href="<?= site_url('owner/users') ?>">
                        <i class="bi bi-person-badge me-2"></i> Staff
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $uri2 === 'inventory' ? 'active' : 'text-white-50' ?>"
                       href="<?= site_url('owner/inventory') ?>">
                        <i class="bi bi-box me-2"></i> Inventory
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link <?= $uri2 === 'laporan' ? 'active' : 'text-white-50' ?>"
                       href="<?= site_url('owner/laporan') ?>">
                        <i class="bi bi-bar-chart me-2"></i> Reports
                    </a>
                </li>
            <?php endif; ?>
        </ul>

        <div class="mt-auto p-3 border-top border-secondary">
            <div class="dropdown">
                <a class="text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle me-2"></i><?= esc(session('username')) ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark">
                    <li><span class="dropdown-item-text"><?= ucfirst(session('role')) ?></span></li>
                
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="<?= site_url('logout') ?>">Sign Out</a></li>
                </ul>
            </div>
            
        </div>

    </div>
</aside>
