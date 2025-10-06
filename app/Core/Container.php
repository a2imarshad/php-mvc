<?php

namespace App\Core;

class Container
{
    protected $bindings = [];

    public function bind($key, $value)
    {
        $this->bindings[$key] = $value;
    }

    public function get($key)
    {
        return $this->bindings[$key] ?? null;
    }
}
