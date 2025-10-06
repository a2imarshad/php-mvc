<?php

namespace App\Models;

class Jawatan extends BaseModel
{
    protected $connection = 'staff';
    protected $table = 'jawatan';

    public const JAGA = [54, 56, 71];
    public const PEMANDU = [52, 70];
}
