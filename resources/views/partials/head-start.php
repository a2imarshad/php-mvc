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