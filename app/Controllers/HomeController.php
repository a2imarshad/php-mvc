<?php

namespace App\Controllers;

class HomeController extends BaseController
{
    public function dashboard()
    {
        return $this->view('dashboard', [
            'title' => 'Dashboard'
        ]);
    }
}