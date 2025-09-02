<link rel="stylesheet" id="css-main" href="<?= asset('css/dashmix.min.css') ?>">

<?php if (isAdmin()) : ?>
  <link rel="stylesheet" id="css-theme" href="<?= asset('css/themes/xplay.min.css') ?>">
<?php endif ?>

</head>

<body>

  <div id="page-container" class="sidebar-o <?= ($sidebar ?? '') === 'mini' ? 'sidebar-mini' : '' ?> sidebar-dark side-scroll page-header-fixed page-header-dark main-content-narrow">

    <?php partials('sidebar') ?>

    <?php partials('header') ?>

    <main id="main-container">