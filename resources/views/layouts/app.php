<!doctype html>
<html lang="<?= config('app.locale') ?>" class="remember-theme">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">

    <title><?= $title ?? '' ?> <?= isset($title) ? '|' : '' ?> <?= config('app.name') ?></title>

    <meta name="description" content="<?= config('app.desc') ?>">
    <meta name="author" content="AA">
    <meta name="robots" content="noindex, nofollow">

    <link rel="shortcut icon" href="<?= asset('favicons/favicon.png') ?>">
    <link rel="icon" type="image/png" sizes="192x192" href="<?= asset('favicons/favicon-192x192.png') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= asset('favicons/apple-touch-icon-180x180.png') ?>">

    <link rel="stylesheet" href="<?= asset('js/plugins/select2/css/select2.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('js/plugins/flatpickr/flatpickr.min.css') ?>">

    <link rel="stylesheet" href="<?= asset('js/plugins/datatables-bs5/css/dataTables.bootstrap5.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('js/plugins/datatables-responsive-bs5/css/responsive.bootstrap5.min.css') ?>">

    <?php stack('style'); ?>

    <link rel="stylesheet" id="css-main" href="<?= asset('css/dashmix.min.css') ?>">


    <?php if (auth()->activeRole() === 'kew') : ?>
        <link rel="stylesheet" id="css-theme" href="<?= asset('css/themes/xplay.min.css') ?>">
    <?php else : ?>
        <link rel="stylesheet" id="css-theme" href="<?= asset('css/themes/xmodern.min.css') ?>">
    <?php endif ?>

</head>

<body>

    <div id="page-container" class="sidebar-o <?= ($sidebar ?? '') === 'mini' ? 'sidebar-mini' : '' ?> sidebar-dark side-scroll page-header-fixed page-header-dark main-content-narrow">

        <?php partial('sidebar') ?>

        <?php partial('header') ?>

        <main id="main-container">

            <?= $viewContent; ?>

        </main>

        <footer id="page-footer" class="bg-body-light">
            <div class="content py-0">
                <div class="row fs-sm">
                    <div class="col-sm-6 text-center text-sm-start">
                        &copy; <?= now('Y') ?> <?= config('app.name') ?>
                    </div>
                </div>
            </div>
        </footer>

    </div>

    <script src="<?= asset('js/dashmix.app.min.js') ?>"></script>
    <script src="<?= asset('js/lib/jquery.min.js') ?>"></script>

    <script src="<?= asset('js/plugins/select2/js/select2.full.min.js') ?>"></script>
    <script src="<?= asset('js/plugins/flatpickr/flatpickr.min.js') ?>"></script>
    <script src="<?= asset('js/plugins/bootstrap-notify/bootstrap-notify.min.js') ?>"></script>

    <script src="<?= asset('js/plugins/datatables/dataTables.min.js') ?>"></script>
    <script src="<?= asset('js/plugins/datatables-bs5/js/dataTables.bootstrap5.min.js') ?>"></script>
    <script src="<?= asset('js/plugins/datatables-responsive/js/dataTables.responsive.min.js') ?>"></script>
    <script src="<?= asset('js/plugins/datatables-responsive-bs5/js/responsive.bootstrap5.min.js') ?>"></script>
    <script src="<?= asset('js/pages/datatables.min.js') ?>"></script>

    <script>
        Dashmix.helpersOnLoad(['jq-notify', 'jq-select2', 'js-flatpickr']);
    </script>

    <?php
    $icons = [
        'success' => 'fa-circle-check',
        'danger' => 'fa-circle-xmark',
    ];

    foreach (['success', 'danger'] as $type) {
        if ($msg = session()->getFlash($type)) {
            $icon = "fa fa-fw {$icons[$type]} me-1";
            ?>
            <script>
                Dashmix.helpers('jq-notify', {
                    type: <?php echo json_encode($type); ?>,
                    icon: <?php echo json_encode($icon); ?>,
                    message: <?php echo json_encode($msg); ?>,
                    align: 'center'
                });
            </script>
            <?php
            break;
        }
    }
    ?>

    <?php stack('script'); ?>

</body>

</html>