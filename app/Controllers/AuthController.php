<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login(): string
    {
        return view('login', [
            'error' => session()->getFlashdata('loginError'),
            'message' => session()->getFlashdata('message'),
        ]);
    }

    public function register(): string
    {
        return view('register', [
            'errors' => session()->getFlashdata('registrationErrors') ?? [],
        ]);
    }

    public function createAccount()
    {
        $rules = [
            'full_name' => 'required|max_length[100]',
            'email' => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password' => 'required|min_length[8]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            session()->setFlashdata('registrationErrors', $this->validator->getErrors());

            return redirect()->to(site_url('register'));
        }

        (new UserModel())->insert([
            'full_name' => trim((string) $this->request->getPost('full_name')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        session()->setFlashdata('message', 'Your account has been created. You can now log in.');

        return redirect()->to(site_url('login'));
    }

    public function profile()
    {
        $user = (new UserModel())->find(session()->get('user_id'));
        if (! $user) {
            session()->destroy();

            return redirect()->to(site_url('login'));
        }

        return view('profile', ['user' => $user]);
    }

    public function attemptLogin()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $user = (new UserModel())->where('email', $email)->first();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            session()->setFlashdata('loginError', 'Email or password is incorrect.');

            return redirect()->to(site_url('login'));
        }

        session()->regenerate();
        session()->set([
            'user_id' => (int) $user['id'],
            'user_name' => $user['full_name'],
        ]);

        return redirect()->to(site_url('/'));
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('/'));
    }
}
