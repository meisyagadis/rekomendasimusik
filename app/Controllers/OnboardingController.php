<?php
// app/Controllers/OnboardingController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Genre;
use App\Models\User;

class OnboardingController extends Controller
{
    public function show()
    {
        $genres = Genre::all();
        $user = auth_user();

        $selected = [];
        if (!empty($user['genre_favorit'])) {
            $selected = array_map('trim', explode(',', $user['genre_favorit']));
        }

        $this->view('onboarding.genre', [
            'title' => 'Pilih Genre Favoritmu — MusicRec',
            'genres' => $genres,
            'selected' => $selected
        ]);
    }

    public function store()
    {
        require_csrf(false, '/onboarding/genre');
        $user = auth_user();
        $selectedGenres = $_POST['genres'] ?? [];

        if (!is_array($selectedGenres) || empty($selectedGenres)) {
            set_flash('error', 'Pilih minimal 1 genre musik favoritmu.');
            redirect('/onboarding/genre');
            return;
        }

        // Validasi genre harus ada di master genres
        $masterGenres = Genre::pluckNames();
        $validGenres = [];
        foreach ($selectedGenres as $g) {
            $cleanG = trim($g);
            if (in_array($cleanG, $masterGenres)) {
                $validGenres[] = $cleanG;
            }
        }

        if (empty($validGenres)) {
            set_flash('error', 'Genre yang dipilih tidak valid.');
            redirect('/onboarding/genre');
            return;
        }

        // Format string dipisah koma sesuai kontrak
        $genreString = implode(', ', $validGenres);

        // Update database
        User::update($user['id_user'], [
            'genre_favorit' => $genreString,
            'onboarding_selesai' => 1
        ]);

        // Perbarui session
        $_SESSION['user']['genre_favorit'] = $genreString;
        $_SESSION['user']['onboarding_selesai'] = 1;

        set_flash('success', 'Preferensi musik berhasil disimpan! Selamat datang di HOREGSSS.');
        redirect('/dashboard');
    }
}
