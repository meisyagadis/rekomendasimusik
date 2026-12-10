<?php
// app/Controllers/Auth/LoginController.php

namespace App\Controllers\Auth;

use App\Core\Controller;
use App\Models\User;

class LoginController extends Controller
{
    public function show()
    {
        $this->view('auth.login', [
            'title' => 'Masuk — MusicRec'
        ]);
    }

    public function login()
    {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $errors = [];

        if (empty($email)) {
            $errors['email'] = 'Email wajib diisi.';
        }
        if (empty($password)) {
            $errors['password'] = 'Kata sandi wajib diisi.';
        }

        if (empty($errors)) {
            $user = User::findByEmail($email);

            if (!$user || !password_verify($password, $user['password'])) {
                $errors['general'] = 'Email atau kata sandi salah. Silakan periksa kembali.';
            } else {
                // Set session
                unset($user['password']); // Hapus password dari memory session
                $_SESSION['user'] = $user;

                // Redirect berdasar role
                if ($user['role'] === 'admin') {
                    redirect('/admin');
                } else {
                    // Cek jika belum onboarding
                    if (!$user['onboarding_selesai']) {
                        redirect('/onboarding/genre');
                    } else {
                        redirect('/dashboard');
                    }
                }
                return;
            }
        }

        $this->view('auth.login', [
            'title' => 'Masuk — MusicRec',
            'errors' => $errors,
            'old' => ['email' => $email]
        ]);
    }

    public function logout()
    {
        unset($_SESSION['user']);
        session_destroy();
        redirect('/login');
    }
}
