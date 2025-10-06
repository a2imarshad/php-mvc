<div class="content">
    <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2 gap-3">
        <div class="flex-grow-1">
            <h1 class="h3 py-1 mb-0">Elaun Lebih Masa</h1>
        </div>
        <ol class="breadcrumb breadcrumb-alt">
            <li class="breadcrumb-item">
                <a class="link-fx" href="<?= route('dashboard') ?>">Dashboard</a>
            </li>
            <li class="breadcrumb-item" aria-current="page">Rekod Tuntutan</li>
        </ol>
    </div>
</div>

<div class="content content-full">

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">Senarai Rekod Tuntutan</h3>
            <div class="block-options">
                <button type="button" class="btn-block-option" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-fw fa-calendar-alt opacity-50"></i>
                    <span class="fw-medium"><?= $selectedYear ?></span>
                    <i class="fa fa-fw fa-angle-down"></i>
                </button>
                <div class="dropdown-menu dropdown-menu-end">
                    <?php foreach ($years as $year) : ?>
                        <a class="dropdown-item <?= $year == $selectedYear ? 'active fw-semibold' : '' ?>" href="<?= route('overtime_records.index', ['year' => $year]) ?>">
                            <?= $year ?>
                        </a>
                        <?php if ($year === $currentYear) : ?>
                            <div class="dropdown-divider"></div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <div class="block-content block-content-full fs-sm">

            <table class="table table-bordered table-vcenter js-dataTable-simple">
                <thead class="table-active">
                    <tr>
                        <th width="1%" class="text-center">#</th>
                        <th width="15%">BULAN</th>
                        <th width="15%" class="text-center">TUNTUTAN (RM)</th>
                        <th width="14%" class="text-center">PERATUS (%)</th>
                        <th width="15%" class="text-center">STATUS</th>
                        <th width="15%" class="text-center">TARIKH HANTAR</th>
                        <th width="15%" class="text-center">TARIKH BKEW</th>
                        <th width="10%" class="text-center">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($overtimes as $key => $overtime) : ?>
                        <tr>
                            <td class="text-center"><?= $key + 1; ?>.</td>
                            <td><?= strtoupper($overtime->monthYear) ?></td>
                            <td class="text-center"><?= number_format($overtime->jumlah_tuntutan, 2) ?></td>
                            <td class="text-center"><?= number_format($overtime->peratus_tuntutan, 2) ?></td>
                            <td class="text-center"><?= $overtime->status_tuntutan->badge() ?></td>
                            <td class="text-center"><?= $overtime->semasa_hantar ?? $overtime->semasa ?></td>
                            <td class="text-center"><?= $overtime->semasa_admin ?? '-' ?></td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-toggle="dropdown">
                                        <i class="fa fa-fw fa-ellipsis"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="<?= route('overtime_records.show', ['year' => $overtime->tahun, 'overtime' => $overtime->id]) ?>">
                                            <i class="fa fa-fw fa-eye opacity-50 me-1"></i> Lihat
                                        </a>
                                        <?php if (can('return', $overtime)) : ?>
                                            <div class="dropdown-divider"></div>
                                            <form action="<?= route('overtimes.return', ['overtime' => $overtime->id]) ?>" method="POST" onsubmit="return confirm('Adakah anda pasti untuk membetulkan tuntutan ini?');">
                                                <?= method('PATCH') ?>
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fa fa-fw fa-edit opacity-50 me-1 text-danger"></i> Pembetulan
                                                </button>
                                            </form>
                                        <?php endif ?>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>

        </div>
    </div>

</div>