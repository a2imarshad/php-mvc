<div class="content">
    <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2 gap-3">
        <div class="flex-grow-1">
            <h1 class="h3 py-1 mb-0">Arahan Kerja</h1>
        </div>
        <ol class="breadcrumb breadcrumb-alt">
            <li class="breadcrumb-item">
                <a class="link-fx" href="<?= route('overtimes.index') ?>"><?= $overtime->monthYear ?></a>
            </li>
            <li class="breadcrumb-item">
                <a class="link-fx" href="<?= route('overtimes.tasks.index', ['overtime' => $overtime->id]) ?>">Arahan Kerja</a>
            </li>
            <li class="breadcrumb-item" aria-current="page">Sunting</li>
        </ol>
    </div>
</div>

<div class="content content-full">

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">Sunting Arahan Kerja</h3>
        </div>
        <div class="block-content">

            <form action="<?= route('overtimes.tasks.update', ['overtime' => $overtime->id, 'task' => $task->id]) ?>" method="POST">
                <?= method('PATCH') ?>
                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label pt-0" for="tugas">Jenis Tugasan <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <textarea class="form-control text-uppercase <?= error_class('tugas') ?>" name="tugas" id="tugas" rows="3"><?= old('tugas', $task->tugas) ?></textarea>
                        <?= error_feedback('tugas') ?>
                    </div>
                </div>
                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label pt-0" for="mula">Tarikh Mula <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input class="js-flatpickr form-control <?= error_class('mula') ?>" type="text" name="mula" id="mula" value="<?= old('mula', formatDate($task->tarikh_mula)) ?>" data-date-format="d/m/Y" data-allow-input="true" autocomplete="off">
                        <small class="form-text">Tarikh mula keseluruhan untuk satu arahan kerja</small>
                        <?= error_feedback('mula') ?>
                    </div>
                </div>
                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label pt-0" for="tamat">Tarikh Tamat <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input class="js-flatpickr form-control <?= error_class('tamat') ?>" type="text" name="tamat" id="tamat" value="<?= old('tamat', formatDate($task->tarikh_tamat)) ?>" data-date-format="d/m/Y" data-allow-input="true" autocomplete="off">
                        <small class="form-text">Tarikh tamat keseluruhan untuk satu arahan kerja</small>
                        <?= error_feedback('tamat') ?>
                    </div>
                </div>
                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label pt-0">Memo Arahan Kerja <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <div class="space-x-2">
                            <?php $oldMemo = old('memo', $task->memo) ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="memo" id="memo-1" value="1" <?= checked($oldMemo, 1) ?>>
                                <label class="form-check-label" for="memo-1">ADA</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="memo" id="memo-2" value="0" <?= checked($oldMemo, 0) ?>>
                                <label class="form-check-label" for="memo-2">TIADA</label>
                            </div>
                        </div>
                        <?= error_feedback('memo') ?>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-sm-9 ms-auto">
                        <button type="submit" class="btn btn-alt-primary">
                            <i class="fa fa-fw fa-circle-check opacity-50 me-1"></i> Simpan
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

</div>