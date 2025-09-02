<?php

namespace App\Middleware;

use Core\Middleware;

class GuestMiddleware extends Middleware
{
    public function handle(): bool
    {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
            return false;
        }
        return true;
    }
}