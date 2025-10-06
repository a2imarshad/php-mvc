<div class="content">
    <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2 gap-3">
        <div class="flex-grow-1">
            <h1 class="h3 py-1 mb-0">Arahan Kerja</h1>
        </div>
        <ol class="breadcrumb breadcrumb-alt">
            <li class="breadcrumb-item">
                <a class="link-fx" href="<?= route('overtimes.index') ?>"><?= $overtime->monthYear ?></a>
            </li>
            <li class="breadcrumb-item" aria-current="page">Arahan Kerja</li>
            <li class="breadcrumb-item">
                <a class="link-fx" href="<?= route('overtimes.check', ['overtime' => $overtime->id]) ?>">Semak Tuntutan</a>
            </li>
        </ol>
    </div>
</div>

<div class="content content-full">

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">Senarai Arahan Kerja</h3>
            <div class="block-options">
                <a class="btn-block-option" href="<?= route('overtimes.tasks.create', ['overtime' => $overtime->id]) ?>">
                    <i class="fa fa-fw fa-plus opacity-50"></i>
                    <span class="d-none d-sm-inline">Arahan Kerja</span>
                </a>
            </div>
        </div>
        <div class="block-content block-content-full fs-sm">

            <table class="table table-bordered table-vcenter js-dataTable-simple">
                <thead class="table-active">
                    <tr>
                        <th width="1%" class="text-center">#</th>
                        <th width="19%">TARIKH</th>
                        <th width="55%">JENIS TUGAS</th>
                        <th width="15%" class="text-center">TUNTUTAN (RM)</th>
                        <th width="10%" class="text-center">TINDAKAN</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $key => $task) : ?>
                        <tr>
                            <td class="text-center"><?= $key + 1; ?>.</td>
                            <td><?= strtoupper($task->tarikh) ?></td>
                            <td>
                                <?= $task->tugas ?>
                                <?php if (! $task->memo) : ?>
                                    <div class="mt-1">
                                        <span class="fs-xs fw-semibold py-1 badge bg-danger-light text-danger">Tiada Memo Arahan Kerja</span>
                                    </div>
                                <?php endif ?>
                            </td>
                            <td class="text-center"><?= number_format($task->total_tuntutan, 2) ?></td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-toggle="dropdown">
                                        <i class="fa fa-fw fa-ellipsis"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a class="dropdown-item" href="<?= route('overtimes.claims.index', ['overtime' => $overtime->id, 'task' => $task->id]) ?>">
                                            <i class="fa fa-fw fa-eye opacity-50 me-1"></i> Lihat
                                        </a>
                                        <a class="dropdown-item" href="<?= route('overtimes.tasks.edit', ['overtime' => $overtime->id, 'task' => $task->id]) ?>">
                                            <i class="fa fa-fw fa-edit opacity-50 me-1"></i> Sunting
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <form action="<?= route('overtimes.tasks.destroy', ['overtime' => $overtime->id, 'task' => $task->id]) ?>') ?>" method="POST" onsubmit="return confirm('Adakah anda pasti untuk memadam rekod ini?');">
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