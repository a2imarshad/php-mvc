<?php

namespace App\Models;

class User extends BaseModel
{
    protected $table = 'pengguna';
    protected $hidden = ['password'];

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'nogaji', 'nogaji')->withDefault();
    }

    public function getNamaAttribute()
    {
        return $this->staff->nama ?? null;
    }

    public function getBahagianAttribute()
    {
        return $this->staff->department->nama_pendek ?? null;
    }

    public function getJawatanAttribute()
    {
        return $this->staff->position->jawatan ?? null;
    }

    public function isSuperAdmin()
    {
        // return $this->nogaji === 'T0309';
    }

    public function hasRole($roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles);
        }

        return $this->role === $roles;
    }


    // public function assignRole(string $role): void
    // {
    //     $this->role = $role;
    //     $this->save();
    // }

    public function isAdmin()
    {
        return auth()->activeRole() === 'kew' || $this->isSuperAdmin();
    }

    public function isTimbalan()
    {
        return $this->hasRole('timbalan');
    }

    public function isUser()
    {
        return auth()->activeRole() === 'user';
    }

    public function hasJawatan(array $positions): bool
    {
        return in_array($this->staff->jawatan, $positions);
    }

    public function isJaga()
    {
        return $this->isUser() && $this->hasJawatan(Jawatan::JAGA);
    }

    public function isPemandu()
    {
        return $this->isUser() && $this->hasJawatan(Jawatan::PEMANDU);
    }
}
