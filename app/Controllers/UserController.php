<?php

namespace App\Controllers;

use App\Models\User;
use Core\Validator;
use Core\Auth;

class UserController
{
    public function index(): void
    {
        $users = User::all();
        view('users.index', compact('users'));
    }

    public function show(int $id): void
    {
        $user = User::find($id);

        if (! $user) {
            http_response_code(404);
            view('errors.404');
            return;
        }

        // Check authorization
        Auth::authorize('view', $user['id']);

        view('users.show', compact('user'));
    }

    public function store(): void
    {
        $validator = new Validator($_POST, [
            'name' => 'required|min:2|max:100',
            'email' => 'required|email',
            'password' => 'required|min:6'
        ]);

        if (! $validator->validate()) {
            $_SESSION['errors'] = $validator->errors();
            $_SESSION['old'] = $_POST;
            redirect('/users/create');
            return;
        }

        $data = [
            'name' => sanitize($_POST['name']),
            'email' => sanitize($_POST['email']),
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT)
        ];

        User::create($data);
        flashMessage('success', 'User created successfully');
        redirect('/users');
    }
}