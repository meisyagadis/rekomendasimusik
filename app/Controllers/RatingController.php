<?php
// app/Controllers/RatingController.php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Rating;
use App\Models\Song;

class RatingController extends Controller
{
    /**
     * Halaman Riwayat Rating Pengguna
     */
    public function index()
    {
        $user = auth_user();
        $ratings = Rating::getHistoryByUser($user['id_user']);
        $stats = Rating::getStatsByUser($user['id_user']);

        $this->view('user.ratings_history', [
            'title' => 'Riwayat Rating Saya — MusicRec',
            'ratings' => $ratings,
            'stats' => $stats
        ]);
    }

    /**
     * Simpan / Perbarui Rating (Upsert)
     */
    public function store()
    {
        require_csrf(true);
        $user = auth_user();
        $songId = (int)($_POST['id_song'] ?? 0);
        $val = (int)($_POST['rating_val'] ?? 0);

        // Jika id_song belum ada tetapi lagu berasal dari Spotify API
        if (!$songId && !empty($_POST['spotify_track_id'])) {
            $spotifyTrackId = trim($_POST['spotify_track_id']);
            $judulLagu = trim($_POST['judul_lagu'] ?? '');
            $namaArtis = trim($_POST['nama_artis'] ?? '');
            $genre = trim($_POST['genre'] ?? 'Pop');
            $albumCoverUrl = trim($_POST['album_cover_url'] ?? '');
            $previewUrl = trim($_POST['preview_url'] ?? '');

            // Simpan / dapatkan lagu di database lokal
            $songId = Song::upsert([
                'spotify_track_id' => $spotifyTrackId,
                'judul_lagu' => !empty($judulLagu) ? $judulLagu : 'Spotify Track',
                'nama_artis' => !empty($namaArtis) ? $namaArtis : 'Unknown Artist',
                'genre' => $genre,
                'album_cover_url' => $albumCoverUrl,
                'preview_url' => $previewUrl,
                'lirik' => null,
                'reff' => null
            ]);
        }

        if (!$songId || !Song::findById($songId)) {
            $this->json(['success' => false, 'message' => 'Lagu tidak ditemukan.'], 404);
            return;
        }

        if ($val < 1 || $val > 5) {
            $this->json(['success' => false, 'message' => 'Nilai rating harus berada di antara 1 dan 5.'], 422);
            return;
        }

        $saved = Rating::upsert($user['id_user'], $songId, $val);

        if ($saved) {
            $stats = Rating::getStatsByUser($user['id_user']);
            $this->json([
                'success' => true,
                'message' => 'Rating berhasil disimpan!',
                'id_song' => $songId,
                'rating_val' => $val,
                'stats' => $stats
            ]);
        } else {
            $this->json(['success' => false, 'message' => 'Gagal menyimpan rating.'], 500);
        }
    }

    /**
     * Hapus rating pengguna
     */
    public function destroy(array $params)
    {
        require_csrf(false, '/ratings/riwayat');
        $user = auth_user();
        $idRating = (int)($params['id_rating'] ?? 0);

        if ($idRating <= 0) {
            set_flash('error', 'ID Rating tidak valid.');
            redirect('/ratings/riwayat');
            return;
        }

        $deleted = Rating::delete($idRating, $user['id_user']);
        if ($deleted) {
            set_flash('success', 'Rating berhasil dihapus.');
        } else {
            set_flash('error', 'Gagal menghapus rating atau rating bukan milik Anda.');
        }

        redirect('/ratings/riwayat');
    }
}
