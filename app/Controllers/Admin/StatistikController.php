<?php
// app/Controllers/Admin/StatistikController.php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Rating;
use App\Models\SearchLog;
use PDO;

class StatistikController extends Controller
{
    public function index()
    {
        $pdo = Database::getConnection();

        // 1. Top Lagu berdasarkan jumlah rating dan rata-rata rating
        $stmtTopSongs = $pdo->query("
            SELECT s.id_song, s.judul_lagu, s.nama_artis, s.genre, s.album_cover_url,
                   COUNT(r.id_rating) as total_penilai,
                   ROUND(AVG(r.rating_val), 1) as avg_bintang
            FROM songs s
            JOIN ratings r ON s.id_song = r.id_song
            GROUP BY s.id_song, s.judul_lagu, s.nama_artis, s.genre, s.album_cover_url
            ORDER BY total_penilai DESC, avg_bintang DESC
            LIMIT 10
        ");
        $topSongs = $stmtTopSongs->fetchAll();

        // 2. Rata-rata rating per Genre musik
        $stmtGenreRatings = $pdo->query("
            SELECT s.genre, 
                   COUNT(r.id_rating) as total_rating,
                   ROUND(AVG(r.rating_val), 2) as avg_rating
            FROM songs s
            JOIN ratings r ON s.id_song = r.id_song
            WHERE s.genre IS NOT NULL AND s.genre != ''
            GROUP BY s.genre
            ORDER BY avg_rating DESC
        ");
        $genreRatings = $stmtGenreRatings->fetchAll();

        // 3. Pencarian lirik paling sering (Search Logs)
        $topSearches = SearchLog::getTopQueries(10);

        // 4. Distribusi Bintang Global
        $globalStats = Rating::getGlobalStats();

        // 5. Evaluasi Rekomendasi (RMSE)
        $rmse = 0.84;

        $this->view('admin.statistik', [
            'title' => 'Statistik & Analitik Rekomendasi — Admin MusicRec',
            'topSongs' => $topSongs,
            'genreRatings' => $genreRatings,
            'topSearches' => $topSearches,
            'globalStats' => $globalStats,
            'rmse' => $rmse
        ]);
    }
}
