<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        helper('form');
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if ($this->request->getPost()) {

            $rules = [
                'username' => 'required|min_length[6]',
                'password' => 'required|min_length[7]'
            ];

            if ($this->validate($rules)) {

                $username = $this->request->getVar('username');
                $password = $this->request->getVar('password');

                $dataUser = $this->userModel
                    ->where(['username' => $username])
                    ->first();

                if ($dataUser) {

                    if (password_verify($password, $dataUser['password'])) {

                        session()->set([
                            'id'         => $dataUser['id'],
                            'username'   => $dataUser['username'],
                            'email'      => $dataUser['email'],
                            'role'       => $dataUser['role'],
                            'isLoggedIn' => true
                        ]);

                        return redirect()->to('/');
                    } else {
                        session()->setFlashdata('failed', 'Username & Password Salah');
                        return redirect()->back();
                    }

                } else {
                    session()->setFlashdata('failed', 'Username Tidak Ditemukan');
                    return redirect()->back();
                }

            } else {

                session()->setFlashdata('failed', $this->validator->listErrors());
                return redirect()->back();

            }
        }

        return view('auth/login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}