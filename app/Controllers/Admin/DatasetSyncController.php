<?php
// app/Controllers/Admin/DatasetSyncController.php

namespace App\Controllers\Admin;

use App\Core\Controller;
use App\Models\Song;
use App\Models\SyncLog;
use App\Services\SpotifyService;

class DatasetSyncController extends Controller
{
    public function index()
    {
        $logs = SyncLog::getRecent(20);
        $totalSongs = Song::countAll();
        $spotifyService = new SpotifyService();

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $search = trim($_GET['search'] ?? '');
        $songsPaginated = Song::paginate($page, 10, $search);

        $this->view('admin.dataset', [
            'title' => 'Sinkronisasi Dataset & Kelola Lagu — Admin MusicRec',
            'logs' => $logs,
            'totalSongs' => $totalSongs,
            'isSpotifyConfigured' => $spotifyService->isConfigured(),
            'songs' => $songsPaginated['data'],
            'songsTotal' => $songsPaginated['total'],
            'page' => $songsPaginated['page'],
            'totalPages' => $songsPaginated['total_pages'],
            'search' => $search
        ]);
    }

    /**
     * Tambah Lagu Secara Manual lewat Form Modal
     */
    public function createSong()
    {
        require_csrf(false, '/admin/dataset');
        $judulLagu = trim($_POST['judul_lagu'] ?? '');
        $namaArtis = trim($_POST['nama_artis'] ?? '');
        $genre = trim($_POST['genre'] ?? 'Pop');
        $lirik = trim($_POST['lirik'] ?? '');
        $cover = trim($_POST['album_cover_url'] ?? '');
        $spotifyId = trim($_POST['spotify_track_id'] ?? '');

        if (empty($judulLagu) || empty($namaArtis) || empty($lirik)) {
            set_flash('error', 'Judul lagu, nama artis, dan lirik wajib diisi.');
            redirect('/admin/dataset');
            return;
        }

        // Jika spotify_track_id kosong, generate hash unik
        if (empty($spotifyId)) {
            $spotifyId = 'local_' . substr(md5($judulLagu . $namaArtis . time()), 0, 16);
        }

        try {
            Song::upsert([
                'spotify_track_id' => $spotifyId,
                'judul_lagu' => $judulLagu,
                'nama_artis' => $namaArtis,
                'genre' => $genre,
                'lirik' => $lirik,
                'album_cover_url' => !empty($cover) ? $cover : 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=300&h=300&fit=crop',
                'preview_url' => null,
                'embedded_at' => date('Y-m-d H:i:s')
            ]);

            set_flash('success', "Lagu '{$judulLagu}' oleh {$namaArtis} berhasil ditambahkan ke katalog!");
        } catch (\Exception $e) {
            error_log('createSong error: ' . $e->getMessage());
            set_flash('error', 'Gagal menambahkan lagu ke katalog.');
        }

        redirect('/admin/dataset');
    }

    /**
     * Memetakan dan memvalidasi header kolom CSV terhadap template yang didukung
     */
    private function resolveCsvColumns(array $header): array
    {
        if (empty($header)) {
            return ['error' => 'Header CSV kosong atau tidak terbaca.'];
        }

        // Bersihkan UTF-8 BOM pada kolom pertama jika ada
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header[0]);

        $allowedCleanCols = [
            'trackname',
            'judullagu',
            'title',
            'track',
            'artistname',
            'artistsname',
            'namaartis',
            'artist',
            'artists',
            'trackid',
            'spotifytrackid',
            'id',
            'idsong',
            'artistgenres',
            'genre',
            'genres',
            'genrestatus',
            'full',
            'lirik',
            'lyrics',
            'lyric',
            'reff',
            'emotion',
            'albumcoverurl',
            'coverurl',
            'image',
            'previewurl',
            'audiourl',
        ];

        $colMap = [];
        $unknownCols = [];
        foreach ($header as $idx => $colName) {
            $rawName = trim((string) $colName);
            $cleanCol = strtolower(str_replace([' ', '_', '-', '(', ')', '%'], '', $rawName));
            if ($cleanCol === '' || !in_array($cleanCol, $allowedCleanCols, true)) {
                $unknownCols[] = $rawName !== '' ? $rawName : '(kolom kosong #' . ($idx + 1) . ')';
                continue;
            }
            $colMap[$cleanCol] = $idx;
        }

        if (!empty($unknownCols)) {
            return [
                'error' => 'Kolom CSV tidak sesuai template (' . implode(', ', $unknownCols) . '). Kolom yang didukung: title/judul_lagu, artist/nama_artis, full/lirik, reff, emotion, genre, genre_status, track_id, album_cover_url, preview_url.'
            ];
        }

        $idxTitle = $colMap['trackname'] ?? $colMap['judullagu'] ?? $colMap['title'] ?? $colMap['track'] ?? null;
        $idxArtist = $colMap['artistname'] ?? $colMap['artistsname'] ?? $colMap['namaartis'] ?? $colMap['artist'] ?? $colMap['artists'] ?? null;

        if ($idxTitle === null || $idxArtist === null) {
            return [
                'error' => 'Kolom wajib tidak ditemukan! CSV harus memiliki kolom judul (title / judul_lagu / track_name) dan artis (artist / nama_artis / artist_name).'
            ];
        }

        return [
            'error' => null,
            'idxTitle' => $idxTitle,
            'idxArtist' => $idxArtist,
            'idxTrackId' => $colMap['trackid'] ?? $colMap['spotifytrackid'] ?? $colMap['id'] ?? $colMap['idsong'] ?? null,
            'idxGenre' => $colMap['artistgenres'] ?? $colMap['genre'] ?? $colMap['genres'] ?? null,
            'idxLyric' => $colMap['full'] ?? $colMap['lirik'] ?? $colMap['lyrics'] ?? $colMap['lyric'] ?? null,
            'idxReff' => $colMap['reff'] ?? null,
            'idxEmotion' => $colMap['emotion'] ?? null,
            'idxCover' => $colMap['albumcoverurl'] ?? $colMap['coverurl'] ?? $colMap['image'] ?? null,
            'idxPreview' => $colMap['previewurl'] ?? $colMap['audiourl'] ?? null,
        ];
    }

    /**
     * Upload File CSV Baru dari Komputer
     */
    public function uploadCSV()
    {
        require_csrf(false, '/admin/dataset');
        if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] === UPLOAD_ERR_NO_FILE) {
            set_flash('error', 'Silakan pilih file CSV terlebih dahulu sebelum mengunggah.');
            redirect('/admin/dataset');
            return;
        }

        if ($_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
            set_flash('error', 'Terjadi kesalahan saat mengunggah file CSV.');
            redirect('/admin/dataset');
            return;
        }

        $fileTmp = $_FILES['csv_file']['tmp_name'];
        $fileName = $_FILES['csv_file']['name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($ext !== 'csv') {
            set_flash('error', 'Format file ditolak! File harus berformat .csv.');
            redirect('/admin/dataset');
            return;
        }

        $sample = file_get_contents($fileTmp, false, null, 0, 1024);
        if ($sample === false || trim($sample) === '' || strpos($sample, "\0") !== false) {
            set_flash('error', 'File CSV tidak valid atau kosong.');
            redirect('/admin/dataset');
            return;
        }

        $handle = fopen($fileTmp, 'r');
        $header = $handle ? fgetcsv($handle) : false;
        if ($handle) {
            fclose($handle);
        }

        if (!is_array($header)) {
            set_flash('error', 'Header CSV tidak dapat dibaca.');
            redirect('/admin/dataset');
            return;
        }

        $colCheck = $this->resolveCsvColumns($header);
        if (!empty($colCheck['error'])) {
            set_flash('error', $colCheck['error']);
            redirect('/admin/dataset');
            return;
        }

        $destination = __DIR__ . '/../../../database/dataset/kaggle_music_dataset.csv';
        if (!is_dir(dirname($destination))) {
            mkdir(dirname($destination), 0777, true);
        }

        if (move_uploaded_file($fileTmp, $destination)) {
            set_flash('success', 'File dataset CSV baru berhasil diunggah! Klik "Jalankan Sync File CSV" untuk memperbarui database.');
        } else {
            set_flash('error', 'Gagal memindahkan file yang diunggah.');
        }

        redirect('/admin/dataset');
    }

    /**
     * Mengunduh template CSV sesuai struktur kolom tabel songs di database
     */
    public function downloadTemplate()
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="template_dataset_songs.csv"');

        $out = fopen('php://output', 'w');
        fputcsv($out, [
            'spotify_track_id',
            'judul_lagu',
            'nama_artis',
            'genre',
            'emotion',
            'lirik',
            'reff',
            'album_cover_url',
            'preview_url'
        ]);
        fputcsv($out, [
            'sp_contoh_0001',
            'Judul Lagu Contoh',
            'Nama Artis Contoh',
            'Pop',
            'bahagia',
            'tulis lirik lengkap lagu di sini minimal lima belas karakter agar tersimpan dengan baik.',
            'tulis potongan reff lagu di sini',
            '',
            ''
        ]);
        fclose($out);
        exit;
    }

    /**
     * Menjalankan proses sync (Membaca file Kaggle CSV langsung + Spotify API)
     * Idempotent berdasarkan spotify_track_id
     */
    public function sync()
    {
        require_csrf(false, '/admin/dataset');
        $admin = auth_user();
        $sumber = $_POST['sumber'] ?? 'kaggle';
        if (!in_array($sumber, ['kaggle', 'spotify', 'embedding'])) {
            $sumber = 'kaggle';
        }

        // Catat di sync_logs: status berjalan
        $idSync = SyncLog::create($admin['id_user'], $sumber);

        $csvPath = __DIR__ . '/../../../database/dataset/kaggle_music_dataset.csv';
        if (!file_exists($csvPath)) {
            SyncLog::finish($idSync, 'gagal', 0, 0, 1, 'File CSV dataset tidak ditemukan di ' . $csvPath);
            set_flash('error', 'File dataset CSV tidak ditemukan.');
            redirect('/admin/dataset');
            return;
        }

        try {
            $spotifyService = new SpotifyService();
            $useSpotifyApi = $spotifyService->isConfigured();

            $handle = fopen($csvPath, 'r');
            $header = $handle ? fgetcsv($handle) : false; // Baca baris header

            if (!is_array($header)) {
                if ($handle)
                    fclose($handle);
                throw new \Exception('Header file CSV tidak terbaca atau file kosong.');
            }

            $cols = $this->resolveCsvColumns($header);
            if (!empty($cols['error'])) {
                fclose($handle);
                throw new \Exception($cols['error']);
            }

            $idxTitle = $cols['idxTitle'];
            $idxArtist = $cols['idxArtist'];
            $idxTrackId = $cols['idxTrackId'];
            $idxGenre = $cols['idxGenre'];
            $idxLyric = $cols['idxLyric'];
            $idxReff = $cols['idxReff'];
            $idxEmotion = $cols['idxEmotion'];
            $idxCover = $cols['idxCover'];
            $idxPreview = $cols['idxPreview'];

            $total = 0;
            $berhasil = 0;
            $gagal = 0;

            while (($row = fgetcsv($handle)) !== false) {
                if (empty($row) || !isset($row[$idxTitle]))
                    continue;

                $judulLagu = trim($row[$idxTitle] ?? '');
                $namaArtis = !empty($row[$idxArtist]) ? trim($row[$idxArtist]) : 'Various Artists';

                // Skip baris rusak / baris noise (misal judul sama persis dengan artis atau judul kosong)
                if (empty($judulLagu) || strlen($judulLagu) < 1 || strcasecmp($judulLagu, $namaArtis) === 0) {
                    $gagal++;
                    continue;
                }

                $total++;

                // Track ID
                $spotifyTrackId = ($idxTrackId !== null && !empty($row[$idxTrackId])) ? trim($row[$idxTrackId]) : null;
                if (empty($spotifyTrackId) || strlen($spotifyTrackId) < 10) {
                    $spotifyTrackId = 'sp_' . substr(md5($judulLagu . $namaArtis), 0, 18);
                }

                // Genre
                $genre = ($idxGenre !== null && !empty($row[$idxGenre])) ? trim($row[$idxGenre]) : 'Pop';

                // Lirik: Jika CSV tidak punya kolom lirik, buat lirik representatif berdasarkan judul & artis
                if ($idxLyric !== null && !empty($row[$idxLyric]) && mb_strlen($row[$idxLyric]) >= 15) {
                    $lirik = trim($row[$idxLyric]);
                } else {
                    $lirik = "Lagu {$judulLagu} dinyanyikan oleh {$namaArtis}. Nikmati alunan melodi dan irama musik pilihan terbaik ini.";
                }

                // Reff & Emotion
                $reff = ($idxReff !== null && !empty($row[$idxReff])) ? trim($row[$idxReff]) : null;
                $emotion = ($idxEmotion !== null && !empty($row[$idxEmotion])) ? trim($row[$idxEmotion]) : null;

                // Cover & Preview URL
                $albumCoverUrl = ($idxCover !== null && !empty($row[$idxCover])) ? trim($row[$idxCover]) : null;
                $previewUrl = ($idxPreview !== null && !empty($row[$idxPreview])) ? trim($row[$idxPreview]) : null;

                try {
                    Song::upsert([
                        'spotify_track_id' => $spotifyTrackId,
                        'judul_lagu' => $judulLagu,
                        'nama_artis' => $namaArtis,
                        'genre' => $genre,
                        'emotion' => $emotion,
                        'lirik' => $lirik,
                        'reff' => $reff,
                        'album_cover_url' => $albumCoverUrl,
                        'preview_url' => $previewUrl,
                        'embedded_at' => date('Y-m-d H:i:s')
                    ]);
                    $berhasil++;
                } catch (\Exception $e) {
                    $gagal++;
                }
            }
            fclose($handle);

            SyncLog::finish($idSync, 'sukses', $total, $berhasil, $gagal);
            set_flash('success', "Sinkronisasi dataset ({$sumber}) berhasil! {$berhasil} lagu diproses dari CSV.");

        } catch (\Exception $e) {
            SyncLog::finish($idSync, 'gagal', 0, 0, 1, $e->getMessage());
            set_flash('error', "Gagal melakukan sinkronisasi: " . $e->getMessage());
        }

        redirect('/admin/dataset');
    }

    /**
     * Menyimpan Client ID & Secret Spotify API ke config
     */
    public function saveSpotifyKey()
    {
        require_csrf(false, '/admin/dataset');
        $clientId = trim($_POST['client_id'] ?? '');
        $clientSecret = trim($_POST['client_secret'] ?? '');

        if (empty($clientId) || empty($clientSecret)) {
            set_flash('error', 'Client ID dan Client Secret wajib diisi.');
            redirect('/admin/dataset');
            return;
        }

        $exportId = var_export($clientId, true);
        $exportSecret = var_export($clientSecret, true);
        $configContent = "<?php\n// config/spotify.local.php\n\nreturn [\n    'client_id' => {$exportId},\n    'client_secret' => {$exportSecret},\n];\n";
        file_put_contents(__DIR__ . '/../../../config/spotify.local.php', $configContent);

        set_flash('success', 'Kredensial Spotify API berhasil disimpan dan diaktifkan!');
        redirect('/admin/dataset');
    }

    /**
     * Menghapus lagu dari katalog database (songs)
     */
    public function deleteSong(array $params)
    {
        if (!verify_csrf()) {
            set_flash('error', 'Token keamanan tidak valid. Silakan coba lagi.');
            redirect('/admin/dataset');
            return;
        }

        $idSong = (int) ($params['id_song'] ?? 0);
        $song = $idSong > 0 ? Song::findById($idSong) : null;

        if (!$song) {
            set_flash('error', 'Lagu tidak ditemukan.');
            redirect('/admin/dataset');
            return;
        }

        if (Song::delete($idSong)) {
            set_flash('success', "Lagu '{$song['judul_lagu']}' oleh {$song['nama_artis']} berhasil dihapus.");
        } else {
            set_flash('error', 'Gagal menghapus lagu.');
        }

        redirect('/admin/dataset');
    }

    /**
     * Menghapus log riwayat sinkronisasi (sync_logs)
     */
    public function deleteLog(array $params)
    {
        if (!verify_csrf()) {
            set_flash('error', 'Token keamanan tidak valid. Silakan coba lagi.');
            redirect('/admin/dataset');
            return;
        }

        $idSync = (int) ($params['id_sync'] ?? 0);
        if ($idSync > 0 && SyncLog::delete($idSync)) {
            set_flash('success', "Log sinkronisasi #{$idSync} berhasil dihapus.");
        } else {
            set_flash('error', 'Log sinkronisasi tidak ditemukan atau gagal dihapus.');
        }

        redirect('/admin/dataset');
    }
}
