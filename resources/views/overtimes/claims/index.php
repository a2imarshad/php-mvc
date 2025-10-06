<div class="content">
    <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2 gap-3">
        <div class="flex-grow-1">
            <h1 class="h3 py-1 mb-0">Tuntutan Bayaran</h1>
        </div>
        <ol class="breadcrumb breadcrumb-alt">
            <li class="breadcrumb-item">
                <a class="link-fx" href="<?= route('overtimes.index') ?>"><?= $overtime->monthYear ?></a>
            </li>
            <li class="breadcrumb-item">
                <a class="link-fx" href="<?= route('overtimes.tasks.index', ['overtime' => $overtime->id]) ?>">Arahan Kerja</a>
            </li>
            <li class="breadcrumb-item" aria-current="page">Tuntutan Bayaran</li>
        </ol>
    </div>
</div>

<div class="content content-full">

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">Senarai Tuntutan Bayaran</h3>
            <div class="block-options">
                <a class="btn-block-option" href="<?= route('overtimes.claims.create', ['overtime' => $overtime->id, 'task' => $task->id]) ?>">
                    <i class="fa fa-fw fa-plus opacity-50"></i>
                    <span class="d-none d-sm-inline">Tuntutan Bayaran</span>
                </a>
            </div>
        </div>
        <div class="block-content block-content-full fs-sm">

            <h2 class="content-heading fs-base text-truncate">
                <i class="si si-briefcase me-1"></i> <?= $task->tugas ?>
                <span class="fs-sm text-muted"><?= $task->tarikh ?></span>
            </h2>

            <table class="table table-bordered table-vcenter js-dataTable-simple">
                <thead class="table-active">
                    <tr>
                        <th width="12%" class="text-center">TARIKH</th>
                        <th width="10%" class="text-center">HARI</th>
                        <th width="20%" class="text-center">KERJA BIASA</th>
                        <th width="20%" class="text-center">LEBIH MASA</th>
                        <th width="14%" class="text-center">JAM SIANG</th>
                        <th width="14%" class="text-center">JAM MALAM</th>
                        <th width="10%" class="text-center">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($claims as $key => $claim) : ?>
                        <tr>
                            <td class="text-center"><?= $claim->tarikh ?></td>
                            <td class="text-center"><?= $claim->hari->badge() ?></td>
                            <td class="text-center"><?= $claim->hour->waktu_kerja ?></td>
                            <td class="text-center">
                                <span class="text-success fw-medium">
                                    <?= $claim->mula.' - '.$claim->tamat ?>
                                </span>
                                <?php if ($claim->sebagai) : ?>
                                    <div class="mt-1">
                                        <?= $claim->sebagai->badge() ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center"><?= formatHourMinute($claim->jam_siang) ?></td>
                            <td class="text-center"><?= formatHourMinute($claim->jam_malam) ?></td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-toggle="dropdown">
                                        <i class="fa fa-fw fa-ellipsis"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="<?= route('overtimes.claims.edit', ['overtime' => $overtime->id, 'task' => $task->id, 'claim' => $claim->id]) ?>">
                                            <i class="fa fa-fw fa-edit opacity-50 me-1"></i> Sunting
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <form action="<?= route('overtimes.claims.destroy', ['overtime' => $overtime->id, 'task' => $task->id, 'claim' => $claim->id]) ?>" method="POST" onsubmit="return confirm('Adakah anda pasti untuk memadam rekod ini?');">
                                            <?= method('DELETE') ?>
                                            <button type="submit" class="dropdown-item" name="destroy">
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