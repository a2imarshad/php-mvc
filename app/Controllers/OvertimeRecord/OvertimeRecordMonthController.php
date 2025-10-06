<?php

namespace App\Controllers\OvertimeRecord;

use App\Models\Ot;
use App\Models\Upload;
use App\Models\Dokumen;
use App\Models\OtTugas;
use App\Controllers\BaseController;

class OvertimeRecordMonthController extends BaseController
{
    public function index($year)
    {
        $now = \Carbon\Carbon::now();

        $years = [];
        for ($i = 0; $i <= 2; $i++) {
            $years[] = $now->copy()->subYears($i)->year;
        }

        $currentYear = $now->year;
        $selectedYear = $year;

        $overtimes = Ot::userCompletedClaims()
            ->where('tahun', $year)
            ->orderByRaw('COALESCE(semasa_hantar, semasa) DESC')
            ->get();

        return $this->view('overtime_records.index', [
            'title' => 'Rekod Tuntutan',
            'overtimes' => $overtimes,
            'years' => $years,
            'currentYear' => $currentYear,
            'selectedYear' => $selectedYear
        ]);
    }

    public function show($year, Ot $overtime)
    {
        $this->authorize('view', $overtime);

        $overtime->load('staff.salary');

        $tasks = OtTugas::with(['claims' => function ($query) {
            $query->orderBy('tarikh');
        }])
            ->where('ot_id', $overtime->id)
            ->orderBy('tarikh_mula')
            ->get();

        $documents = Dokumen::whereBetween('id', [1, 4])
            ->get();

        $uploads = Upload::with('document')
            ->where('ot_id', $overtime->id)
            ->orderBy('semasa')
            ->get();

        $existsJmaya = Upload::whereIn('jenis', ['ot_jmaya', 'ot_bayaran'])
            ->where('nogaji', auth()->nogaji())
            ->where('bulan', $overtime->bulan)
            ->where('tahun', $overtime->tahun)
            ->exists();

        $showWarningJmaya = ! $existsJmaya;

        $taskWithoutMemos = OtTugas::where('ot_id', $overtime->id)
            ->where('memo', 0)
            ->orderBy('tarikh_mula')
            ->get();

        $isTaskWithMemo = OtTugas::where('ot_id', $overtime->id)
            ->where('memo', 1)
            ->exists();

        $existsMemo = Upload::where('jenis', 'ot_arahan')
            ->where('nogaji', auth()->nogaji())
            ->where('bulan', $overtime->bulan)
            ->where('tahun', $overtime->tahun)
            ->exists();

        $showWarningMemo = false;
        if ($isTaskWithMemo && ! $existsMemo)
            $showWarningMemo = true;

        $user = auth()->user();

        $pemohon = (object) [
            'nama' => $user->nama,
            'nogaji' => $user->nogaji,
            'nokp' => $user->nokp,
            'jawatan' => $user->jawatan,
            'bahagian' => $user->bahagian,
            'kod' => $user->staff->kod,
            'gred' => $user->staff->gred,
        ];

        return $this->view('overtime_records.show', [
            'title' => 'Semak Tuntutan Baharu',
            'overtime' => $overtime,
            'sidebar' => 'mini',
            'pemohon' => $pemohon,
            'tasks' => $tasks,
            'documents' => $documents,
            'uploads' => $uploads,
            'showWarningJmaya' => $showWarningJmaya,
            'showWarningMemo' => $showWarningMemo,
            'taskWithoutMemos' => $taskWithoutMemos
        ]);
    }

    public function update($year, $overtime)
    {
        $overtime = Ot::findOrFail($overtime);
        $overtime->delete();

        redirect()
            ->route('overtimes.index')
            ->with('success', 'Rekod berjaya dipadam');
    }
}