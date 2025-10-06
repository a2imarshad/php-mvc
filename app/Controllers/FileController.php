<?php

namespace App\Controllers;

use App\Models\Upload;

class FileController extends BaseController
{
    public function store()
    {
        $mimes = config('upload.mimes');
        $max = config('upload.max');

        request()->validate([
            'jenis' => 'required',
            'file' => "required|mimes:$mimes|max:$max"
        ]);

        $ot_id = request()->ot_id;
        $ma_id = request()->ma_id;

        $bulan = request()->bulan;
        $tahun = request()->tahun;

        $type = request()->jenis;

        if ($type == 'ot_jmaya' || $type == 'ma_jmaya') {

            $exists = Upload::whereIn('jenis', ['ot_jmaya', 'ma_jmaya'])
                ->where('nogaji', auth()->nogaji())
                ->where('bulan', $bulan)
                ->where('tahun', $tahun)
                ->exists();

            if ($exists) {
                back()->withInput()->withErrors(['jenis' => 'Dokumen ini telah wujud.']);
            }
        }

        $move = uploader()->upload(request()->file('file'));

        if ($move) {

            if ($ot_id) {

                Upload::create([
                    'ot_id' => $ot_id,
                    'nogaji' => auth()->nogaji(),
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'file' => $move,
                    'jenis' => $type,
                    'semasa' => now(),
                ]);
            }

            if ($ma_id) {

                Upload::create([
                    'ma_id' => $ma_id,
                    'nogaji' => auth()->nogaji(),
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'file' => $move,
                    'jenis' => $type,
                    'semasa' => now(),
                ]);
            }
        }

        back()->with('success', 'Dokumen berjaya disimpan.');
    }

    public function destroy($file)
    {
        $upload = Upload::findOrFail($file);

        if ($upload) {
            unlink(public_path($upload->file));
        }

        $upload->delete();

        back()->with('success', 'Dokumen berjaya dipadam.');

    }
}
