<?php

namespace App\Controllers;

class AuthController extends BaseController
{
    protected string $layout = 'guest';

    public function index()
    {
        return $this->view('auth/landing', [
            'title' => 'Halaman Utama'
        ]);
    }

    public function create()
    {
        return $this->view('auth/login', [
            'title' => 'Log Masuk'
        ]);
    }

    public function store()
    {
        request()->validate([
            'username' => 'required|digits:12',
            'password' => 'required'
        ]);

        // $staff = Staff::where('nokp', request()->username)
        //     ->active()
        //     ->first();

        // if (! $staff) {
        //     session()->setErrors(['failed' => 'Butiran ini tidak sepadan dengan rekod kami.']);
        //     back();
        // }

        if (auth()->attempt(['username' => request()->username, 'password' => request()->password])) {

            redirect()
                ->route('dashboard')
                ->with('success', 'Selamat datang, '.displayName(auth()->user()->nama).'!');
        } else {

            back()
                ->withInput()
                ->withErrors(['failed' => 'Butiran ini tidak sepadan dengan rekod kami.']);
        }


        // $user = User::where('nokp', request()->username)
        //     ->where('nogaji', $staff->nogaji)
        //     ->first();

        // if ($user && password_verify(request()->password, $user->password)) {

        //     auth()->login($user);

        //     session()->flash('success', 'Selamat datang, '.displayName($staff->nama).'!');
        //     redirect('dashboard');
        // }

        // session()->setErrors(['failed' => 'Butiran ini tidak sepadan dengan rekod kami.']);
        // back();

        // $passwordHash = password_hash($staff->nogaji, PASSWORD_DEFAULT);

        // $newUser = User::create([
        //     'nogaji' => $staff->nogaji,
        //     'nokp' => $staff->nokp,
        //     'password' => $passwordHash,
        // ]);

        // if ($newUser) {

        //     auth()->login([
        //         'nogaji' => $staff->nogaji
        //     ]);

        //     session()->flash('success', 'Selamat datang, '.displayName($staff->nama).'!');
        //     redirect('dashboard');
        // }

        // session()->setErrors(['failed' => 'Butiran ini tidak sepadan dengan rekod kami.']);
        // back();

    }

    public function update()
    {
        $role = request()->role;
        auth()->switchRole($role);

        redirect()
            ->route('dashboard')
            ->with('success', 'Log masuk sebagai : '.roleName($role));
    }

    public function destroy()
    {
        auth()->logout();
        redirect('/');
    }

}