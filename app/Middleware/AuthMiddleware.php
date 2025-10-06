<?php

namespace App\Middleware;

class AuthMiddleware
{
    public function handle()
    {
        if (! auth()->check()) {
            redirect('/login');
        }
    }
}
