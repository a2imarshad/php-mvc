<?php

namespace App\Controllers;

class BaseController
{
    /**
     * Default layout for controller
     */
    protected string $layout = 'app';

    /**
     * Render a view inside a layout
     */
    protected function view(string $path, array $data = [], string $layout = null)
    {
        $viewFile = view_path($path);
        $layoutFile = view_path("layouts/".($layout ?? $this->layout));

        if (! file_exists($viewFile)) {
            throw new \Exception("View [$path] not found. Resolved to [$viewFile]");
        }

        if (! file_exists($layoutFile)) {
            throw new \Exception("Layout [$layoutFile] not found.");
        }

        // render child view into buffer
        extract($data);
        ob_start();
        include $viewFile;
        $viewContent = ob_get_clean();

        // render layout (echo $viewContent inside)
        include $layoutFile;
    }

    /**
     * Render raw view without layout
     */
    protected function render(string $path, array $data = [])
    {
        $viewFile = view_path($path);

        if (! file_exists($viewFile)) {
            throw new \Exception("View [$path] not found.");
        }

        extract($data);
        include $viewFile;
    }

    /**
     * Authorization ala Laravel:
     * $this->authorize('approve', $overtime);
     */
    protected function authorize(string $ability, $model): void
    {
        if (! can($ability, $model)) {
            abort(403);
        }
    }

    /**
     * JSON response helper
     */
    protected function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
