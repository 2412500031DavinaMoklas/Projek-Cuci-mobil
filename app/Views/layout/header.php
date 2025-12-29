<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menu Utama</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>


        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">

                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('/') ?>">
                        <i class="bi bi-house-door"></i> Home
                    </a>
                </li>

                <!-- Master Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button"
                       data-bs-toggle="dropdown">
                        <i class="bi bi-database"></i> Master
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="<?= site_url('owner/layanan') ?>">
                                Layanan
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="<?= site_url('owner/users') ?>">
                                Users
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Transaksi Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button"
                       data-bs-toggle="dropdown">
                        <i class="bi bi-cash-stack"></i> Transaksi
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item" href="<?= site_url('transaksi') ?>">
                                Input Transaksi
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>

            <!-- Right Menu -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?= site_url('logout') ?>">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>

    </div>
</nav>
