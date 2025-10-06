<?php

namespace App\Controllers\Approval\Overtime;

use App\Models\Ot;
use App\Enums\Status;
use App\Models\Upload;
use App\Models\OtTugas;
use App\Controllers\BaseController;

class ApprovalOvertimeMonthController extends BaseController
{
    public function index()
    {
        $overtimes = Ot::with('staff.department')
            ->pendingApproval()
            ->orderByDesc('bulan')
            ->orderBy('id')
            ->get();

        return $this->view('approvals.overtimes.index', [
            'title' => 'Tuntutan Baharu',
            'overtimes' => $overtimes,
        ]);
    }

    public function show(Ot $overtime)
    {
        $overtime->load(['staff', 'staff.department', 'staff.position', 'staff.salary']);

        $tasks = OtTugas::with(['claims' => function ($query) {
            $query->orderBy('tarikh');
        }])
            ->where('ot_id', $overtime->id)
            ->orderBy('tarikh_mula')
            ->get();

        $taskWithoutMemos = OtTugas::where('ot_id', $overtime->id)
            ->where('memo', 0)
            ->get();

        $uploads = Upload::with('document')
            ->where('ot_id', $overtime->id)
            ->orderBy('semasa')
            ->get();

        $pemohon = (object) [
            'nama' => $overtime->staff->nama,
            'nogaji' => $overtime->nogaji,
            'nokp' => $overtime->staff->nokp,
            'jawatan' => $overtime->jawatan,
            'bahagian' => $overtime->bahagian,
            'kod' => $overtime->kod,
            'gred' => $overtime->gred,
        ];

        $showOpacityPenyokong = $overtime->semasa_penyokong ? 'opacity-75' : '';
        $disabledCheckboxPenyokong = $overtime->semasa_penyokong ? 'disabled' : '';

        $showOpacityPelulus = $overtime->semasa_pelulus ? 'opacity-75' : '';
        $disabledCheckboxPelulus = $overtime->semasa_pelulus ? 'disabled' : '';

        return $this->view('approvals.overtimes.show', [
            'title' => 'Semak Tuntutan Baharu',
            'overtime' => $overtime,
            'sidebar' => 'mini',
            'pemohon' => $pemohon,
            'tasks' => $tasks,
            'taskWithoutMemos' => $taskWithoutMemos,
            'uploads' => $uploads,
            'showOpacityPenyokong' => $showOpacityPenyokong,
            'disabledCheckboxPenyokong' => $disabledCheckboxPenyokong,
            'showOpacityPelulus' => $showOpacityPelulus,
            'disabledCheckboxPelulus' => $disabledCheckboxPelulus
        ]);
    }

    public function supporter(Ot $overtime)
    {
        request()->validate([
            'check_penyokong' => 'required|array|size:2',
        ]);

        $overtime->update([
            'status_tuntutan' => Status::KELULUSAN,
            'semasa_penyokong' => now(),
        ]);

        redirect()
            ->route('approvals.overtimes.index')
            ->with('success', 'Tuntutan berjaya disokong dan dihantar ke pegawai pelulus.');
    }

    public function approver(Ot $overtime)
    {
        $overtime->load(['staff', 'staff.department', 'staff.position', 'staff.salary']);

        $overtime->update([
            'gaji_semasa' => $overtime->staff->salary->gaji_semasa,
            'bahagian_semasa' => $overtime->staff->bahagian,
            'jawatan_semasa' => $overtime->staff->jawatan,
            'kod_semasa' => $overtime->staff->kod,
            'gred_semasa' => $overtime->staff->gred,
            'status_tuntutan' => Status::HANTAR_SEMULA,
            'semasa_hantar_semula' => now(),
        ]);

        redirect()
            ->route('overtime_records.index', ['year' => $overtime->tahun])
            ->with('success', 'Tuntutan berjaya dihantar semula ke BKEW.');
    }

    public function timbalan(Ot $overtime)
    {
        $overtime->load(['staff', 'staff.department', 'staff.position', 'staff.salary']);

        $overtime->update([
            'gaji_semasa' => $overtime->staff->salary->gaji_semasa,
            'bahagian_semasa' => $overtime->staff->bahagian,
            'jawatan_semasa' => $overtime->staff->jawatan,
            'kod_semasa' => $overtime->staff->kod,
            'gred_semasa' => $overtime->staff->gred,
            'status_tuntutan' => Status::HANTAR_SEMULA,
            'semasa_hantar_semula' => now(),
        ]);

        redirect()
            ->route('overtime_records.index', ['year' => $overtime->tahun])
            ->with('success', 'Tuntutan berjaya dihantar semula ke BKEW.');
    }

    public function admin(Ot $overtime)
    {
        $overtime->load(['staff', 'staff.department', 'staff.position', 'staff.salary']);

        $overtime->update([
            'gaji_semasa' => $overtime->staff->salary->gaji_semasa,
            'bahagian_semasa' => $overtime->staff->bahagian,
            'jawatan_semasa' => $overtime->staff->jawatan,
            'kod_semasa' => $overtime->staff->kod,
            'gred_semasa' => $overtime->staff->gred,
            'status_tuntutan' => Status::HANTAR_SEMULA,
            'semasa_hantar_semula' => now(),
        ]);

        redirect()
            ->route('overtime_records.index', ['year' => $overtime->tahun])
            ->with('success', 'Tuntutan berjaya dihantar semula ke BKEW.');
    }
}