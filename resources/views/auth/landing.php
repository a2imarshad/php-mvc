<div id="page-container" class="sidebar-dark side-scroll page-header-fixed main-content-boxed">

    <nav id="sidebar" aria-label="Main Navigation">
        <div class="bg-header-dark">
            <div class="content-header bg-white-5">
                <a class="fw-semibold text-white tracking-wide" href="">
                    <span class="smini-visible">
                        <?= substr(config('app.firstname'), 0, 1) ?><span class="opacity-75"><?= substr(config('app.lastname'), 0, 1) ?></span>
                    </span>
                    <span class="smini-hidden">
                        <?= config('app.firstname') ?><span class="opacity-75"><?= config('app.lastname') ?></span>
                    </span>
                </a>
                <div>
                    <button type="button" class="btn btn-sm btn-alt-secondary d-lg-none" data-toggle="layout" data-action="sidebar_close">
                        <i class="fa fa-times-circle"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="js-sidebar-scroll">
            <div class="content-side">
                <ul class="nav-main">
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="<?= asset('user-manual.pdf') ?>" target="_blank">
                            <i class="nav-main-link-icon fa fa-home"></i>
                            <span class="nav-main-link-name">Manual Pengguna</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link" href="<?= url('login') ?>">
                            <i class="nav-main-link-icon fa fa-sign-in-alt"></i>
                            <span class="nav-main-link-name">Log Masuk</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header id="page-header" class="border-bottom">

        <div class="content-header">
            <div class="d-flex align-items-center">
                <a class="fs-lg fw-semibold text-dark" href="">
                    <img src="<?= asset('images/jata-perda.png') ?>" alt="logo-perda" height="35">
                </a>
            </div>

            <div class="d-flex align-items-center">
                <div class="d-none d-lg-block">
                    <ul class="nav-main nav-main-horizontal nav-main-hover">
                        <li class="nav-main-item">
                            <a class="nav-main-link" href="<?= asset('user-manual.pdf') ?>" target="_blank">
                                <i class=" nav-main-link-icon fa fa-book"></i>
                                <span class="nav-main-link-name">Manual Pengguna</span>
                            </a>
                        </li>
                        <li class="nav-main-item">
                            <a class="nav-main-link" href="<?= url('login') ?>">
                                <i class="nav-main-link-icon fa fa-sign-in-alt"></i>
                                <span class="nav-main-link-name">Log Masuk</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <button type="button" class="btn btn-alt-secondary d-lg-none ms-1" data-toggle="layout" data-action="sidebar_toggle">
                    <i class="fa fa-fw fa-bars"></i>
                </button>
            </div>
        </div>

    </header>

    <main id="main-container" class="bg-body-extra-light justify-content-center">

        <div class="hero overflow-hidden h-100">
            <div class="hero-inner">
                <div class="content content-full">
                    <div class="row pt-4 pt-lg-0">
                        <div class="col-lg-5 order-2 order-lg-1">
                            <img class="img-fluid rounded" src="<?= asset('images/landing.png') ?>" alt="Landing Image">
                        </div>
                        <div class="col-lg-6 offset-lg-1 d-lg-flex align-items-lg-center order-1 order-lg-2">
                            <div>
                                <h1 class="h2 text-dark fw-bold mb-3">
                                    <?= config('app.name') ?>
                                </h1>
                                <p class="fs-4 text-muted mb-4">
                                    <span class="fw-semibold"><?= config('app.desc') ?></span> dibangunkan untuk memudahkan warga PERDA membuat permohonan tuntutan elaun secara atas talian.
                                </p>
                                <div>
                                    <a class="btn btn-primary px-3 py-2 my-1" href="<?= route('auth.create') ?>">
                                        <i class="fa fa-fw fa-sign-in-alt opacity-50 me-1"></i> Log Masuk
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <footer id="page-footer" class="footer-static bg-body-extra-light border-top">

        <div class="content py-4">
            <div class="row fs-sm">
                <div class="col-sm-6 order-sm-2 mb-3 mb-sm-0 text-center text-sm-end">
                    <ul class="list-inline mb-0">
                        <li class="list-inline-item">
                            <a class="text-muted" href="https://www.perda.gov.my" data-bs-toggle="tooltip" title="Web Rasmi PERDA" target="_blank">
                                <i class="fa fa-fw fa-globe"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a class="text-muted" href="https://www.facebook.com/officialperda" data-bs-toggle="tooltip" title="Facebook Rasmi PERDA" target="_blank">
                                <i class="fa-brands fa-fw fa-facebook"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a class="text-muted" href="https://www.tiktok.com/@officialperda" data-bs-toggle="tooltip" title="Tiktok Rasmi PERDA" target="_blank">
                                <i class="fa-brands fa-fw fa-tiktok"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a class="text-muted" href="javascript:void(0)" data-bs-toggle="tooltip" title="Instagram Rasmi PERDA">
                                <i class="fa-brands fa-fw fa-instagram"></i>
                            </a>
                        </li>
                        <li class="list-inline-item">
                            <a class="text-muted" href="https://www.youtube.com/@officialperda" data-bs-toggle="tooltip" title="Youtube Rasmi PERDA" target="_blank">
                                <i class="fa-brands fa-fw fa-youtube"></i>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="col-sm-6 order-sm-1 text-center text-sm-start">
                    <span class="text-muted">&copy; <?= now('Y') ?> <?= config('app.name') ?></span>
                </div>
            </div>
        </div>

    </footer>

</div>