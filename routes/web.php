<?php
// routes/web.php

use App\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Controllers\Admin\DatasetSyncController;
use App\Controllers\Admin\StatistikController;
use App\Controllers\Admin\UserController;
use App\Controllers\Auth\LoginController;
use App\Controllers\Auth\RegisterController;
use App\Controllers\LandingController;
use App\Controllers\OnboardingController;
use App\Controllers\RatingController;
use App\Controllers\RecommendationController;
use App\Controllers\User\DashboardController as UserDashboardController;
use App\Controllers\User\LyricSearchController;
use App\Core\Router;
use App\Middlewares\AuthMiddleware;
use App\Middlewares\EnsureOnboarded;
use App\Middlewares\EnsureRoleAdmin;
use App\Middlewares\EnsureRoleUser;
use App\Middlewares\GuestMiddleware;

$router = new Router();

// 1. Landing / Beranda Utama
$router->get('/', [LandingController::class, 'index']);
$router->get('/landing', [LandingController::class, 'show']);

// 2. Auth Routes (Guest)
$router->get('/login', [LoginController::class, 'show'], [GuestMiddleware::class]);
$router->post('/login', [LoginController::class, 'login'], [GuestMiddleware::class]);
$router->get('/register', [RegisterController::class, 'show'], [GuestMiddleware::class]);
$router->post('/register', [RegisterController::class, 'register'], [GuestMiddleware::class]);
$router->post('/logout', [LoginController::class, 'logout'], [AuthMiddleware::class]);

// 3. Onboarding Routes (Auth, Role: User)
$router->get('/onboarding/genre', [OnboardingController::class, 'show'], [AuthMiddleware::class, EnsureRoleUser::class]);
$router->post('/onboarding/genre', [OnboardingController::class, 'store'], [AuthMiddleware::class, EnsureRoleUser::class]);

// 4. User Core Routes (Auth, Role: User, Onboarded)
$router->get('/dashboard', [UserDashboardController::class, 'index'], [AuthMiddleware::class, EnsureRoleUser::class, EnsureOnboarded::class]);
$router->get('/search/lyric', [LyricSearchController::class, 'show'], [AuthMiddleware::class, EnsureRoleUser::class, EnsureOnboarded::class]);
$router->post('/search/lyric', [LyricSearchController::class, 'search'], [AuthMiddleware::class, EnsureRoleUser::class, EnsureOnboarded::class]);

$router->get('/ratings/riwayat', [RatingController::class, 'index'], [AuthMiddleware::class, EnsureRoleUser::class, EnsureOnboarded::class]);
$router->post('/ratings', [RatingController::class, 'store'], [AuthMiddleware::class, EnsureRoleUser::class, EnsureOnboarded::class]);
$router->delete('/ratings/{id_rating}', [RatingController::class, 'destroy'], [AuthMiddleware::class, EnsureRoleUser::class, EnsureOnboarded::class]);

$router->get('/recommendations', [RecommendationController::class, 'index'], [AuthMiddleware::class, EnsureRoleUser::class, EnsureOnboarded::class]);

// 5. Admin Routes (Auth, Role: Admin)
$router->get('/admin', [AdminDashboardController::class, 'index'], [AuthMiddleware::class, EnsureRoleAdmin::class]);

// Admin CRUD Users
$router->get('/admin/users', [UserController::class, 'index'], [AuthMiddleware::class, EnsureRoleAdmin::class]);
$router->get('/admin/users/create', [UserController::class, 'create'], [AuthMiddleware::class, EnsureRoleAdmin::class]);
$router->post('/admin/users', [UserController::class, 'store'], [AuthMiddleware::class, EnsureRoleAdmin::class]);
$router->get('/admin/users/{id_user}/edit', [UserController::class, 'edit'], [AuthMiddleware::class, EnsureRoleAdmin::class]);
$router->put('/admin/users/{id_user}', [UserController::class, 'update'], [AuthMiddleware::class, EnsureRoleAdmin::class]);
$router->delete('/admin/users/{id_user}', [UserController::class, 'destroy'], [AuthMiddleware::class, EnsureRoleAdmin::class]);

// Admin Dataset & Sync
$router->get('/admin/dataset', [DatasetSyncController::class, 'index'], [AuthMiddleware::class, EnsureRoleAdmin::class]);
$router->post('/admin/dataset/sync', [DatasetSyncController::class, 'sync'], [AuthMiddleware::class, EnsureRoleAdmin::class]);
$router->post('/admin/songs/create', [DatasetSyncController::class, 'createSong'], [AuthMiddleware::class, EnsureRoleAdmin::class]);
$router->delete('/admin/songs/{id_song}', [DatasetSyncController::class, 'deleteSong'], [AuthMiddleware::class, EnsureRoleAdmin::class]);
$router->delete('/admin/dataset/logs/{id_sync}', [DatasetSyncController::class, 'deleteLog'], [AuthMiddleware::class, EnsureRoleAdmin::class]);
$router->post('/admin/dataset/upload', [DatasetSyncController::class, 'uploadCSV'], [AuthMiddleware::class, EnsureRoleAdmin::class]);
$router->get('/admin/dataset/template', [DatasetSyncController::class, 'downloadTemplate'], [AuthMiddleware::class, EnsureRoleAdmin::class]);
$router->post('/admin/dataset/spotify-key', [DatasetSyncController::class, 'saveSpotifyKey'], [AuthMiddleware::class, EnsureRoleAdmin::class]);

// Admin Statistik & Analitik
$router->get('/admin/statistik', [StatistikController::class, 'index'], [AuthMiddleware::class, EnsureRoleAdmin::class]);

// 6. REST API Endpoints (Sesuai Kontrak Dokumen 04)
$router->post('/api/search/lyric', [\App\Controllers\ApiController::class, 'searchLyric']);
$router->post('/api/recommend', [\App\Controllers\ApiController::class, 'recommend']);
$router->post('/api/recommend/retrain', [\App\Controllers\ApiController::class, 'retrain']);
$router->get('/api/songs', [\App\Controllers\ApiController::class, 'songs']);

return $router;
