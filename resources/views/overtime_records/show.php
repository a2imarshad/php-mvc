<div class="content">
    <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2 gap-3">
        <div class="flex-grow-1">
            <h1 class="h3 py-1 mb-0">Elaun Lebih Masa</h1>
        </div>
        <ol class="breadcrumb breadcrumb-alt">
            <li class="breadcrumb-item">
                <a class="link-fx" href="<?= route('overtime_records.index', ['year' => $overtime->tahun]) ?>">Elaun Lebih Masa</a>
            </li>
            <li class="breadcrumb-item" aria-current="page"><?= $overtime->monthYear ?></li>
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
                                    <td class="fw-semibold">Jawatan / Gred</td>
                                    <td><?= $pemohon->jawatan ?> (<?= $pemohon->kod.$pemohon->gred ?>)</td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Bahagian / Unit</td>
                                    <td><?= $pemohon->bahagian ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Maklumat Tuntutan</h3>
                </div>
                <div class="block-content block-content-full fs-sm">

                    <div class="table-responsive">
                        <table class="table table-hover table-vcenter">
                            <tbody>
                                <tr>
                                    <td width="30%" class="fw-semibold">Tarikh Hantar</td>
                                    <td><?= $overtime->semasa_hantar ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Tarikh Dikembalikan</td>
                                    <td><?= $overtime->semasa_pembetulan ?? '-' ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Tarikh Hantar Semula</td>
                                    <td><?= $overtime->semasa_hantar_semula ?? '-' ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Tarikh BKEW</td>
                                    <td><?= $overtime->semasa_admin ?? '-' ?></td>
                                </tr>
                                <tr>
                                    <td class="fw-semibold">Status Tuntutan</td>
                                    <td><?= $overtime->status_tuntutan->badge() ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>

            <?php if ($overtime->semasa_penyokong) : ?>

                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Pengesahan Tuntutan</h3>
                    </div>
                    <div class="block-content block-content-full fs-sm">

                        <p class="fw-semibold">Sila tanda pada kotak yang berkenaan</p>

                        <div class="table-responsive">
                            <table class="table table-hover table-vcenter">
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input opacity-75" type="checkbox" id="penyokong-1" name="check_penyokong" checked disabled>
                                                <label class="form-check-label opacity-75" for="penyokong-1">
                                                    Dengan ini disahkan bahawa saya telah memberi kebenaran mengikut Peraturan Semasa PERDA kepada
                                                    pegawai tersebut untuk membuat kerja lebih masa seperti yang dinyatakan;
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input opacity-75" type="checkbox" id="penyokong-2" name="check_penyokong" checked disabled>
                                                <label class="form-check-label opacity-75" for="penyokong-2">
                                                    Tuntutan ini telah disemak rekod kedatangan/kad kedatangan pegawai. Rekod kedatangan/kad
                                                    perakam waktu dilampirkan bersama;
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                    <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                        <p class="mb-0">Penyokong : <?= $overtime->penyokong_id ?></p>
                        <span class="text-muted">Tarikh : <?= $overtime->semasa_penyokong ?></span>
                    </div>
                </div>

            <?php endif; ?>

            <?php if ($overtime->semasa_pelulus) : ?>

                <?php if ($taskWithoutMemos) : ?>

                    <div class="block block-rounded">
                        <div class="block-header block-header-default">
                            <h3 class="block-title">Pengesahan Arahan Kerja Tanpa Memo</h3>
                        </div>
                        <div class="block-content fs-sm">

                            <p class="fw-semibold">Sila SAHKAN ARAHAN KERJA TANPA MEMO pada kotak yang berkenaan</p>

                            <div class="table-responsive">
                                <table class="table table-hover table-vcenter">
                                    <tbody>
                                        <?php foreach ($taskWithoutMemos as $key => $task) : ?>
                                            <tr>
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input opacity-75" type="checkbox" id="tugas-<?= $key ?>" name="check_tugas[]" value="<?= $task->id ?>" disabled>
                                                        <label class="form-check-label opacity-75" for="tugas-<?= $key ?>">
                                                            <div>Tarikh : <span class="fw-normal"><?= $task->tarikh ?></span></div>
                                                            <div>Tugasan : <span class="fw-semibold"><?= $task->tugas ?></span></div>
                                                            <div>Status :</div>
                                                        </label>
                                                    </div>
                                                </td>

                                            </tr>
                                        <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="bg-body px-3 py-2 rounded mb-3">
                                <span class="fw-medium">Dengan ini disahkan bahawa saya telah memberi kebenaran mengikut Peraturan Semasa PERDA kepada pegawai tersebut untuk membuat kerja lebih masa seperti yang dinyatakan.</span>
                            </div>

                        </div>
                        <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                            <p class="mb-0">Pengesah : <?= $overtime->pelulus_id; ?></p>
                            <span class="text-muted">Tarikh : <?= $overtime->pelulus_id; ?></span>
                        </div>
                    </div>

                <?php endif ?>

                <div class="block block-rounded">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Kelulusan Tuntutan</h3>
                    </div>
                    <div class="block-content block-content-full fs-sm">

                        <p class="fw-semibold">Sila tanda pada kotak yang berkenaan</p>

                        <div class="table-responsive">
                            <table class="table table-hover table-vcenter">
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input opacity-75" type="checkbox" id="pelulus-1" name="check_pelulus" value="3" disabled>
                                                <label class="form-check-label opacity-75" for="pelulus-1">
                                                    Dengan ini disahkan bahawa tuntutan ini <span class="text-success">tidak melebihi 1/3 gaji pokok pegawai</span> dan meluluskan tuntutan bayaran elaun lebih masa
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input opacity-75" type="checkbox" id="pelulus-2" name="check_pelulus" value="4" disabled>
                                                <label class="form-check-label opacity-75" for="pelulus-2">
                                                    Dengan ini disahkan bahawa tuntutan ini <span class="text-danger">melebihi 1/3 gaji pokok pegawai</span> dan diangkat kepada
                                                    Timbalan Pengurus Besar (M) untuk kelulusan
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                    <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                        <p class="mb-0">Pelulus : <?= $overtime->pelulus_id ?></p>
                        <span class="text-muted">Tarikh : <?= $overtime->semasa_pelulus; ?></span>
                    </div>
                </div>

            <?php endif ?>

            <?php if ($overtime->semasa_timbalan) : ?>

                <div class="block block-rounded">

                    <div class="block-header block-header-default">
                        <h3 class="block-title">Kelulusan Tuntutan (Melebihi 1/3 Gaji)</h3>
                    </div>
                    <div class="block-content block-content-full fs-sm">

                        <p class="fw-semibold">Sila tanda pada kotak yang berkenaan</p>

                        <div class="table-responsive">
                            <table class="table table-hover table-vcenter">
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input opacity-75" type="checkbox" id="timbalan-1" name="check_timbalan" value="1" disabled>
                                                <label class="form-check-label opacity-75" for="timbalan-1">
                                                    Dengan ini saya membenarkan pegawai seperti butir-butir di bawah membuat kerja lebih masa
                                                    (melebihi 1/3 gaji pokok) dan <span class="text-success">membuat tuntutan bayaran elaun lebih masa</span>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input opacity-75" type="checkbox" id="timbalan-2" name="check_timbalan" value="2" disabled>
                                                <label class="form-check-label opacity-75" for="timbalan-2">
                                                    Dengan ini saya membenarkan pegawai seperti butir-butir di bawah membuat kerja lebih masa
                                                    (melebihi 1/3 gaji pokok) dan <span class="text-warning">membuat tuntutan cuti ganti (bagi kerja lebih masa melebihi 1/3 gaji pokok sahaja)</span>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input opacity-75" type="checkbox" id="timbalan-3" name="check_timbalan" value="3" disabled>
                                                <label class="form-check-label opacity-75" for="timbalan-3">
                                                    Dukacita dimaklumkan bahawa tuntutan bayaran / cuti ganti bagi <span class="text-danger">kerja lebih masa pegawai di bawah tidak diluluskan</span>
                                                </label>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                    <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                        <p class="mb-0">TPB (M) : <?= $overtime->timbalan_id; ?></p>
                        <span class="text-muted">Tarikh : <?= $overtime->semasa_timbalan; ?></span>
                    </div>
                </div>

            <?php endif ?>

            <div class="block block-rounded">
                <div class="block-header block-header-default">
                    <h3 class="block-title text-truncate">Kenyataan Tuntutan</h3>
                </div>
                <div class="block-content fs-sm">

                    <?php foreach ($tasks as $task) : ?>

                        <div class="block block-rounded block-bordered">
                            <div class="block-header block-header-default">
                                <h3 class="block-title fs-sm"><?= $task->tugas ?></h3>
                                <?php if (can('update', $overtime)) : ?>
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
                                <?php endif ?>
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
                                            <th width="10%">TARIKH</th>
                                            <th width="10%" class="text-center">HARI</th>
                                            <th width="20%" class="text-center">KERJA BIASA</th>
                                            <th width="20%" class="text-center">LEBIH MASA</th>
                                            <th width="15%" class="text-center">JAM SIANG</th>
                                            <th width="15%" class="text-center">JAM MALAM</th>
                                            <?php if (can('update', $overtime)) : ?>
                                                <th width="15%" class="text-center">TINDAKAN</th>
                                            <?php endif ?>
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
                                                    <?php if (can('update', $overtime)) : ?>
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
                                                    <?php endif ?>
                                                </tr>
                                            <?php endforeach ?>
                                            <tr class="table-active">
                                                <td class="fw-semibold">JUMLAH</td>
                                                <td colspan="<?= can('update', $overtime) ? 5 : 4 ?>"></td>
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
                    <?php if (can('upload', $overtime)) : ?>
                        <div class="block-options">
                            <button class="btn-block-option" data-bs-toggle="modal" data-bs-target="#modal-document">
                                <i class="fa fa-fw fa-plus opacity-50"></i>
                                <span class="d-none d-sm-inline">Dokumen</span>
                            </button>
                        </div>
                    <?php endif ?>
                </div>
                <div class="block-content block-content-full fs-sm">

                    <table class="table table-hover table-vcenter fs-sm">
                        <tbody>
                            <tr>
                                <?php if ($showWarningJmaya) : ?>
                                    <td class="text-danger">Sila muat naik Perakam Waktu J-Maya</td>
                                <?php endif ?>
                            </tr>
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
                                            <?php if (can('upload', $overtime)) : ?>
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
                                            <?php endif ?>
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
                                <td class="text-end"><span class="text-warning"><?= $overtime->peratus_tuntutan ?> %</span></td>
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
                            <select class="js-selectimbalan-2 form-select <?= error_class('jenis') ?>" name="jenis" id="jenis" style="width: 100%;" data-container="#modal-document" data-placeholder="">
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

    <?php endpush() ?>
<?php endif; ?>