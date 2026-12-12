<?php
// app/Controllers/User/LyricSearchController.php

namespace App\Controllers\User;

use App\Core\Controller;
use App\Models\Rating;
use App\Models\SearchLog;
use App\Models\Song;
use App\Services\SemanticLyricSearchService;

class LyricSearchController extends Controller
{
    public function show()
    {
        $this->view('user.search', [
            'title' => 'Pencarian Lirik Semantik — MusicRec',
            'query' => '',
            'results' => []
        ]);
    }

    public function search()
    {
        require_csrf(false, '/search/lyric');
        $user = auth_user();
        $query = trim($_POST['query'] ?? $_GET['q'] ?? '');

        if (empty($query)) {
            set_flash('error', 'Masukkan potongan lirik lagu yang ingin kamu cari.');
            redirect('/search/lyric');
            return;
        }

        if (mb_strlen($query) > 500) {
            set_flash('error', 'Query lirik terlalu panjang (maksimal 500 karakter).');
            redirect('/search/lyric');
            return;
        }

        // 1. Pencarian utama di Dataset Lokal (361 lagu) via TF-IDF & Bi-gram kemiripan lirik/judul/artis
        $service = new SemanticLyricSearchService();
        $datasetResults = $service->search($query, 10);

        // 2. Pencarian terhubung ke Spotify Web API (Katalog Global)
        $spotify = new \App\Services\SpotifyService();
        $spotifyResults = [];
        if ($spotify->isConfigured()) {
            $tracks = $spotify->searchTracks($query, 8);
            
            // Kumpulkan ID dan judul yang sudah ada di hasil dataset untuk deduplikasi
            $existingTrackIds = array_filter(array_column($datasetResults, 'spotify_track_id'));
            $existingKeys = [];
            foreach ($datasetResults as $dr) {
                $existingKeys[] = mb_strtolower(trim($dr['judul_lagu'])) . '|' . mb_strtolower(trim($dr['nama_artis']));
            }

            foreach ($tracks as $t) {
                $trackKey = mb_strtolower(trim($t['judul_lagu'])) . '|' . mb_strtolower(trim($t['nama_artis']));
                if (in_array($t['spotify_track_id'], $existingTrackIds) || in_array($trackKey, $existingKeys)) {
                    continue;
                }

                // Lagu langsung diambil murni dari respon Spotify Web API (tidak disimpan ke dataset lokal)
                $spotifyResults[] = [
                    'id_song' => null,
                    'spotify_track_id' => $t['spotify_track_id'],
                    'judul_lagu' => $t['judul_lagu'],
                    'nama_artis' => $t['nama_artis'],
                    'genre' => $t['genre'] ?? 'Pop',
                    'album_cover_url' => $t['album_cover_url'],
                    'preview_url' => $t['preview_url'],
                    'skor' => null,
                    'label' => null,
                    'is_spotify' => true
                ];
            }
        }

        // Gabungkan: Hasil dataset lokal diutamakan di depan, diikuti hasil pencarian Spotify API
        $results = array_merge($datasetResults, $spotifyResults);

        // Pasangkan status rating pengguna pada lagu hasil pencarian (khusus lagu dari dataset)
        if (!empty($results) && $user) {
            $songIds = array_filter(array_column($results, 'id_song'));
            $ratingMap = [];
            if (!empty($songIds)) {
                $ratedSongs = Song::getByIdsWithUserRating($songIds, $user['id_user']);
                foreach ($ratedSongs as $rs) {
                    $ratingMap[$rs['id_song']] = $rs['rating_saya'];
                }
            }
            foreach ($results as &$r) {
                $r['rating_saya'] = !empty($r['id_song']) ? ($ratingMap[$r['id_song']] ?? null) : null;
            }
            unset($r);
        }

        // Catat ke search_logs (hanya gunakan id_song valid jika berasal dari dataset lokal)
        $topSongId = (!empty($results[0]['id_song']) && (int)$results[0]['id_song'] > 0) ? (int)$results[0]['id_song'] : null;
        $topScore = !empty($results[0]['score_raw']) ? (float)$results[0]['score_raw'] : null;
        if ($user) {
            SearchLog::log($user['id_user'], $query, count($results), $topSongId, $topScore);
        }

        // Jika request via AJAX / Fetch
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
            $this->json([
                'success' => true,
                'query' => $query,
                'count' => count($results),
                'results' => $results
            ]);
            return;
        }

        $this->view('user.search', [
            'title' => 'Hasil Pencarian: "' . htmlspecialchars($query) . '" — MusicRec',
            'query' => $query,
            'results' => $results
        ]);
    }
}
