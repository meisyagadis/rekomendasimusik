<?php
// app/Controllers/Admin/UserController.php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Genre;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $page = (int)($_GET['page'] ?? 1);
        $search = trim($_GET['search'] ?? '');
        $data = User::paginate($page, 10, $search);

        $this->view('admin.users.index', [
            'title' => 'Kelola Pengguna — Admin MusicRec',
            'users' => $data['data'],
            'total' => $data['total'],
            'page' => $data['page'],
            'totalPages' => $data['total_pages'],
            'search' => $search
        ]);
    }

    public function create()
    {
        $genres = Genre::all();
        $this->view('admin.users.create', [
            'title' => 'Tambah Pengguna Baru — Admin MusicRec',
            'genres' => $genres
        ]);
    }

    public function store()
    {
        require_csrf(false, '/admin/users');
        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';
        $selectedGenres = $_POST['genres'] ?? [];

        $errors = [];
        if (empty($nama)) $errors['nama'] = 'Nama wajib diisi.';
        if (empty($email)) {
            $errors['email'] = 'Email wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        } elseif (User::findByEmail($email)) {
            $errors['email'] = 'Email sudah digunakan.';
        }

        if (empty($password)) {
            $errors['password'] = 'Password wajib diisi.';
        } elseif (strlen($password) < 6) {
            $errors['password'] = 'Password minimal 6 karakter.';
        }

        if (!in_array($role, ['admin', 'user'])) {
            $role = 'user';
        }

        if (!empty($errors)) {
            $genres = Genre::all();
            $this->view('admin.users.create', [
                'title' => 'Tambah Pengguna Baru — Admin MusicRec',
                'genres' => $genres,
                'errors' => $errors,
                'old' => ['nama' => $nama, 'email' => $email, 'role' => $role]
            ]);
            return;
        }

        $genreString = !empty($selectedGenres) ? implode(', ', $selectedGenres) : null;

        User::create([
            'nama' => $nama,
            'email' => $email,
            'password' => $password,
            'role' => $role,
            'genre_favorit' => $genreString,
            'onboarding_selesai' => !empty($genreString) ? 1 : 0
        ]);

        set_flash('success', "Pengguna {$nama} berhasil ditambahkan!");
        redirect('/admin/users');
    }

    public function edit(array $params)
    {
        $id = (int)($params['id_user'] ?? 0);
        $user = User::findById($id);

        if (!$user) {
            set_flash('error', 'Pengguna tidak ditemukan.');
            redirect('/admin/users');
            return;
        }

        $genres = Genre::all();
        $selectedGenres = !empty($user['genre_favorit']) ? array_map('trim', explode(',', $user['genre_favorit'])) : [];

        $this->view('admin.users.edit', [
            'title' => 'Edit Pengguna — Admin MusicRec',
            'user' => $user,
            'genres' => $genres,
            'selectedGenres' => $selectedGenres
        ]);
    }

    public function update(array $params)
    {
        require_csrf(false, '/admin/users');
        $id = (int)($params['id_user'] ?? 0);
        $user = User::findById($id);

        if (!$user) {
            set_flash('error', 'Pengguna tidak ditemukan.');
            redirect('/admin/users');
            return;
        }

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? 'user';
        $selectedGenres = $_POST['genres'] ?? [];

        $errors = [];
        if (empty($nama)) $errors['nama'] = 'Nama wajib diisi.';
        if (empty($email)) {
            $errors['email'] = 'Email wajib diisi.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format email tidak valid.';
        } else {
            $existing = User::findByEmail($email);
            if ($existing && $existing['id_user'] != $id) {
                $errors['email'] = 'Email sudah digunakan oleh user lain.';
            }
        }

        if (!empty($password) && strlen($password) < 6) {
            $errors['password'] = 'Password baru minimal 6 karakter.';
        }

        if (!empty($errors)) {
            $genres = Genre::all();
            $this->view('admin.users.edit', [
                'title' => 'Edit Pengguna — Admin MusicRec',
                'user' => $user,
                'genres' => $genres,
                'selectedGenres' => $selectedGenres,
                'errors' => $errors
            ]);
            return;
        }

        $genreString = !empty($selectedGenres) ? implode(', ', $selectedGenres) : null;

        $updateData = [
            'nama' => $nama,
            'email' => $email,
            'role' => $role,
            'genre_favorit' => $genreString
        ];
        if (!empty($password)) {
            $updateData['password'] = $password;
        }

        User::update($id, $updateData);

        // Jika admin sedang mengedit akunnya sendiri, update juga session
        if ($user['id_user'] == auth_user()['id_user']) {
            $_SESSION['user']['nama'] = $nama;
            $_SESSION['user']['email'] = $email;
            $_SESSION['user']['role'] = $role;
            $_SESSION['user']['genre_favorit'] = $genreString;
        }

        set_flash('success', "Data pengguna {$nama} berhasil diperbarui!");
        redirect('/admin/users');
    }

    public function destroy(array $params)
    {
        require_csrf(false, '/admin/users');
        $id = (int)($params['id_user'] ?? 0);
        $currentAdmin = auth_user();

        // Cegah admin menghapus akunnya sendiri sesuai DoD P1-10
        if ($id === (int)$currentAdmin['id_user']) {
            set_flash('error', 'Tindakan ditolak! Anda tidak dapat menghapus akun Anda sendiri.');
            redirect('/admin/users');
            return;
        }

        $user = User::findById($id);
        if ($user) {
            User::delete($id);
            set_flash('success', "Pengguna {$user['nama']} berhasil dihapus.");
        } else {
            set_flash('error', 'Pengguna tidak ditemukan.');
        }

        redirect('/admin/users');
    }
}
