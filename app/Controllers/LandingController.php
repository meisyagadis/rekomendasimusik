<?php
// app/Controllers/LandingController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use PDO;

class LandingController extends Controller
{
    public function index()
    {
        // Jika pengguna sudah login, arahkan langsung ke dashboard sesuai perannya
        if (is_auth()) {
            $user = auth_user();
            if ($user['role'] === 'admin') {
                redirect('/admin');
            }
            if (!$user['onboarding_selesai']) {
                redirect('/onboarding/genre');
            }
            redirect('/dashboard');
        }

        $this->renderLandingPage();
    }

    public function show()
    {
        $this->renderLandingPage();
    }

    private function renderLandingPage()
    {
        $pdo = Database::getConnection();

        // Ambil statistik ringkas untuk landing page
        $totalSongs = $pdo->query("SELECT COUNT(*) FROM songs")->fetchColumn() ?: 361;
        $totalGenres = $pdo->query("SELECT COUNT(*) FROM genres")->fetchColumn() ?: 10;
        
        // Ambil 12 lagu pilihan representatif lintas genre untuk showcase
        $stmt = $pdo->query("
            SELECT id_song, spotify_track_id, judul_lagu, nama_artis, genre, emotion, album_cover_url, preview_url
            FROM songs 
            WHERE album_cover_url IS NOT NULL AND album_cover_url != ''
            ORDER BY FIELD(genre, 'Folk/Indie', 'Pop', 'R&B', 'Rock', 'Pop Punk', 'Jazz', 'Dangdut', 'Emo'), id_song ASC
            LIMIT 12
        ");
        $featuredSongs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Hitung total artis unik
        $totalArtists = $pdo->query("SELECT COUNT(DISTINCT nama_artis) FROM songs")->fetchColumn() ?: 120;

        // Ambil daftar genre populer
        $genres = $pdo->query("SELECT nama_genre FROM genres ORDER BY id_genre ASC LIMIT 10")->fetchAll(PDO::FETCH_COLUMN);

        $this->view('landing', [
            'title' => 'MusicRec — Sistem Rekomendasi Musik Berbasis Lirik, Emosi & Spotify',
            'totalSongs' => $totalSongs,
            'totalGenres' => $totalGenres,
            'totalArtists' => $totalArtists,
            'featuredSongs' => $featuredSongs,
            'genres' => $genres,
            'isAuth' => is_auth(),
            'currentUser' => auth_user()
        ]);
    }
}
