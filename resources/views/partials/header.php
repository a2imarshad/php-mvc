<header id="page-header">

    <div class="content-header">

        <div class="space-x-1">
            <button type="button" class="btn btn-alt-secondary" data-toggle="layout" data-action="sidebar_toggle">
                <i class="fa fa-fw fa-bars"></i>
            </button>
        </div>

        <div class="space-x-1">

            <!-- <a class="btn btn-alt-primary" href="">
                <i class="fa fa-user-group opacity-50 me-1"></i>
                <span class="d-none d-sm-inline-block">Panel Pegawai</span>
            </a>

            <a class="btn btn-alt-primary" href="">
                <i class="fa fa-user-check opacity-50 me-1"></i>
                <span class="d-none d-sm-inline-block">Panel Pentadbir</span>
            </a> -->

            <div class="dropdown d-inline-block">
                <button type="button" class="btn btn-alt-secondary" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-fw fa-user-circle d-sm-none"></i>
                    <span class="d-none d-sm-inline-block"><?= displayName(auth()->user()->nama) ?></span>
                    <i class="fa fa-fw fa-angle-down opacity-50 ms-1"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="page-header-user-dropdown">
                    <div class="rounded-top text-center p-3 border-bottom bg-body-light">
                        <div class="text-muted fs-sm">Log masuk sebagai : </div>
                        <div>
                            <?= roleName(auth()->activeRole()) ?>
                        </div>
                    </div>
                    <div class="p-2">
                        <?php if (auth()->user()->isAdmin()) : ?>
                            <form action="<?= route('auth.update') ?>" method="POST">

                                <input type="hidden" name="role" value="<?= auth()->activeRole() === 'kew' ? 'user' : 'kew' ?>">

                                <button type="submit" class="dropdown-item d-flex justify-content-between align-items-center">
                                    Tukar Peranan <i class="fa fa-fw fa-rotate opacity-50 ms-1"></i>
                                </button>
                            </form>
                            <div role="separator" class="dropdown-divider"></div>
                        <?php endif ?>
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

            <div class="dropdown d-inline-block">
                <button type="button" class="btn btn-alt-secondary" id="page-header-user-dropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-fw fa-user-circle d-sm-none"></i>
                    <span class="d-none d-sm-inline-block"><?= displayName(auth()->user()->nama) ?></span>
                    <i class="fa fa-fw fa-angle-down opacity-50 ms-1"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end p-0" aria-labelledby="page-header-user-dropdown">
                    <div class="rounded-top bg-body-light text-center">
                        <div class="p-2">
                            <img class="img-avatar img-avatar-thumb p-1 bg-gray" src="<?= auth()->user()->staff->avatar ?>" alt="">
                        </div>
                        <div class="p-2 bg-primary-dark">
                            <a class="text-white fw-medium" href="be_pages_generic_profile.html"><?= displayName(auth()->user()->nama) ?></a>
                            <div class="text-white-75"><?= roleName(auth()->activeRole()) ?></div>
                        </div>
                    </div>
                    <div class="p-2">
                        <a class="dropdown-item d-flex justify-content-between align-items-center" href="javascript:void(0)">
                            Profil
                            <i class="fa fa-fw fa-user opacity-50 ms-1"></i>
                        </a>
                        <div role="separator" class="dropdown-divider"></div>
                        <a class="dropdown-item d-flex justify-content-between align-items-center" href="javascript:void(0)">
                            Tetapan
                            <i class="fa fa-fw fa-cog opacity-50 ms-1"></i>
                        </a>
                        <div role="separator" class="dropdown-divider"></div>
                        <a class="dropdown-item d-flex justify-content-between align-items-center" href="<?= url('logout') ?>">
                            Log Keluar
                            <i class="fa fa-fw fa-sign-out-alt text-danger ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

</header>