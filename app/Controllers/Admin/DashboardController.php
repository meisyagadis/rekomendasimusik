<?php
// app/Controllers/Admin/DashboardController.php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Rating;
use App\Models\Song;
use App\Models\SyncLog;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $pdo = Database::getConnection();

        $totalUsers = (int)$pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        $totalSongs = Song::countAll();
        $ratingStats = Rating::getGlobalStats();
        $recentSyncs = SyncLog::getRecent(5);

        $this->view('admin.dashboard', [
            'title' => 'Admin Dashboard — MusicRec',
            'totalUsers' => $totalUsers,
            'totalSongs' => $totalSongs,
            'ratingStats' => $ratingStats,
            'recentSyncs' => $recentSyncs
        ]);
    }
}
