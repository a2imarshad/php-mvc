<!DOCTYPE html>
<html lang="<?= config('app.locale') ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">

    <title><?= $title ?? '' ?> <?= isset($title) ? '|' : '' ?> <?= config('app.name') ?></title>

    <meta name="description" content="<?= config('app.desc') ?>">
    <meta name="author" content="AA">
    <meta name="robots" content="noindex, nofollow">

    <link rel="shortcut icon" href="<?= asset('favicons/favicon.png') ?>">
    <link rel="icon" sizes="192x192" href="<?= asset('favicons/favicon-192x192.png') ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= asset('favicons/apple-touch-icon-180x180.png') ?>">

    <link rel="stylesheet" id="css-main" href="<?= asset('css/dashmix.min.css') ?>">

</head>

<body>

    <?php include $viewFile; ?>

    <script src="<?= asset('js/dashmix.app.min.js') ?>"></script>
    <script src="<?= asset('js/lib/jquery.min.js') ?>"></script>

</body>

</html>