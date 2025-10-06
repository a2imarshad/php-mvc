<?php
partial('head-start', ['title' => 'Elaun Perjalanan']);
partial('head-end');
?>

<div class="content content-full">
    <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
        <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">Icon Packs</h1>
        <button type="button" class="btn btn-alt-primary">
            <i class="fa fa-fw fa-plus opacity-50"></i> Tambah
        </button>
        <!-- <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">Elements</li>
                <li class="breadcrumb-item active" aria-current="page">Icon Packs</li>
            </ol>
        </nav> -->
    </div>
</div>

<!-- <div class="bg-body-light"> -->
<div class="content content-full">
    <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
        <h1 class="flex-grow-1 fs-3 fw-semibold py-1 mb-0">Dashboard</h1>
        <button type="button" class="btn btn-alt-primary my-2">
            <i class="fa fa-fw fa-plus opacity-50"></i> Tambah
        </button>
    </div>
</div>
<!-- </div> -->

<!-- <div class="content">
    <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-center push">
        <h1 class="fs-3 py-1 fw-semibold mb-0">Elaun Perjalanan</h1>
        <div class="py-1 d-flex align-items-center justify-content-between gap-2">
            <button type="button" class="btn btn-alt-secondary px-3">
                <i class="fa fa-fw fa-calendar-alt opacity-50"></i>
                <span>Tahun : <?= date('Y') ?></span>
            </button>
        </div>
    </div>
</div> -->

<?php
partial('footer-start');
partial('footer-end');
?>