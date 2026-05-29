<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function process()
    {
        $model = new UserModel();

        $username = $this->request->getPost('username');

        $password = $this->request->getPost('password');

        // Cari user berdasarkan username saja
        $user = $model->where('username', $username)->first();

        // Verify password hash
        if($user && password_verify($password, $user['password'])) {

            session()->set([

                'logged_in' => true,

                'user_id' => $user['id'],

                'username' => $user['username'],

                'role' => $user['role']

            ]);

            if($user['role'] == 'admin') {

    return redirect()->to('/dashboard')
        ->with('success', 'Welcome Admin');

}

if($user['role'] == 'farmer') {

    return redirect()->to('/farmer')
        ->with('success', 'Welcome Farmer');

}

if($user['role'] == 'roaster') {

    return redirect()->to('/roaster')
        ->with('success', 'Welcome Roaster');

}

if($user['role'] == 'distributor') {

    return redirect()->to('/distributor')
        ->with('success', 'Welcome Distributor');

}

        } else {

            return redirect()->back()
                ->with('error', 'Username atau Password salah');

        }
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}