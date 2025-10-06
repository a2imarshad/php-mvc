<?php

$currentYear = (int) now('Y');

$years = range($currentYear, $currentYear - 2);
$year = isset($_GET['year']) ? (int) $_GET['year'] : $currentYear;

if (! in_array($year, $years, true))
    $year = $currentYear;

//update ot_id in ot_tugas
//separated by year to avoid timeout
// $claims = db()->get("SELECT * FROM ot_bulan WHERE tahun = :tahun", [
//     'tahun' => '2025',
// ]);

// foreach ($claims as $claim) {

//     db()->update('ot_tugas', [
//         'ot_id' => $claim->id,
//     ], [
//         'nogaji' => $claim->nogaji,
//         'bulan' => $claim->bulan,
//         'tahun' => $claim->tahun,
//     ]);

// }

//update ot_id in ot_bayaran
// $jobs = db()->get("SELECT * FROM ot_tugas");

// foreach ($jobs as $job) {

//     db()->update('ot_bayaran', [
//         'ot_id' => $job->ot_id,
//     ], [
//         'ot_tugas_id' => $job->id,
//     ]);

// }

//update ot_id in upload
// $claims = db()->get("SELECT * FROM ot_bulan");

// foreach ($claims as $claim) {

//     db()->execute("UPDATE upload SET ot_id = :ot_id WHERE nogaji = :nogaji AND bulan = :bulan AND tahun = :tahun AND jenis LIKE 'ot_%'", [
//         'ot_id' => $claim->id,
//         'nogaji' => $claim->nogaji,
//         'bulan' => $claim->bulan,
//         'tahun' => $claim->tahun,
//     ]);
// }

//update ma_bulan_id in upload
// $claims = db()->get("SELECT * FROM ma_bulan");

// foreach ($claims as $claim) {

//     db()->execute("UPDATE upload SET ma_bulan_id = :ma_bulan_id WHERE nogaji = :nogaji AND bulan = :bulan AND tahun = :tahun AND jenis LIKE 'ma_%'", [
//         'ma_bulan_id' => $claim->id,
//         'nogaji' => $claim->nogaji,
//         'bulan' => $claim->bulan,
//         'tahun' => $claim->tahun,
//     ]);
// }
// dump(session()->all());
?>

<div class="content">
    <div class="d-flex flex-column flex-md-row justify-content-md-between align-items-md-center py-2 text-center text-md-start">
        <div class="flex-grow-1">
            <h1 class="h3 py-1 mb-0">
                Dashboard
            </h1>
        </div>
        <div class="dropdown mt-3 mt-md-0">
            <button type="button" class="btn btn-alt-secondary" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fa fa-fw fa-calendar-alt opacity-50"></i>
                <span class="text-muted">Tahun:</span> <?= $year ?>
                <i class="fa fa-fw fa-angle-down"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end">
                <?php foreach ($years as $y) : ?>
                    <a class="dropdown-item <?= $year === $y ? 'active fw-semibold' : '' ?>" href="<?= url("dashboard?year=$y") ?>">
                        <?= $y ?>
                    </a>
                    <?php if ($y === $currentYear) : ?>
                        <div class="dropdown-divider"></div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>