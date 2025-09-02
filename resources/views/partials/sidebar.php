<nav id="sidebar" aria-label="Main Navigation">

    <div class="bg-header-dark">
        <div class="content-header bg-white-5">

            <a class="fw-semibold text-white tracking-wide" href="">
                <span class="smini-visible">
                    <?= substr(config('app.firstname'), 0, 1) ?><span class="opacity-75"><?= substr(config('app.lastname'), 1, 1) ?></span>
                </span>
                <span class="smini-hidden">
                    <?= config('app.firstname') ?><span class="opacity-75"><?= config('app.lastname') ?></span>
                </span>
            </a>

            <div class="d-flex align-items-center gap-1">

                <div class="dropdown">
                    <button type="button" class="btn btn-sm btn-alt-secondary" id="sidebar-dark-mode-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="far fa-fw fa-moon" data-dark-mode-icon></i>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end smini-hide border-0" aria-labelledby="sidebar-dark-mode-dropdown">
                        <button type="button" class="dropdown-item d-flex align-items-center gap-2" data-toggle="layout" data-action="dark_mode_off" data-dark-mode="off">
                            <i class="far fa-sun fa-fw opacity-50"></i>
                            <span class="fs-sm fw-medium">Light</span>
                        </button>
                        <button type="button" class="dropdown-item d-flex align-items-center gap-2" data-toggle="layout" data-action="dark_mode_on" data-dark-mode="on">
                            <i class="far fa-moon fa-fw opacity-50"></i>
                            <span class="fs-sm fw-medium">Dark</span>
                        </button>
                    </div>
                </div>

                <button type="button" class="btn btn-sm btn-alt-secondary d-lg-none" data-toggle="layout" data-action="sidebar_close">
                    <i class="fa fa-times-circle"></i>
                </button>

            </div>

        </div>
    </div>

    <div class="js-sidebar-scroll">

        <div class="content-side mt-1">
            <ul class="nav-main">

                <li class="nav-main-heading">Utama</li>

                <li class="nav-main-item">
                    <a class="nav-main-link <?= isActive('dashboard') ?>" href="<?= url('dashboard') ?>">
                        <i class="nav-main-link-icon fa fa-location-arrow"></i>
                        <span class="nav-main-link-name">Dashboard</span>
                    </a>
                </li>

                <li class="nav-main-heading">Tuntutan</li>

                <li class="nav-main-item <?= isOpen(['travels', 'travel-records']) ?>">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-car"></i>
                        <span class="nav-main-link-name">Elaun Perjalanan</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link <?= isActive('travels') ?>" href="<?= url('travels') ?>">
                                <span class="nav-main-link-name">Tuntutan Baharu</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link <?= isActive('travel-records') ?>" href="<?= url('travel-records/'.now('Y')) ?>">
                                <span class="nav-main-link-name">Rekod Tuntutan</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-main-item <?= isOpen(['overtimes', 'overtimes-records']) ?>">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-briefcase"></i>
                        <span class="nav-main-link-name">Elaun Lebih Masa</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link <?= isActive('overtimes') ?>" href="<?= url('overtimes') ?>">
                                <span class="nav-main-link-name">Tuntutan Baharu</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link <?= isActive('overtime-records') ?>" href="<?= url('overtime-records/'.now('Y')) ?>">
                                <span class="nav-main-link-name">Rekod Tuntutan</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-main-item">
                    <a class="nav-main-link" href="report.php">
                        <i class="nav-main-link-icon fa fa-chart-column"></i>
                        <span class="nav-main-link-name">Laporan</span>
                    </a>
                </li>

                <li class="nav-main-heading">Kelulusan</li>

                <li class="nav-main-item">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-user-check"></i>
                        <span class="nav-main-link-name">Kelulusan Tuntutan</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link" href="ma_claims.php">
                                <span class="nav-main-link-name">Elaun Perjalanan</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link" href="ot_claims.php">
                                <span class="nav-main-link-name">Elaun Lebih Masa</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-main-item">
                    <a class="nav-main-link nav-main-link-submenu" data-toggle="submenu" aria-haspopup="true" aria-expanded="true" href="#">
                        <i class="nav-main-link-icon fa fa-user-clock"></i>
                        <span class="nav-main-link-name">Rekod Kelulusan</span>
                    </a>
                    <ul class="nav-main-submenu">
                        <li class="nav-main-item">
                            <a class="nav-main-link" href="ma_claims.php">
                                <span class="nav-main-link-name">Elaun Perjalanan</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link" href="ot_claims.php">
                                <span class="nav-main-link-name">Elaun Lebih Masa</span>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-main-heading">Tetapan</li>

                <li class="nav-main-item">
                    <a class="nav-main-link" href="report.php">
                        <i class="nav-main-link-icon fa fa-id-card"></i>
                        <span class="nav-main-link-name">Profil</span>
                    </a>
                </li>

                <li class="nav-main-item">
                    <a class="nav-main-link" href="report.php">
                        <i class="nav-main-link-icon fa fa-user-gear"></i>
                        <span class="nav-main-link-name">Pengguna</span>
                    </a>
                </li>

                <li class="nav-main-item">
                    <a class="nav-main-link" href="report.php">
                        <i class="nav-main-link-icon fa fa-calendar-check"></i>
                        <span class="nav-main-link-name">Cuti Umum</span>
                    </a>
                </li>

                <li class="nav-main-item">
                    <a class="nav-main-link" href="report.php">
                        <i class="nav-main-link-icon fa fa-file-word"></i>
                        <span class="nav-main-link-name">Borang</span>
                    </a>
                </li>

                <li class="nav-main-item">
                    <a class="nav-main-link" href="report.php">
                        <i class="nav-main-link-icon fa fa-cart-shopping"></i>
                        <span class="nav-main-link-name">Belanja Pelbagai</span>
                    </a>
                </li>

                <li class="nav-main-item">
                    <a class="nav-main-link" href="report.php">
                        <i class="nav-main-link-icon fa fa-file-invoice-dollar"></i>
                        <span class="nav-main-link-name">VOT</span>
                    </a>
                </li>

                <li class="nav-main-heading">Bantuan</li>

                <li class="nav-main-item">
                    <a class="nav-main-link" href="report.php">
                        <i class="nav-main-link-icon fa fa-file-word"></i>
                        <span class="nav-main-link-name">Dokumen Sokongan</span>
                    </a>
                </li>

                <li class="nav-main-item">
                    <a class="nav-main-link" href="report.php">
                        <i class="nav-main-link-icon fa fa-book"></i>
                        <span class="nav-main-link-name">Manual Pengguna</span>
                    </a>
                </li>

            </ul>
        </div>

    </div>

</nav>