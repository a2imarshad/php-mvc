<?php

function displayName($name)
{
    $parts = preg_split('/\s+BIN\s+|\s+BINTI\s+/i', $name);
    $first = $parts[0] ?? $name;
    return ucwords(strtolower($first));
}

function url($path = '')
{
    $base = rtrim(config('app.url'), '/');

    return $base.'/'.ltrim($path, '/');
}

function asset($path)
{
    return url('assets/'.ltrim($path, '/'));
}

function storage($path)
{
    return url('storage/'.ltrim($path, '/'));
}

function selected($key, $value)
{
    return $key == $value ? 'selected' : '';
}

function checked($key, $value, )
{
    return $key == $value ? 'checked' : '';
}

function is_active($patterns, $class = 'active')
{
    global $router;

    $currentName = $router->currentRouteName();
    $currentUri = strtok($_SERVER['REQUEST_URI'], '?');

    // allow single string or array
    $patterns = (array) $patterns;

    foreach ($patterns as $pattern) {
        // ✅ check by route name (exact or wildcard)
        if ($currentName) {
            if (str_ends_with($pattern, '.*')) {
                $prefix = rtrim($pattern, '.*');
                if (str_starts_with($currentName, $prefix))
                    return $class;
            }
            if ($currentName === $pattern)
                return $class;
        }

        // ✅ fallback: check by URI path (for unnamed routes)
        if ($pattern && str_ends_with($pattern, '/*')) {
            $prefix = rtrim($pattern, '/*');
            if (str_starts_with($currentUri, $prefix))
                return $class;
        }
        if ($currentUri === $pattern)
            return $class;
    }

    return '';
}


function is_open($patterns)
{
    // Support string or array
    $patterns = (array) $patterns;

    // If any pattern matches → return "open show"
    foreach ($patterns as $pattern) {
        if (is_active($pattern)) {
            return 'open show';
        }
    }
    return '';
}

function push(string $section): void
{
    $GLOBALS['_section_current'] = $section;
    ob_start();
}

function endpush(string $section = null): void
{
    $section = $section ?: ($GLOBALS['_section_current'] ?? null);
    if (! $section)
        return;

    $content = ob_get_clean();
    $GLOBALS['_sections'][$section][] = $content;
    unset($GLOBALS['_section_current']);
}


function stack(string $section): void
{
    if (! empty($GLOBALS['_sections'][$section])) {
        echo implode("\n", $GLOBALS['_sections'][$section]);
    }
}