<?php

// namespace App\Controllers;

// use App\Models\User;
// use App\Models\Staff;

// class AccountController extends BaseController
// {
//     protected string $layout = 'guest';

//     public function index()
//     {
//         return $this->view('auth/register', [
//             'title' => 'Halaman Utama'
//         ]);
//     }

//     public function create()
//     {
//         return $this->view('auth/create', [
//             'title' => 'Log Masuk'
//         ]);
//     }

//     public function store()
//     {
//         request()->validate([
//             'username' => 'required|digits:12',
//             'password' => 'required'
//         ]);

//         $staff = Staff::where('nokp', request()->username)
//             ->active()
//             ->first();

//         if (! $staff) {
//             session()->setErrors(['failed' => 'Butiran ini tidak sepadan dengan rekod kami.']);
//             back();
//         }

//         $user = User::where('nokp', request()->username)
//             ->where('nogaji', $staff->nogaji)
//             ->first();

//         if ($user) {

//             if (password_verify(request()->password, $user->password)) {

//                 auth()->login([
//                     'nogaji' => $staff->nogaji
//                 ]);

//                 session()->flash('success', 'Selamat datang, '.displayName($staff->nama).'!');
//                 redirect('dashboard');
//             }

//             session()->setErrors(['failed' => 'Butiran ini tidak sepadan dengan rekod kami.']);
//             back();
//         }

//         $passwordHash = password_hash($staff->nogaji, PASSWORD_DEFAULT);

//         $newUser = User::create([
//             'nogaji' => $staff->nogaji,
//             'nokp' => $staff->nokp,
//             'password' => $passwordHash,
//         ]);

//         if ($newUser) {

//             auth()->login([
//                 'nogaji' => $staff->nogaji
//             ]);

//             session()->flash('success', 'Selamat datang, '.displayName($staff->nama).'!');
//             redirect('dashboard');
//         }

//         session()->setErrors(['failed' => 'Butiran ini tidak sepadan dengan rekod kami.']);
//         back();

//     }

//     public function destroy()
//     {
//         auth()->logout();
//         redirect('/');
//     }

// }