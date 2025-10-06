<div class="content">
    <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2 gap-3">
        <div class="flex-grow-1">
            <h1 class="h3 py-1 mb-0">Elaun Lebih Masa</h1>
        </div>
        <ol class="breadcrumb breadcrumb-alt">
            <li class="breadcrumb-item">
                <a class="link-fx" href="<?= url('overtimes') ?>">Elaun Lebih Masa</a>
            </li>
            <li class="breadcrumb-item" aria-current="page">Tambah</li>
        </ol>
    </div>
</div>

<div class="content content-full">

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">Tambah Tuntutan Baharu</h3>
        </div>
        <div class="block-content">

            <form action="<?= route('overtimes.store') ?>" method="POST">
                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label" for="bulan">Bulan <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <?php $oldBulan = old('bulan'); ?>
                        <select class="js-select2 form-select <?= error_class('bulan') ?>" name="bulan" style="width: 100%;" data-placeholder="">
                            <option></option>
                            <?php foreach ($months as $month) : ?>
                                <option value="<?= $month->value ?>" <?= selected($oldBulan, $month->value) ?>><?= $month->label ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= error_feedback('bulan') ?>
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