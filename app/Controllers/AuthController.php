<?php

namespace App\Controllers;

class AuthController
{
    public function index()
    {
        view('auth.index');
    }

    public function login()
    {
        view('auth.login');
    }
}