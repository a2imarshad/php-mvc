<?php

namespace App\Controllers\Approval\Overtime;

use App\Models\OtTugas;
use App\Models\Ot;
use App\Controllers\BaseController;

class ApprovalOvertimeTaskController extends BaseController
{
    protected function getDateRange($overtime): array
    {
        $date = \Carbon\Carbon::createFromDate($overtime->tahun, $overtime->bulan, 1);

        return [
            'minDate' => $date->copy()->subDays(3)->format('d/m/Y'),
            'maxDate' => $date->copy()->lastOfMonth()->addDays(3)->format('d/m/Y'),
        ];
    }

    public function index(Ot $overtime)
    {
        $this->authorize('view', $overtime);

        $tasks = OtTugas::where('ot_id', $overtime->id)
            ->where('nogaji', auth()->nogaji())
            ->get();

        return $this->view('overtimes.tasks.index', [
            'title' => 'Arahan Kerja',
            'overtime' => $overtime,
            'tasks' => $tasks
        ]);
    }

    public function create(Ot $overtime)
    {
        $this->authorize('create', $overtime);

        $dates = $this->getDateRange($overtime);

        return $this->view('overtimes.tasks.create', [
            'title' => 'Tambah Arahan Kerja',
            'overtime' => $overtime,
            'minDate' => $dates['minDate'],
            'maxDate' => $dates['maxDate'],
        ]);
    }

    public function store(Ot $overtime)
    {
        $dates = $this->getDateRange($overtime);

        request()->validate([
            'tugas' => 'required',
            'mula' => "required|date:d/m/Y|after_or_equal:{$dates['minDate']}",
            'tamat' => "required|date:d/m/Y|after_or_equal:mula|before_or_equal:{$dates['maxDate']}",
            'memo' => 'required'
        ]);

        OtTugas::create([
            'ot_id' => $overtime->id,
            'nogaji' => auth()->nogaji(),
            'tugas' => strtoupper(request()->tugas),
            'tarikh_mula' => parseDateInput(request()->mula),
            'tarikh_tamat' => parseDateInput(request()->tamat),
            'bulan' => $overtime->bulan,
            'tahun' => $overtime->tahun,
            'memo' => request()->memo,
        ]);

        redirect()
            ->route('overtimes.tasks.index', ['overtime' => $overtime->id])
            ->with('success', 'Rekod berjaya disimpan.');

    }

    public function edit(Ot $overtime, OtTugas $task)
    {
        $this->view('overtimes.tasks.edit', [
            'title' => 'Sunting Arahan Kerja',
            'overtime' => $overtime,
            'task' => $task
        ]);
    }

    public function update(Ot $overtime, OtTugas $task)
    {
        $dates = $this->getDateRange($overtime);

        request()->validate([
            'tugas' => 'required',
            'mula' => "required|date:d/m/Y|after_or_equal:{$dates['minDate']}",
            'tamat' => "required|date:d/m/Y|after_or_equal:mula|before_or_equal:{$dates['maxDate']}",
            'memo' => 'required'
        ]);

        $task->update([
            'tugas' => strtoupper(request()->tugas),
            'tarikh_mula' => parseDateInput(request()->mula),
            'tarikh_tamat' => parseDateInput(request()->tamat),
            'memo' => request()->memo
        ]);

        redirect()
            ->route('overtimes.tasks.index', ['overtime' => $overtime->id])
            ->with('success', 'Rekod berjaya disimpan.');
    }

    public function destroy(Ot $overtime, OtTugas $task)
    {
        $task->delete();

        redirect()
            ->route('overtimes.tasks.index', ['overtime' => $overtime->id])
            ->with('success', 'Rekod berjaya dipadam.');
    }
}