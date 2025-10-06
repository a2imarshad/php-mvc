<?php push('style') ?>
<link rel="stylesheet" href="<?= asset('js/plugins/ion-rangeslider/css/ion.rangeSlider.css') ?>">
<?php endpush() ?>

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
            <li class="breadcrumb-item">
                <a class="link-fx" href="<?= route('overtimes.claims.index', ['overtime' => $overtime->id, 'task' => $task->id]) ?>">Tuntutan Bayaran</a>
            </li>
            <li class="breadcrumb-item" aria-current="page">Kemaskini</li>
        </ol>
    </div>
</div>

<div class="content content-full">

    <div class="block block-rounded">
        <div class="block-header block-header-default">
            <h3 class="block-title">Kemaskini Tuntutan Bayaran</h3>
        </div>
        <div class="block-content">

            <h2 class="content-heading fs-base text-truncate">
                <i class="si si-briefcase me-1"></i> <?= $task->tugas ?>
                <span class="fs-sm text-muted"><?= strtoupper($task->tarikh_locale) ?></span>
            </h2>

            <form action="<?= route('overtimes.claims.update', ['overtime' => $overtime->id, 'task' => $task->id, 'claim' => $claim->id]) ?>" method="POST">
                <?= method('PATCH') ?>
                <input type="hidden" name="start_time" id="start_time">
                <input type="hidden" name="end_time" id="end_time">

                <input type="hidden" name="masa_mula" value="<?= old('masa_mula') ?>">
                <input type="hidden" name="masa_tamat" value="<?= old('masa_tamat') ?>">
                <input type="hidden" name="jam_siang" value="<?= old('jam_siang') ?>">
                <input type="hidden" name="jam_malam" value="<?= old('jam_malam') ?>">
                <input type="hidden" name="jumlah_jam_siang" value="<?= old('jumlah_jam_siang') ?>">
                <input type="hidden" name="jumlah_jam_malam" value="<?= old('jumlah_jam_malam') ?>">
                <input type="hidden" name="hari" value="<?= old('hari') ?>">

                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label pt-0" for="tarikh">Tarikh Tuntutan <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input class="js-flatpickr form-control <?= error_class('tarikh') ?>" type="text" name="tarikh" id="tarikh" value="<?= old('tarikh', $claim->tarikh) ?>" data-date-format="d/m/Y" data-min-date="<?= $minDate ?>" data-max-date="<?= $maxDate ?>" data-allow-input="true" autocomplete="off">
                        <?= error_feedback('tarikh') ?>
                    </div>
                </div>

                <?php if ($overtime->staff->isJaga()) : ?>
                        <div class="row mb-4">
                            <label class="col-sm-3 col-form-label" for="hari">Jenis Hari <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <?php $oldHari = old('hari', $claim->hari->value); ?>
                                <select class="js-select2 form-select <?= error_class('hari') ?>" name="hari" id=" hari" style="width: 100%;" data-placeholder="">
                                    <option></option>
                                    <?php foreach ($days as $day) : ?>
                                            <option value="<?= $day->value ?>" <?= selected($oldHari, $day->value) ?>><?= $day->label() ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?= error_feedback('hari') ?>
                            </div>
                        </div>
                <?php endif ?>

                <?php if ($overtime->staff->isPemandu()) : ?>
                        <div class="row mb-4">
                            <label class="col-sm-3 col-form-label" for="sebagai">Bertugas Sebagai <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <?php $oldSebagai = old('sebagai', $claim->sebagai->value); ?>
                                <select class="js-select2 form-select <?= error_class('sebagai') ?>" name="sebagai" id=" sebagai" style="width: 100%;" data-placeholder="">
                                    <option></option>
                                    <?php foreach ($dutyAs as $duty) : ?>
                                            <option value="<?= $duty->value ?>" <?= selected($oldSebagai, $duty->value) ?>><?= $duty->label() ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <?= error_feedback('sebagai') ?>
                            </div>
                        </div>
                <?php endif ?>

                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label" for="waktu_kerja">Waktu Kerja Biasa <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <?php $oldWaktuKerja = old('waktu_kerja', $claim->waktu_kerja); ?>
                        <select class="js-select2 form-select <?= error_class('waktu_kerja') ?>" name="waktu_kerja" id=" waktu_kerja" style="width: 100%;" data-placeholder="">
                            <option></option>
                            <?php foreach ($hours as $hour) : ?>
                                    <option value="<?= $hour->id ?>" <?= selected($oldWaktuKerja, $hour->id) ?>><?= $hour->waktu_kerja ?></option>
                            <?php endforeach; ?>
                        </select>
                        <?= error_feedback('waktu_kerja') ?>
                    </div>
                </div>
                <div class="row mb-4">
                    <label class="col-sm-3 col-form-label" for="lebih_masa">Waktu Kerja Lebih Masa <span class="text-danger">*</span></label>
                    <div class="col-sm-9">
                        <input type="text" class="js-rangeSlider" name="lebih_masa" id="lebih_masa">
                        <small class="form-text">Bagi ID Pegawai : Waktu Mula Kerja Lebih Masa ialah selepas 30 minit Waktu Kerja Biasa</small>
                        <?= error_feedback('lebih_masa') ?>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-sm-9 ms-auto">
                        <div class="d-flex flex-column flex-sm-row gap-3">

                            <?php if (! $overtime->staff->isJaga()) : ?>
                                    <div class="mb-4">
                                        <label class="form-label">Jenis Hari</label>
                                        <input class="form-control form-control-alt" type="text" id="hari_text" value="<?= old('hari') ?>" readonly>
                                    </div>
                            <?php endif ?>

                            <div class="mb-4">
                                <label class="form-label">Kerja Siang</label>
                                <input class="form-control form-control-alt" type="text" name="jam_siang_text" id="jam_siang_text" value="<?= old('jam_siang_text') ?>" readonly>
                            </div>
                            <div class="mb-4">
                                <label class="form-label">Kerja Malam</label>
                                <input class="form-control form-control-alt" type="text" name="jam_malam_text" id="jam_malam_text" value="<?= old('jam_malam_text') ?>" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mb-4">
                    <div class="col-sm-9 ms-auto">
                        <div class="d-flex gap-3">
                            <button type="submit" class="btn btn-alt-primary" name="action" id="btn-simpan" value="store" <?= old('jam_malam') || old('jam_siang') ? '' : 'disabled' ?>>
                                <i class="fa fa-fw fa-circle-check opacity-50 me-1"></i> Simpan
                            </button>
                            <button type="submit" class="btn btn-alt-warning" name="action" id="btn-kira" value="calculate">
                                <i class="fa fa-fw fa-calculator opacity-50 me-1"></i> Kira Jam
                            </button>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>

</div>

<?php push('script') ?>

<script src="<?= asset('js/plugins/ion-rangeslider/js/ion.rangeSlider.min.js') ?>"></script>
<script src="<?= asset('js/plugins/moment.js/moment.min.js') ?>"></script>
<script src="<?= asset('js/plugins/moment.js/locale/ms.min.js') ?>"></script>

<script>

    $(function () {

        moment.locale('ms');

        const rangeSlider = $('.js-rangeSlider').ionRangeSlider({
            skin: 'round',
            type: 'double',
            min: 0,
            max: 1439,
            from: <?= old('from', $fromSlider) ?>,
            to: <?= old('to', $toSlider) ?>,
            step: 15,
            prettify: function (minutes) {
                const m = moment().startOf('day').add(minutes, 'minutes');
                return m.format('hh:mm a');
            },
            onStart: updateTimeFields,
            onChange: function (data) {
                updateTimeFields(data);
                resetKiraan();
            },
            onFinish: updateTimeFields
        }).data('ionRangeSlider');

        function updateTimeFields(data) {
            const from = moment().startOf('day').add(data.from, 'minutes').format('HH:mm');
            const to = moment().startOf('day').add(data.to, 'minutes').format('HH:mm');

            $('#start_time').val(from);
            $('#end_time').val(to);
        }

        function resetKiraan() {
            $('#jam_siang_text, #jam_malam_text, #hari_text').val('');
            $('#btn-simpan').prop('disabled', true);
        }
    });


    // $(function () {

    //     moment.locale('ms')

    //     $('.js-rangeSlider').ionRangeSlider({
    //         skin: 'round',
    //         type: 'double',
    //         min: 0,
    //         max: 1439,
    //         from: <?= old('from', $fromSlider) ?>,
    //         to: <?= old('to', $toSlider) ?>,
    //         step: 15,
    //         prettify: function (minutes) {
    //             const m = moment().startOf('day').add(minutes, 'minutes');
    //             return m.format('hh:mm a');
    //         },
    //         onStart: function (data) {
    //             const from = moment().startOf('day').add(data.from, 'minutes').format('HH:mm');
    //             const to = moment().startOf('day').add(data.to, 'minutes').format('HH:mm');
    //             $('#start_time').val(from);
    //             $('#end_time').val(to);
    //         },
    //         onChange: function (data) {
    //             const from = moment().startOf('day').add(data.from, 'minutes').format('HH:mm');
    //             const to = moment().startOf('day').add(data.to, 'minutes').format('HH:mm');
    //             $('#start_time').val(from);
    //             $('#end_time').val(to);
    //         },
    //         onFinish: function (data) {
    //             const from = moment().startOf('day').add(data.from, 'minutes').format('HH:mm');
    //             const to = moment().startOf('day').add(data.to, 'minutes').format('HH:mm');
    //             $('#start_time').val(from);
    //             $('#end_time').val(to);
    //         }
    //     });

    // });
</script>

<?php endpush() ?>