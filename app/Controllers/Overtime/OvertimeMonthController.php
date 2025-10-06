<?php

namespace App\Controllers\Overtime;

use App\Models\Ot;
use App\Enums\Status;
use App\Models\Staff;
use App\Models\Upload;
use App\Models\Dokumen;
use App\Models\OtTugas;
use App\Services\OtCheckService;
use App\Controllers\BaseController;

class OvertimeMonthController extends BaseController
{
    public function index()
    {
        $overtimes = Ot::userNewClaims()->get();

        return $this->view('overtimes.months.index', [
            'title' => 'Tuntutan Baharu',
            'overtimes' => $overtimes,
        ]);
    }

    public function create()
    {
        $now = \Carbon\Carbon::now();

        $months = [];

        for ($i = 2; $i >= 0; $i--) {
            $d = $now->copy()->subMonths($i)->startOfMonth();

            $months[] = (object) [
                'value' => $d->format('Y-m'),
                'label' => strtoupper($d->translatedFormat('F Y')),
            ];
        }

        return $this->view('overtimes.months.create', [
            'title' => 'Tambah Tuntutan Baharu',
            'months' => $months
        ]);
    }

    public function store()
    {
        request()->validate([
            'bulan' => 'required'
        ]);

        [$tahun, $bulan] = explode('-', request()->bulan);

        $exists = Ot::where('nogaji', auth()->nogaji())
            ->where('bulan', $bulan)
            ->where('tahun', $tahun)
            ->exists();

        if ($exists) {
            back()
                ->withInput()
                ->withErrors(['bulan' => 'Rekod ini telah wujud.']);
        }

        $overtime = Ot::create([
            'nogaji' => auth()->nogaji(),
            'bulan' => $bulan,
            'tahun' => $tahun,
            'semasa' => now(),
        ]);

        redirect()
            ->route('overtimes.tasks.index', ['overtime' => $overtime->id])
            ->with('success', 'Rekod berjaya disimpan');
    }

    public function destroy($overtime)
    {
        $overtime = Ot::findOrFail($overtime);
        $overtime->delete();

        redirect()
            ->route('overtimes.index')
            ->with('success', 'Rekod berjaya dipadam');
    }

    public function check(Ot $overtime)
    {
        $overtime->load(['staff', 'staff.department', 'staff.position', 'staff.salary']);

        $tasks = OtTugas::with(['claims' => function ($query) {
            $query->orderBy('tarikh');
        }])
            ->where('ot_id', $overtime->id)
            ->orderBy('tarikh_mula')
            ->get();

        $documents = Dokumen::whereBetween('id', [1, 4])->get();

        $uploads = Upload::with('document')
            ->where('ot_id', $overtime->id)
            ->orderBy('semasa')
            ->get();

        $user = auth()->user();

        $showWarningJmaya = ! OtCheckService::hasJmaya($user, $overtime);
        $requiresMemo = OtCheckService::requiresMemo($overtime);
        $showWarningMemo = $requiresMemo && ! OtCheckService::hasMemo($user, $overtime);

        $showButton = auth()->can('send', $overtime);

        // $existsJmaya = Upload::whereIn('jenis', ['ot_jmaya', 'ot_bayaran'])
        //     ->where('nogaji', auth()->nogaji())
        //     ->where('bulan', $overtime->bulan)
        //     ->where('tahun', $overtime->tahun)
        //     ->exists();

        // $showWarningJmaya = ! $existsJmaya;

        // $isTaskWithMemo = OtTugas::where('ot_id', $overtime->id)
        //     ->where('memo', 1)
        //     ->exists();

        // $existsMemo = Upload::where('jenis', 'ot_arahan')
        //     ->where('nogaji', auth()->nogaji())
        //     ->where('bulan', $overtime->bulan)
        //     ->where('tahun', $overtime->tahun)
        //     ->exists();

        // $showWarningMemo = false;
        // if ($isTaskWithMemo && ! $existsMemo)
        //     $showWarningMemo = true;

        // $showButton = true;
        // if ($overtime->sum_jumlah_jam == 0 || $showWarningJmaya || $showWarningMemo)
        //     $showButton = false;

        $allStaff = Staff::getAllStaff(['A', 'B', 'C'], false, true);

        $pemohon = (object) [
            'nama' => $overtime->staff->nama,
            'nogaji' => $overtime->nogaji,
            'nokp' => $overtime->staff->nokp,
            'jawatan' => $overtime->jawatan,
            'bahagian' => $overtime->bahagian,
            'kod' => $overtime->kod,
            'gred' => $overtime->gred,
        ];

        return $this->view('overtimes.months.check', [
            'title' => 'Semak Tuntutan Baharu',
            'overtime' => $overtime,
            'sidebar' => 'mini',
            'pemohon' => $pemohon,
            'tasks' => $tasks,
            'documents' => $documents,
            'uploads' => $uploads,
            'showWarningJmaya' => $showWarningJmaya,
            'showWarningMemo' => $showWarningMemo,
            'showButton' => $showButton,
            'allStaff' => $allStaff
        ]);
    }

    public function send(Ot $overtime)
    {
        request()->validate([
            'penyokong' => 'required',
            'pelulus' => 'required'
        ]);

        $user = auth()->user();

        $overtime->update([
            'gaji_semasa' => $user->staff->salary->gaji_semasa,
            'bahagian_semasa' => $user->staff->bahagian,
            'jawatan_semasa' => $user->staff->jawatan,
            'kod_semasa' => $user->staff->kod,
            'gred_semasa' => $user->staff->gred,
            'status_tuntutan' => Status::SOKONGAN,
            'semasa_hantar' => now(),
            'penyokong_id' => request()->penyokong,
            'pelulus_id' => request()->pelulus
        ]);

        redirect()
            ->route('overtime_records.index', ['year' => $overtime->tahun])
            ->with('success', 'Tuntutan berjaya dihantar ke pegawai penyokong.');
    }

    public function resend(Ot $overtime)
    {
        $user = auth()->user();

        $overtime->update([
            'gaji_semasa' => $user->staff->salary->gaji_semasa,
            'bahagian_semasa' => $user->staff->bahagian,
            'jawatan_semasa' => $user->staff->jawatan,
            'kod_semasa' => $user->staff->kod,
            'gred_semasa' => $user->staff->gred,
            'status_tuntutan' => Status::HANTAR_SEMULA,
            'semasa_hantar_semula' => now(),
        ]);

        redirect()
            ->route('overtime_records.index', ['year' => $overtime->tahun])
            ->with('success', 'Tuntutan berjaya dihantar semula ke BKEW.');
    }

    public function return(Ot $overtime)
    {
        $overtime->update([
            'gaji_semasa' => null,
            'bahagian_semasa' => null,
            'jawatan_semasa' => null,
            'kod_semasa' => null,
            'gred_semasa' => null,
            'status_tuntutan' => Status::BARU,
            'penyokong_id' => null,
            'semasa_penyokong' => null,
            'catatan_penyokong' => null,
            'pelulus_id' => null,
        ]);

        redirect()
            ->route('overtimes.index')
            ->with('success', 'Tuntutan berjaya dikembalikan.');
    }
}