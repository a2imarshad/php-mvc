<div id="page-container">

    <main id="main-container">

        <div class="hero-static d-flex align-items-center bg-body-dark">
            <div class="content">
                <div class="row justify-content-center push">
                    <div class="col-md-8 col-lg-6 col-xl-4">

                        <div class="block block-rounded mb-0">
                            <div class="block-content">
                                <div class="p-sm-3 px-lg-4 px-xxl-5 py-lg-5">

                                    <div class="text-center">
                                        <a class="h3 fw-bold text-dark" href="<?= route('auth.index') ?>">
                                            <?= config('app.name') ?>
                                        </a>
                                        <p class="text-uppercase tracking-wide fs-sm fw-medium text-muted mt-1">
                                            <?= config('app.desc') ?>
                                        </p>
                                    </div>

                                    <form action="<?= route('auth.store') ?>" method="POST">
                                        <div class="mb-4">
                                            <div class="input-group input-group-lg">
                                                <input type="text" class="form-control <?= error_class('username') ?>" name="username" id="username" value="<?= old('username') ?>" maxlength="12" placeholder="ID Pengguna">
                                                <span class="input-group-text">
                                                    <i class="fa fa-fw fa-user-circle"></i>
                                                </span>
                                            </div>
                                            <?= error_feedback('username') ?>
                                        </div>
                                        <div class="mb-4">
                                            <div class="input-group input-group-lg">
                                                <input type="password" class="form-control <?= error_class('password') ?>" name="password" id="password" placeholder="Kata Laluan">
                                                <span class="input-group-text">
                                                    <i class="fa fa-fw fa-asterisk"></i>
                                                </span>
                                            </div>
                                            <?= error_feedback('password') ?>
                                        </div>
                                        <?php if (session()->errors('failed')) : ?>
                                            <div class="mb-4">
                                                <?= error_feedback('failed') ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="mb-4">
                                            <button type="submit" class="btn btn-hero btn-primary w-100">
                                                <i class="fa-fw fa fa-sign-in-alt opacity-50 me-1"></i> Log Masuk
                                            </button>
                                            <p class="mt-3 d-flex flex-lg-row flex-column justify-content-lg-between gap-2">
                                                <a class="btn btn-sm btn-alt-secondary" href="<?php //route('auth.reset') ?>">
                                                    <i class="fa fa-exclamation-triangle opacity-50 me-1"></i> Terlupa Kata Laluan
                                                </a>
                                                <a class="btn btn-sm btn-alt-secondary" href="<?php //route('auth.register') ?>">
                                                    <i class="fa fa-plus opacity-50 me-1"></i> Daftar Akaun
                                                </a>
                                            </p>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </main>

</div>