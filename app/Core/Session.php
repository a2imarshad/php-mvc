<?php

namespace App\Core;

class Session
{
    public function all()
    {
        return $_SESSION ?? [];
    }

    public function get($key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    public function put($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    public function has($key)
    {
        return isset($_SESSION[$key]);
    }

    public function forget($key)
    {
        unset($_SESSION[$key]);
    }

    public function flush()
    {
        $_SESSION = [];
    }

    public function flash($key, $value)
    {
        $_SESSION['_flash'][$key] = $value;
    }

    public function getFlash($key, $default = null)
    {
        $value = $_SESSION['_flash'][$key] ?? $default;
        if (isset($_SESSION['_flash'][$key])) {
            unset($_SESSION['_flash'][$key]); // remove after read
        }
        return $value;
    }

    public function setOld($data)
    {
        $_SESSION['_old'] = $data;
    }

    public function old($key, $default = '')
    {
        $value = $_SESSION['_old'][$key] ?? $default;
        return $value;
    }

    public function clearOld()
    {
        unset($_SESSION['_old']);
    }

    public function setErrors($errors)
    {
        $_SESSION['_errors'] = $errors;
    }

    public function errors($key = null)
    {
        $errors = $_SESSION['_errors'] ?? [];
        return $key ? ($errors[$key] ?? []) : $errors;
    }

    public function hasErrors()
    {
        return ! empty($_SESSION['_errors'] ?? []);
    }

    public function errorFirst($key)
    {
        $errors = $this->errors($key);
        return is_array($errors) ? reset($errors) : $errors;
    }

    public function clearErrors()
    {
        unset($_SESSION['_errors']);
    }

    public function checkInactivity()
    {
        $lifetime = config('session.lifetime');

        $now = time();

        if ($this->has('user')) {
            if ($this->has('last_activity')) {
                $inactive = ($now - $this->get('last_activity')) / 60;
                if ($inactive > $lifetime) {
                    $this->flush();
                    abort(419);
                }
            }

            $this->put('last_activity', $now);
        }
    }
}
