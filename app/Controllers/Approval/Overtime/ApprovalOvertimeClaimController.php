<?php

namespace App\Controllers\Approval\Overtime;

use App\Models\Ot;
use Carbon\Carbon;
use App\Enums\Hari;
use App\Enums\Sebagai;
use App\Models\OtTugas;
use App\Models\OtWaktu;
use App\Models\CutiUmum;
use App\Models\OtBayaran;
use App\Services\OtCalculatorService;
use App\Controllers\BaseController;

class ApprovalOvertimeClaimController extends BaseController
{
    protected function getDateRange($task): array
    {
        return [
            'minDate' => $task->tarikh_mula->format('d/m/Y'),
            'maxDate' => $task->tarikh_tamat->format('d/m/Y'),
        ];
    }

    private function getHari(Carbon $date, bool $isJaga): string
    {
        if ($isJaga) {
            return request()->hari;
        }

        $hari = $date->isWeekend() ? 'HA' : 'HB';

        if (CutiUmum::where('tarikh', $date->toDateString())->exists()) {
            $hari = 'HK';
        }

        return $hari;
    }

    private function handleCalculate(Ot $overtime): array
    {
        $tarikh = request()->tarikh;
        $lebih_masa = request()->lebih_masa;
        [$from, $to] = array_map('intval', explode(';', $lebih_masa));
        $startTime = request()->start_time;
        $endTime = request()->end_time;
        $waktuKerja = request()->waktu_kerja;
        $sebagai = request()->sebagai;

        $date = Carbon::createFromFormat('d/m/Y', $tarikh);
        $tarikhYMD = $date->toDateString();

        $hari = $this->getHari($date, $overtime->staff->isJaga());

        $calculator = new OtCalculatorService();
        $result = $calculator->kira($overtime, $tarikhYMD, $from, $to, $startTime, $endTime, $waktuKerja, $hari, $sebagai);

        return [$result, $tarikh, $waktuKerja, $hari, $from, $to, $sebagai];
    }

    public function index(Ot $overtime, OtTugas $task)
    {
        $claims = OtBayaran::with('hour')
            ->where('ot_id', $overtime->id)
            ->where('ot_tugas_id', $task->id)
            ->where('nogaji', auth()->nogaji())
            ->get();

        $tasks = OtTugas::where('ot_id', $overtime->id)->get();

        return $this->view('overtimes.claims.index', [
            'title' => 'Tuntutan Bayaran',
            'overtime' => $overtime,
            'task' => $task,
            'tasks' => $tasks,
            'claims' => $claims,
        ]);
    }

    public function create(Ot $overtime, OtTugas $task)
    {
        $overtime->load('staff.position');

        $otHours = $overtime->staff->isJaga()
            ? OtWaktu::forJaga()->get()
            : OtWaktu::forUser()->get();

        $dates = $this->getDateRange($task);

        $dutyAs = Sebagai::cases();
        $days = Hari::cases();

        return $this->view('overtimes.claims.create', [
            'title' => 'Tambah Tuntutan Bayaran',
            'overtime' => $overtime,
            'task' => $task,
            'hours' => $otHours,
            'minDate' => $dates['minDate'],
            'maxDate' => $dates['maxDate'],
            'fromSlider' => 7 * 60,
            'toSlider' => 19 * 60,
            'dutyAs' => $dutyAs,
            'days' => $days,
        ]);
    }

    public function store(Ot $overtime, OtTugas $task)
    {
        $overtime->load('staff.position');

        $rules = [
            'tarikh' => 'required',
            'waktu_kerja' => 'required',
            'lebih_masa' => 'required',
        ];

        if ($overtime->staff->isJaga()) {
            $rules['hari'] = 'required';
        }

        if ($overtime->staff->isPemandu()) {
            $rules['sebagai'] = 'required';
        }

        request()->validate($rules);

        $action = request()->action;

        if ($action === 'calculate') {
            [$result, $tarikh, $waktuKerja, $hari, $from, $to, $sebagai] = $this->handleCalculate($overtime);

            if (isset($result['error'])) {
                return back()
                    ->withInput(
                        ['waktu_kerja' => $waktuKerja]
                        + compact('hari', 'tarikh', 'from', 'to', 'sebagai')
                    )
                    ->withErrors(['lebih_masa' => $result['error']]);
            }

            return back()->withInput(
                $result
                + compact('tarikh', 'sebagai')
                + ['waktu_kerja' => $waktuKerja]
            );
        }

        if ($action === 'store') {

            OtBayaran::create([
                'ot_id' => $overtime->id,
                'ot_tugas_id' => $task->id,
                'nogaji' => $overtime->nogaji,
                'tarikh' => request()->tarikh,
                'hari' => request()->hari,
                'waktu_kerja' => request()->waktu_kerja,
                'sebagai' => request()->sebagai,
                'masa_mula' => request()->masa_mula,
                'masa_tamat' => request()->masa_tamat,
                'jam_siang' => request()->jam_siang,
                'jam_malam' => request()->jam_malam,
                'jumlah_jam_siang' => request()->jumlah_jam_siang,
                'jumlah_jam_malam' => request()->jumlah_jam_malam,
                'semasa' => now(),
            ]);

            redirect()
                ->route('overtimes.claims.index', ['overtime' => $overtime->id, 'task' => $task->id])
                ->with('success', 'Rekod berjaya disimpan.');
        }
    }

    public function edit(Ot $overtime, OtTugas $task, OtBayaran $claim)
    {
        $overtime->load('staff.position');

        $otHours = $overtime->staff->isJaga()
            ? OtWaktu::forJaga()->get()
            : OtWaktu::forUser()->get();

        $dates = $this->getDateRange($task);

        $dutyAs = Sebagai::cases();
        $days = Hari::cases();

        $dateStr = Carbon::createFromFormat('d/m/Y', $claim->tarikh)->startOfDay();
        $fromSlider = $dateStr->diffInMinutes(Carbon::parse($claim->masa_mula));
        $toSlider = $dateStr->diffInMinutes(Carbon::parse($claim->masa_tamat));

        $this->view('overtimes.claims.edit', [
            'title' => 'Sunting Tuntutan Bayaran',
            'overtime' => $overtime,
            'task' => $task,
            'claim' => $claim,
            'hours' => $otHours,
            'minDate' => $dates['minDate'],
            'maxDate' => $dates['maxDate'],
            'fromSlider' => $fromSlider,
            'toSlider' => $toSlider,
            'dutyAs' => $dutyAs,
            'days' => $days,
        ]);
    }

    public function update(Ot $overtime, OtTugas $task, OtBayaran $claim)
    {
        $overtime->load('staff.position');

        $rules = [
            'tarikh' => 'required',
            'waktu_kerja' => 'required',
            'lebih_masa' => 'required',
        ];

        if ($overtime->staff->isJaga()) {
            $rules['hari'] = 'required';
        }

        request()->validate($rules);

        $action = request()->action;

        if ($action === 'calculate') {
            [$result, $tarikh, $waktuKerja, $hari, $from, $to, $sebagai] = $this->handleCalculate($overtime);

            if (isset($result['error'])) {
                return back()
                    ->withInput(
                        ['waktu_kerja' => $waktuKerja]
                        + compact('hari', 'tarikh', 'from', 'to', 'sebagai')
                    )
                    ->withErrors(['lebih_masa' => $result['error']]);
            }

            return back()->withInput(
                $result
                + compact('tarikh', 'sebagai')
                + ['waktu_kerja' => $waktuKerja]
            );
        }

        if ($action === 'store') {

            $claim->update([
                'tarikh' => request()->tarikh,
                'hari' => request()->hari,
                'waktu_kerja' => request()->waktu_kerja,
                'sebagai' => request()->sebagai,
                'masa_mula' => request()->masa_mula,
                'masa_tamat' => request()->masa_tamat,
                'jam_siang' => request()->jam_siang,
                'jam_malam' => request()->jam_malam,
                'jumlah_jam_siang' => request()->jumlah_jam_siang,
                'jumlah_jam_malam' => request()->jumlah_jam_malam,
                'semasa' => now(),
            ]);

            redirect()
                ->route('overtimes.claims.index', ['overtime' => $overtime->id, 'task' => $task->id])
                ->with('success', 'Rekod berjaya disimpan.');
        }
    }

    public function destroy(Ot $overtime, OtTugas $task, OtBayaran $claim)
    {
        $claim->delete();

        redirect()
            ->route('overtimes.claims.index', ['overtime' => $overtime->id, 'task' => $task->id])
            ->with('success', 'Rekod berjaya dipadam.');
    }
}