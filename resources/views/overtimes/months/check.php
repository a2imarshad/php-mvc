<div class="content">
    <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2 gap-3">
        <div class="flex-grow-1">
            <h1 class="h3 py-1 mb-0">Elaun Lebih Masa</h1>
        </div>
        <ol class="breadcrumb breadcrumb-alt">
            <li class="breadcrumb-item">
                <a class="link-fx" href="<?= route('overtimes.index') ?>"><?= $overtime->monthYear ?></a>
            </li>
            <li class="breadcrumb-item" aria-current="page">Semak</li>
        </ol>
    </div>
</div>

<div class="content content-full">

    <div class="row">
        <div class="col-xl-8">

            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title text-truncate">Maklumat Pemohon</h3>
                </div>
                <div class="block-content block-content-full fs-sm">

                    <div class="table-responsive">

                        <table class="table table-hover table-vcenter">
                            <tbody>
                                <tr>
                                    <td width="30%" class="fw-semibold">Nama</td>
                                    <td><?= $pemohon->nama ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">No. Kad Pengenalan</td>
                                    <td><?= $pemohon->nokp ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">No. Pekerja</td>
                                    <td><?= $pemohon->nogaji ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Jawatan</td>
                                    <td><?= $pemohon->jawatan ?> (<?= $pemohon->kod.$pemohon->gred ?>)</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Bahagian</td>
                                    <td><?= $pemohon->bahagian ?></td>
                                </tr>
                            </tbody>
                        </table>

                    </div>

                </div>
            </div>

            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title text-truncate">Kenyataan Tuntutan</h3>
                </div>
                <div class="block-content fs-sm">

                    <?php foreach ($tasks as $task) : ?>

                        <div class="block block-rounded block-bordered">
                            <div class="block-header block-header-default">
                                <h3 class="block-title fs-sm text-truncate"><?= $task->tugas ?></h3>
                                <div class="block-options">
                                    <div class="dropdown">
                                        <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-toggle="dropdown">
                                            <i class="fa fa-fw fa-ellipsis"></i>
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a class="dropdown-item" href="<?= route('overtimes.tasks.edit', ['overtime' => $overtime->id, 'task' => $task->id]) ?>" target="_blank">
                                                <i class="fa fa-fw fa-edit opacity-50 me-1"></i> Sunting
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <form action="<?= route('overtimes.tasks.destroy', ['overtime' => $overtime->id, 'task' => $task->id]) ?>" method="POST" onsubmit="return confirm('Adakah anda pasti untuk memadam rekod ini?');">
                                                <?= method('DELETE') ?>
                                                <button class="dropdown-item" name="destroy">
                                                    <i class="fa fa-fw fa-trash-can opacity-50 me-1 text-danger"></i> Padam
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="block-content block-content-full">

                                <div class="mb-3">
                                    <a href="javascript:void(0)" class="btn-block-option">
                                        <i class="fa fa-calendar-days opacity-50 me-1"></i>Tarikh: <span class="fw-semibold"><?= $task->tarikh ?></span>
                                    </a>
                                    <a href="javascript:void(0)" class="btn-block-option">
                                        <i class="fa fa-file-pdf opacity-50 me-1"></i>Memo: <span class="fw-semibold"><?= $task->memo ? 'ADA' : '<span class="text-danger">TIADA</span>' ?></span>
                                    </a>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover table-vcenter">
                                        <thead>
                                            <tr>
                                                <th width="10%">TARIKH</th>
                                                <th width="10%" class="text-center">HARI</th>
                                                <th width="20%" class="text-center">KERJA BIASA</th>
                                                <th width="20%" class="text-center">LEBIH MASA</th>
                                                <th width="15%" class="text-center">JAM SIANG</th>
                                                <th width="15%" class="text-center">JAM MALAM</th>
                                                <th width="15%" class="text-center">TINDAKAN</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($task->claims as $claim) : ?>
                                                <tr>
                                                    <td><?= $claim->tarikh ?></td>
                                                    <td class="text-center"><?= $claim->hari->badge() ?></td>
                                                    <td class="text-center"><?= $claim->hour->waktu_kerja ?></td>
                                                    <td class="text-center">
                                                        <span class="text-success fw-medium">
                                                            <?= $claim->mula.' - '.$claim->tamat ?>
                                                        </span>
                                                    </td>
                                                    <td class="text-center"><?= formatHourMinute($claim->jam_siang) ?></td>
                                                    <td class="text-center"><?= formatHourMinute($claim->jam_malam) ?></td>
                                                    <td class="text-center">
                                                        <div class="dropdown">
                                                            <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-toggle="dropdown">
                                                                <i class="fa fa-fw fa-ellipsis"></i>
                                                            </button>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a class="dropdown-item" href="<?= route('overtimes.claims.edit', ['overtime' => $overtime->id, 'task' => $task->id, 'claim' => $claim->id]) ?>" target="_blank">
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
                                            <tr class="table-active">
                                                <td class="fw-semibold">JUMLAH</td>
                                                <td colspan="5"></td>
                                                <td class="text-center fw-semibold">RM <?= number_format($task->total_tuntutan, 2) ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                            </div>
                        </div>

                    <?php endforeach ?>

                </div>
            </div>

        </div>
        <div class="col-xl-4">

            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Dokumen Sokongan</h3>
                    <div class="block-options">
                        <button class="btn-block-option" data-bs-toggle="modal" data-bs-target="#modal-document">
                            <i class="fa fa-fw fa-plus opacity-50"></i>
                            <span class="d-none d-sm-inline">Dokumen</span>
                        </button>
                    </div>
                </div>
                <div class="block-content block-content-full fs-sm">

                    <table class="table table-hover table-vcenter fs-sm">
                        <tbody>
                            <?php if ($showWarningJmaya) : ?>
                                <tr>
                                    <td class="text-danger">Sila muat naik Perakam Waktu J-Maya</td>
                                </tr>
                            <?php endif ?>
                            <?php if ($showWarningMemo) : ?>
                                <tr>
                                    <td class="text-danger">Sila muat naik Memo / Surat Arahan Bertugas</td>
                                </tr>
                            <?php endif ?>
                            <?php foreach ($uploads as $key => $upload) : ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <div class="text-truncate">
                                                <?= $key + 1 ?>.
                                                <a href="<?= url($upload->file) ?>" target="_blank">
                                                    <?= $upload->document->dokumen ?>
                                                </a>
                                            </div>
                                            <div class="dropdown">
                                                <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-toggle="dropdown">
                                                    <i class="fa fa-fw fa-ellipsis"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a class="dropdown-item" href="<?= url($upload->file) ?>" target="_blank">
                                                        <i class="fa fa-fw fa-eye opacity-50 me-1"></i> Papar
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <form action="<?= route('files.destroy', ['file' => $upload->id]) ?>" method="POST" onsubmit="return confirm('Adakah anda pasti untuk memadam rekod ini?');">
                                                        <?= method('DELETE') ?>
                                                        <button class="dropdown-item" name="destroy">
                                                            <i class="fa fa-fw fa-trash-can opacity-50 me-1 text-danger"></i> Padam
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>

                </div>
            </div>

            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Jumlah Tuntutan</h3>
                </div>
                <div class="block-content block-content-full">

                    <table class="table table-hover table-vcenter fs-sm">
                        <tbody>
                            <tr class="fw-medium">
                                <td width="30%">Gaji Pokok</td>
                                <td class="text-end" style="width: 50%;"><a href="profile.php">RM <?= number_format($overtime->staff->salary->gaji_semasa, 2) ?></a></td>
                            </tr>
                            <tr>
                                <td>Gaji Sejam</td>
                                <td class="text-end">RM <?= $overtime->staff->salary->gaji_sejam ?></td>
                            </tr>
                            <tr>
                                <td>Jumlah Jam</td>
                                <td class="text-end"><?= number_format($overtime->sum_jumlah_jam, 2) ?> jam</td>
                            </tr>
                            <tr>
                                <td>Peratus Tuntutan</td>
                                <td class="text-end"><span class="text-warning"><?= number_format($overtime->peratus_tuntutan, 2) ?> %</span></td>
                            </tr>
                            <tr class="table-active tracking-wider text-uppercase">
                                <td class="fw-bold">Jumlah Tuntutan</td>
                                <td colspan="3" class="text-end fw-bold">RM <?= number_format($overtime->jumlah_tuntutan, 2) ?></td>
                            </tr>
                        </tbody>
                    </table>

                </div>
            </div>

            <?php if ($overtime->catatan_admin) : ?>

                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Catatan</h3>
                    </div>
                    <div class="block-content block-content-full">
                        <textarea class="form-control" rows="3" disabled><?= $overtime->catatan_admin; ?></textarea>
                    </div>
                </div>

            <?php endif ?>

            <?php if ($showButton) : ?>

                <?php if ($overtime->status_tuntutan == \App\Enums\Status::BARU) : ?>
                    <button class="btn btn-hero btn-success w-100 push" data-bs-toggle="modal" data-bs-target="#modal-send">
                        <i class="fa fa-check opacity-50 me-1"></i> Hantar Tuntutan
                    </button>
                <?php else : ?>
                    <button class="btn btn-hero btn-success w-100 push" data-bs-toggle="modal" data-bs-target="#modal-resend">
                        <i class="fa fa-check opacity-50 me-1"></i> Hantar Semula Tuntutan
                    </button>
                <?php endif ?>

            <?php endif ?>

        </div>
    </div>
</div>

<div class="modal fade" id="modal-document" tabindex="-1" role="dialog" aria-labelledby="modal-document" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <form action="<?= route('files.store') ?>" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="ot_id" value="<?= $overtime->id ?>">
                <input type="hidden" name="bulan" value="<?= $overtime->bulan ?>">
                <input type="hidden" name="tahun" value="<?= $overtime->tahun ?>">

                <div class="block block-rounded block-themed block-transparent mb-0">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Tambah Dokumen Sokongan</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content">

                        <div class="mb-4">
                            <label class="form-label" for="jenis">Jenis Dokumen <span class="text-danger">*</span></label>
                            <?php $oldJenis = old('jenis'); ?>
                            <select class="js-select2 form-select <?= error_class('jenis') ?>" name="jenis" id="jenis" style="width: 100%;" data-container="#modal-document" data-placeholder="">
                                <option></option>
                                <?php foreach ($documents as $document) : ?>
                                    <option value="<?= $document->jenis ?>" <?= selected($oldJenis, $document->jenis) ?>><?= $document->dokumen ?></option>
                                <?php endforeach ?>
                            </select>
                            <?= error_feedback('jenis') ?>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="file">Dokumen Sokongan <span class="text-danger">*</span></label>
                            <input type="file" class="form-control <?= error_class('file') ?>" name="file" id="file" accept="<?= implode(',', array_map(fn ($ext) => ".$ext", explode(',', config('upload.mimes')))) ?>">
                            <small class="form-text">
                                <div>Jenis fail: <?= strtoupper(implode(', ', explode(',', config('upload.mimes')))) ?></div>
                                Maksimum saiz: <?= config('upload.max') ?> KB
                            </small>
                            <?= error_feedback('file') ?>
                        </div>

                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-sm btn-primary">Simpan</button>
                    </div>
                </div>

            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="modal-send" tabindex="-1" role="dialog" aria-labelledby="modal-send" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <form action="<?= route('overtimes.send', ['overtime' => $overtime->id]) ?>" method="POST">
                <?= method('PATCH') ?>

                <input type="hidden" name="jumlah_tuntutan" value="<?= $overtime->total_tuntutan ?>">
                <input type="hidden" name="peratus_tuntutan" value="<?= $overtime->peratus_tuntutan ?>">

                <div class="block block-rounded block-themed block-transparent mb-0">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Tuntutan Elaun Lebih Masa</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content">

                        <div class="mb-4">
                            <label class="form-label">Bagi Bulan</label>
                            <input class="form-control fw-semibold" type="text" value="<?= strtoupper($overtime->monthYear) ?>" disabled>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Gaji Semasa</label>
                            <input class="form-control fw-semibold" type="text" value="RM <?= number_format($overtime->staff->salary->gaji_semasa, 2) ?>" disabled>
                            <small class="form-text">Pastikan gaji semasa anda betul</small>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="penyokong">Pegawai Penyokong <span class="text-danger">*</span></label>
                            <?php $oldPenyokong = old('penyokong', auth()->user()->penyokong_id); ?>
                            <select class="js-select2 form-select <?= error_class('penyokong') ?>" name="penyokong" id="penyokong" style="width: 100%;" data-container="#modal-send" data-placeholder="">
                                <option></option>
                                <?php foreach ($allStaff as $key => $staffs) : ?>
                                    <optgroup label="<?= $key ?>">
                                        <?php foreach ($staffs as $staff) : ?>
                                            <option value="<?= $staff->nogaji ?>" <?= selected($oldPenyokong, $staff->nogaji) ?>><?= $staff->nama ?></option>
                                        <?php endforeach ?>
                                    </optgroup>
                                <?php endforeach ?>
                            </select>
                            <?= error_feedback('penyokong') ?>
                        </div>
                        <div class="mb-4">
                            <label class="form-label" for="pelulus">Pegawai Pelulus <span class="text-danger">*</span></label>
                            <?php $oldPelulus = old('pelulus', auth()->user()->pelulus_id); ?>
                            <select class="js-select2 form-select <?= error_class('pelulus') ?>" name="pelulus" id="pelulus" style="width: 100%;" data-container="#modal-send" data-placeholder="">
                                <option></option>
                                <?php foreach ($allStaff as $key => $staffs) : ?>
                                    <optgroup label="<?= $key ?>">
                                        <?php foreach ($staffs as $staff) : ?>
                                            <option value="<?= $staff->nogaji ?>" <?= selected($oldPelulus, $staff->nogaji) ?>><?= $staff->nama ?></option>
                                        <?php endforeach ?>
                                    </optgroup>
                                <?php endforeach ?>
                            </select>
                            <?= error_feedback('pelulus') ?>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Jumlah Tuntutan</label>
                            <input class="form-control fw-semibold" type="text" value="RM <?= number_format($overtime->jumlah_tuntutan, 2) ?>" disabled>
                            <small class="form-text">Tuntutan tidak boleh dikemaskini selepas dihantar</small>
                        </div>

                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-sm btn-primary">Hantar</button>
                    </div>
                </div>

            </form>

        </div>
    </div>
</div>

<div class="modal fade" id="modal-resend" tabindex="-1" role="dialog" aria-labelledby="modal-resend" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            <form action="<?= route('overtimes.resend', ['overtime' => $overtime->id]) ?>" method="POST">
                <?= method('PATCH') ?>

                <input type="hidden" name="jumlah_tuntutan" value="<?= $overtime->total_tuntutan ?>">
                <input type="hidden" name="peratus_tuntutan" value="<?= $overtime->peratus_tuntutan ?>">

                <div class="block block-rounded block-themed block-transparent mb-0">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Tuntutan Elaun Lebih Masa</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content">

                        <div class="mb-4">
                            <label class="form-label">Bagi Bulan</label>
                            <input class="form-control fw-semibold" type="text" value="<?= strtoupper($overtime->monthYear) ?>" disabled>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Jumlah Tuntutan</label>
                            <input class="form-control fw-semibold" type="text" value="RM <?= number_format($overtime->jumlah_tuntutan, 2) ?>" disabled>
                            <small class="form-text">Tuntutan ini akan dihantar semula ke BKEW</small>
                        </div>

                    </div>
                    <div class="block-content block-content-full text-end bg-body">
                        <button type="button" class="btn btn-sm btn-alt-secondary" data-bs-dismiss="modal">Batal</button>
                        <button class="btn btn-sm btn-primary">Hantar Semula</button>
                    </div>
                </div>

            </form>

        </div>
    </div>
</div>

<?php if (session()->hasErrors()) : ?>
    <?php push('script') ?>

    <?php if (session()->errors('jenis') || session()->errors('file')) : ?>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var modalDocumentEl = document.getElementById('modal-document')
                var modalDocument = new bootstrap.Modal(modalDocumentEl);

                modalDocument.show();

                modalDocumentEl.addEventListener('hidden.bs.modal', function () {
                    this.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                    this.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
                })
            });
        </script>
    <?php endif; ?>

    <?php if (session()->errors('penyokong') || session()->errors('pelulus')) : ?>
        <script>
            document.addEventListener("DOMContentLoaded", function () {
                var modalSendEl = document.getElementById('modal-send')
                var modalSend = new bootstrap.Modal(modalSendEl);

                modalSend.show();

                modalSendEl.addEventListener('hidden.bs.modal', function () {
                    this.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
                    this.querySelectorAll('.invalid-feedback').forEach(el => el.remove());
                })
            });
        </script>
    <?php endif; ?>

    <?php endpush() ?>
<?php endif; ?>