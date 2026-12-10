<?php
// app/Controllers/ApiController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Song;
use App\Models\User;
use App\Services\RecommendationService;
use App\Services\SemanticLyricSearchService;

class ApiController extends Controller
{
    private function getJsonInput(): array
    {
        $raw = file_get_contents('php://input');
        return json_decode($raw, true) ?? $_POST;
    }

    /**
     * POST /api/search/lyric
     * Sesuai kontrak: { "query": "potongan lirik...", "top_k": 10 }
     */
    public function searchLyric()
    {
        $start = microtime(true);
        $input = $this->getJsonInput();
        $query = trim($input['query'] ?? '');
        $topK = (int)($input['top_k'] ?? 10);

        if (empty($query)) {
            $this->json([
                'error' => [
                    'code' => 'VALIDATION_ERROR',
                    'message' => 'query tidak boleh kosong'
                ]
            ], 422);
            return;
        }

        if (mb_strlen($query) > 500) {
            $this->json([
                'error' => [
                    'code' => 'VALIDATION_ERROR',
                    'message' => 'query maksimal 500 karakter'
                ]
            ], 422);
            return;
        }

        $service = new SemanticLyricSearchService();
        $results = $service->search($query, max(1, min(50, $topK)));

        $formatted = [];
        foreach ($results as $r) {
            $formatted[] = [
                'id_song' => (int)$r['id_song'],
                'judul_lagu' => $r['judul_lagu'],
                'nama_artis' => $r['nama_artis'],
                'genre' => $r['genre'],
                'score' => round(($r['score_raw'] ?? ($r['skor'] / 100)), 4),
                'label' => $r['label'],
                'album_cover_url' => $r['album_cover_url'],
                'preview_url' => $r['preview_url']
            ];
        }

        $tookMs = round((microtime(true) - $start) * 1000);

        $this->json([
            'results' => $formatted,
            'took_ms' => $tookMs
        ], 200);
    }

    /**
     * POST /api/recommend
     * Sesuai kontrak:
     * {
     *   "id_user": 5,
     *   "genre_favorit": ["Pop", "Rock"],
     *   "jumlah_rating": 2,
     *   "exclude_song_ids": [3, 9],
     *   "last_query": "optional",
     *   "top_n": 12
     * }
     */
    public function recommend()
    {
        $input = $this->getJsonInput();
        $userId = (int)($input['id_user'] ?? (auth_user()['id_user'] ?? 1));
        $topN = (int)($input['top_n'] ?? 10);
        $lastQuery = $input['last_query'] ?? null;

        $service = new RecommendationService();
        $rec = $service->getRecommendations($userId, $topN, $lastQuery);

        $items = [];
        foreach ($rec['items'] as $item) {
            $items[] = [
                'id_song' => (int)$item['id_song'],
                'judul_lagu' => $item['judul_lagu'],
                'nama_artis' => $item['nama_artis'],
                'genre' => $item['genre'],
                'album_cover_url' => $item['album_cover_url'],
                'preview_url' => $item['preview_url'],
                's_final' => (int)$item['s_final'],
                'label' => $item['label'],
                'komponen' => $item['komponen'] ?? [
                    'genre' => null,
                    'lirik' => null,
                    'svd' => null
                ]
            ];
        }

        $this->json([
            'mode' => $rec['mode'],
            'items' => $items
        ], 200);
    }

    /**
     * POST /api/recommend/retrain
     * Retrain SVD model simulation
     */
    public function retrain()
    {
        $this->json([
            'status' => 'ok',
            'jumlah_rating' => (int)Song::countAll(),
            'rmse' => 0.85,
            'trained_at' => date('Y-m-d\TH:i:s\Z')
        ], 200);
    }

    /**
     * GET /api/songs
     * Ambil katalog lagu format JSON
     */
    public function songs()
    {
        $all = Song::getAllWithRatingByUser(auth_user()['id_user'] ?? 0);
        $this->json([
            'status' => 'success',
            'total' => count($all),
            'data' => $all
        ]);
    }
}
