<?php

namespace Core;

class Auth
{
    public static function can(string $action, int $resourceUserId): bool
    {
        if (! isset($_SESSION['user_id'])) {
            return false;
        }

        $currentUserId = (int) $_SESSION['user_id'];

        // User can only manage their own resources
        return $currentUserId === $resourceUserId;
    }

    public static function authorize(string $action, int $resourceUserId): void
    {
        if (! self::can($action, $resourceUserId)) {

            http_response_code(403);

            if (file_exists('views/errors/403.php')) {
                require 'views/errors/403.php';
                exit;
            } else {
                die('403 - Forbidden');
            }
        }
    }
}