<?php

namespace App\Middleware;

use Core\Middleware;

class AuthMiddleware extends Middleware
{
    public function handle(): bool
    {
        if (! isset($_SESSION['user_id'])) {
            $this->redirect('/login');
            return false;
        }
        return true;
    }
}