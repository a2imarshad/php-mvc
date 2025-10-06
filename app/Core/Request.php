<?php

namespace App\Core;

class Request
{
    protected $data;

    public function __construct()
    {
        $this->data = array_merge($_GET, $_POST);
    }

    public function all()
    {
        return $this->data;
    }
    public function input($key, $default = null)
    {
        return $this->data[$key] ?? $default;
    }
    public function __get($key)
    {
        return $this->input($key);
    }
    public function has($key)
    {
        return isset($this->data[$key]);
    }
    public function file($key)
    {
        return $_FILES[$key] ?? null;
    }

    public function validate($rules)
    {
        return validator()->validate($this->data, $rules);
    }
}
