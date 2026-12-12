<?php
// app/Controllers/Auth/RegisterController.php

namespace App\Controllers\Auth;

use App\Core\Controller;
use App\Models\User;

class RegisterController extends Controller
{
    public function show()
    {
        $this->view('auth.register', [
            'title' => 'Daftar Akun Baru — MusicRec'
        ]);
    }

    public function register()
    {
        require_csrf(false, '/register');
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirmation'] ?? '';

        $errors = [];

        if (empty($nama)) {
            $errors['nama'] = 'Nama lengkap wajib diisi.';
        } elseif (mb_strlen($nama) > 100) {
            $errors['nama'] = 'Nama maksimal 100 karakter.';
        }

        if (empty($email)) {
            $errors['email'] = 'Alamat email wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        } elseif (User::findByEmail($email)) {
            $errors['email'] = 'Alamat email sudah terdaftar dalam sistem.';
        }

        if (empty($password)) {
            $errors['password'] = 'Kata sandi wajib diisi.';
        } elseif (mb_strlen($password, 'UTF-8') < 6) {
            $errors['password'] = 'Kata sandi minimal harus 6 karakter atau lebih.';
        }

        if ($password !== $confirm) {
            $errors['password_confirmation'] = 'Konfirmasi kata sandi tidak cocok.';
        }

        if (!empty($errors)) {
            $this->view('auth.register', [
                'title' => 'Daftar Akun Baru — MusicRec',
                'errors' => $errors,
                'old' => ['nama' => $nama, 'email' => $email]
            ]);
            return;
        }

        // Simpan user baru (role default = user, onboarding_selesai = 0)
        $userId = User::create([
            'nama' => $nama,
            'email' => $email,
            'password' => $password,
            'role' => 'user',
            'onboarding_selesai' => 0
        ]);

        session_regenerate_id(true);
        $newUser = User::findById($userId);
        if ($newUser) {
            unset($newUser['password']);
        }
        $_SESSION['user'] = $newUser;

        set_flash('success', 'Registrasi berhasil! Silakan pilih genre musik favoritmu.');
        redirect('/onboarding/genre');
    }
}
