<div class="content">
    <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2 gap-3">
        <div class="flex-grow-1">
            <h1 class="h3 py-1 mb-0">Elaun Lebih Masa</h1>
        </div>
        <ol class="breadcrumb breadcrumb-alt">
            <li class="breadcrumb-item">
                <a class="link-fx" href="<?= route('dashboard') ?>">Dashboard</a>
            </li>
            <li class="breadcrumb-item" aria-current="page">Tuntutan Baharu</li>
        </ol>
    </div>
</div>

<div class="content content-full">

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">Senarai Tuntutan Baharu</h3>
            <?php if (can('create', \App\Models\Ot::class)) : ?>
                <div class="block-options">
                    <a class="btn-block-option" href="<?= route('overtimes.create') ?>">
                        <i class="fa fa-fw fa-plus opacity-50"></i>
                        <span class="d-none d-sm-inline">Tuntutan Baharu</span>
                    </a>
                </div>
            <?php endif ?>
        </div>
        <div class="block-content block-content-full fs-sm">

            <table class="table table-bordered table-vcenter js-dataTable-simple">
                <thead class="table-active">
                    <tr>
                        <th width="1%" class="text-center">#</th>
                        <!-- <th width="29%">PEMOHON</th> -->
                        <th width="59%">BULAN</th>
                        <!-- <th width="15%" class="text-center">TUNTUTAN (RM)</th> -->
                        <th width="15%" class="text-center">STATUS</th>
                        <th width="15%" class="text-center">TARIKH DRAF</th>
                        <th width="10%" class="text-center">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($overtimes as $key => $overtime) : ?>
                        <tr>
                            <td class="text-center"><?= $key + 1; ?>.</td>
                            <!-- <td>
                                <div><?= $overtime->staff->nama ?></div>
                                <span class="text-muted fst-italic"><?= $overtime->nogaji ?> - <?= $overtime->bahagian ?></span>
                            </td> -->
                            <td>
                                <?= strtoupper($overtime->monthYear) ?>
                                <?php if ($overtime->status_tuntutan === \App\Enums\Status::PEMBETULAN && $overtime->catatan_admin) : ?>
                                    <div class="mt-1 text-danger fst-italic"><?= $overtime->catatan_admin ?></div>
                                <?php endif ?>
                            </td>
                            <!-- <td class="text-center"><?= number_format($overtime->jumlah_tuntutan, 2) ?></td> -->
                            <td class="text-center"><?= $overtime->status_tuntutan->badge() ?></td>
                            <td class="text-center"><?= $overtime->semasa ?? '-' ?></td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-toggle="dropdown">
                                        <i class="fa fa-fw fa-ellipsis"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="<?= route('overtimes.tasks.index', ['overtime' => $overtime->id]) ?>">
                                            <i class="fa fa-fw fa-eye opacity-50 me-1"></i> Lihat
                                        </a>
                                        <a class="dropdown-item" href="<?= route('overtimes.check', ['overtime' => $overtime->id]) ?>">
                                            <i class="fa fa-fw fa-check opacity-50 me-1"></i> Semak
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <form action="<?= route('overtimes.destroy', ['overtime' => $overtime->id]) ?>" method="POST" onsubmit="return confirm('Adakah anda pasti untuk memadam rekod ini?');">
                                            <?= method('DELETE') ?>
                                            <button type="submit" class="dropdown-item">
                                                <i class="fa fa-fw fa-trash-can opacity-50 me-1 text-danger"></i> Padam
                                            </button>
                                        </form>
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