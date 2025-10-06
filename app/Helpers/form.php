<?php

function old($key, $default = '')
{
    return session()->old($key, $default);
}

function method(string $method): string
{
    $method = strtoupper($method);

    if (in_array($method, ['PUT', 'PATCH', 'DELETE'])) {
        return '<input type="hidden" name="_method" value="'.$method.'">';
    }

    return '';
}

function error_class($key)
{
    return session()->errors($key) ? 'is-invalid' : '';
}

function error_feedback($key)
{
    $message = session()->errorFirst($key);
    return $message ? '<div class="d-block invalid-feedback animate fade-in">'.htmlspecialchars($message).'</div>' : '';
}