<?php

namespace App\Policies;

use App\Models\Ot;
use App\Models\User;
use App\Enums\Status;
use App\Services\OtCheckService;

class OtPolicy
{
    public function view(User $user, Ot $ot)
    {
        return $user->isAdmin()
            || $this->support($user, $ot)
            || $this->approve($user, $ot)
            || $user->nogaji === $ot->nogaji;
    }

    public function create(User $user)
    {
        return $user->isUser() && $user->staff->kumpulan != 'A';
    }

    public function update(User $user, Ot $ot)
    {
        return $user->isAdmin()
            || $this->support($user, $ot)
            || $this->approve($user, $ot)
            || ($user->nogaji === $ot->nogaji
                && in_array($ot->status_tuntutan, [Status::BARU, Status::PEMBETULAN]));
    }

    public function delete(User $user, Ot $ot)
    {
        return $user->isAdmin()
            || ($user->nogaji === $ot->nogaji
                && in_array($ot->status_status, [Status::BARU, Status::PEMBETULAN]));
    }

    public function upload(User $user, Ot $ot)
    {
        return $user->nogaji === $ot->nogaji && $ot->terima_tuntutan == 'T';
    }

    // public function send(User $user, Ot $ot)
    // {
    //     return $user->nogaji === $ot->nogaji
    //         && $ot->status_tuntutan === Status::BARU;
    // }

    public function send(User $user, Ot $ot)
    {
        if ($user->nogaji !== $ot->nogaji || $ot->status_tuntutan !== Status::BARU) {
            return false;
        }

        if ($ot->sum_jumlah_jam == 0) {
            return false;
        }

        if (! OtCheckService::hasJmaya($user, $ot)) {
            return false;
        }

        if (OtCheckService::requiresMemo($ot) && ! OtCheckService::hasMemo($user, $ot)) {
            return false;
        }

        return true;
    }

    public function return(User $user, Ot $ot)
    {
        return $this->support($user, $ot)
            || $this->approve($user, $ot)
            || ($user->nogaji === $ot->nogaji
                && $ot->status_tuntutan === Status::SOKONGAN);
    }

    public function support(User $user, Ot $ot)
    {
        return $user->nogaji === $ot->penyokong_id
            && $ot->semasa_penyokong != null;
    }

    public function approve(User $user, Ot $ot)
    {
        return $user->nogaji === $ot->pelulus_id
            && $ot->semasa_pelulus != null;
    }
}
