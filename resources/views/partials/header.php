<header id="page-header">

    <div class="content-header">

        <div class="space-x-1">
            <button type="button" class="btn btn-alt-secondary" data-toggle="layout" data-action="sidebar_toggle">
                <i class="fa fa-fw fa-bars"></i>
            </button>
        </div>

        <div class="space-x-1">

            <a class="btn btn-alt-primary" href="">
                <i class="fa fa-user-group opacity-50 me-1"></i>
                <span class="d-none d-sm-inline-block">Panel Pegawai</span>
            </a>

            <a class="btn btn-alt-primary" href="">
                <i class="fa fa-user-check opacity-50 me-1"></i>
                <span class="d-none d-sm-inline-block">Panel Pentadbir</span>
            </a>

            <div class="dropdown d-inline-block">
                <button type="button" class="btn btn-alt-secondary" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-fw fa-user-circle d-sm-none"></i>
                    <span class="d-none d-sm-inline-block"><?= displayName(user()->nama) ?></span>
                    <i class="fa fa-fw fa-angle-down opacity-50 ms-1"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="page-header-user-dropdown">
                    <div class="p-2">
                        <button class="dropdown-item d-flex justify-content-between align-items-center" href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#settingModal">
                            Kata Laluan <i class="fa fa-fw fa-unlock opacity-50 ms-1"></i>
                        </button>
                        <div role="separator" class="dropdown-divider"></div>
                        <a class="dropdown-item d-flex justify-content-between align-items-center" href="<?= url('logout') ?>">
                            Log Keluar <i class="fa fa-fw fa-sign-out-alt opacity-50 text-danger ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

</header>