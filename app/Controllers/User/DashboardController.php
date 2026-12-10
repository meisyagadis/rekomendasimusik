<?php
// app/Controllers/User/DashboardController.php

namespace App\Controllers\User;

use App\Core\Controller;
use App\Models\Rating;
use App\Models\Song;
use App\Models\User;
use App\Services\RecommendationService;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth_user();
        $userId = $user['id_user'];

        // Ambil data user terkini
        $freshUser = User::findById($userId);
        $stats = Rating::getStatsByUser($userId);
        $recentRatings = array_slice(Rating::getHistoryByUser($userId), 0, 5);

        // Ambil parameter mood (jika user memilih mood tertentu)
        $moodParam = trim($_GET['mood'] ?? '');
        $allowedMoods = ['bahagia', 'sedih', 'marah', 'takut'];
        $activeMood = in_array(mb_strtolower($moodParam), $allowedMoods) ? mb_strtolower($moodParam) : null;

        // Ambil rekomendasi (sesuai artis rating terbaik, genre, dan filter mood jika aktif)
        $recService = new RecommendationService();
        $recommendationData = $recService->getRecommendations($userId, 8, $activeMood);

        // Ambil daftar lagu katalog umum untuk eksplorasi (dibatasi 24 lagu teratas untuk performa instan)
        $catalogSongs = Song::getRecentCatalogWithRatingByUser($userId, 24);

        $this->view('user.dashboard', [
            'title' => 'Beranda — HOREGSSS',
            'user' => $freshUser,
            'stats' => $stats,
            'recentRatings' => $recentRatings,
            'recommendations' => $recommendationData['items'],
            'recMode' => $recommendationData['mode'],
            'activeMood' => $activeMood,
            'catalogSongs' => array_slice($catalogSongs, 0, 12)
        ]);
    }
}
