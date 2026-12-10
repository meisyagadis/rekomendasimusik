<?php
// app/Services/SpotifyService.php

namespace App\Services;

class SpotifyService
{
    private string $clientId;
    private string $clientSecret;
    private ?string $accessToken = null;

    public function __construct()
    {
        $config = require __DIR__ . '/../../config/spotify.php';
        $this->clientId = $config['client_id'] ?? '';
        $this->clientSecret = $config['client_secret'] ?? '';
    }

    /**
     * Memeriksa apakah kredensial Spotify API telah dikonfigurasi
     */
    public function isConfigured(): bool
    {
        return !empty($this->clientId) && !empty($this->clientSecret);
    }

    /**
     * Mendapatkan Bearer Access Token dari Spotify Accounts Service
     */
    public function getAccessToken(): ?string
    {
        if ($this->accessToken) {
            return $this->accessToken;
        }

        if (!$this->isConfigured()) {
            return null;
        }

        $url = 'https://accounts.spotify.com/api/token';
        $auth = base64_encode($this->clientId . ':' . $this->clientSecret);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Basic ' . $auth,
            'Content-Type: application/x-www-form-urlencoded'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            $this->accessToken = $data['access_token'] ?? null;
            return $this->accessToken;
        }

        return null;
    }

    /**
     * Mengambil metadata detail track lagu (album cover art, audio preview) dari Spotify
     */
    public function getTrackMetadata(string $spotifyTrackId): ?array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            return null;
        }

        $url = 'https://api.spotify.com/v1/tracks/' . urlencode($spotifyTrackId);

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && $response) {
            $track = json_decode($response, true);
            
            // Ambil cover album resolusi terbaik
            $images = $track['album']['images'] ?? [];
            $albumCoverUrl = !empty($images) ? $images[0]['url'] : null;
            $previewUrl = $track['preview_url'] ?? null;

            return [
                'spotify_track_id' => $track['id'],
                'judul_lagu' => $track['name'],
                'nama_artis' => $track['artists'][0]['name'] ?? 'Unknown Artist',
                'album_cover_url' => $albumCoverUrl,
                'preview_url' => $previewUrl
            ];
        }

        return null;
    }

    /**
     * Mencari track di Spotify berdasarkan Judul dan Artis untuk mengambil album cover resmi
     */
    public function searchTrackByTitleArtist(string $title, string $artist = ''): ?array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            return null;
        }

        // Bersihkan nama artis agar pencarian Spotify lebih akurat
        $cleanArtist = preg_replace('/\s*(ft\.|feat\.|,|x|\/|and|\&).*/i', '', $artist);
        $cleanArtist = trim($cleanArtist);

        $queries = [];
        if (!empty($cleanArtist)) {
            $queries[] = "track:\"{$title}\" artist:\"{$cleanArtist}\"";
            $queries[] = "{$title} {$cleanArtist}";
            $queries[] = $title;
        } else {
            $queries[] = "track:\"{$title}\"";
            $queries[] = $title;
        }

        foreach ($queries as $query) {
            $url = 'https://api.spotify.com/v1/search?q=' . urlencode($query) . '&type=track&limit=1';

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $token,
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode === 200 && $response) {
                $data = json_decode($response, true);
                $items = $data['tracks']['items'] ?? [];
                if (!empty($items)) {
                    $track = $items[0];
                    $images = $track['album']['images'] ?? [];
                    $albumCoverUrl = !empty($images) ? $images[0]['url'] : null;
                    $previewUrl = $track['preview_url'] ?? null;

                    return [
                        'spotify_track_id' => $track['id'],
                        'judul_lagu' => $track['name'],
                        'nama_artis' => $track['artists'][0]['name'] ?? $artist,
                        'album_cover_url' => $albumCoverUrl,
                        'preview_url' => $previewUrl
                    ];
                }
            }
        }

        // Jika Spotify limit atau tidak ditemukan, fallback ke katalog musik resmi (Apple Music/Deezer)
        return $this->searchOfficialMusicArtwork($title, $cleanArtist);
    }

    /**
     * Fallback pencarian album cover resmi kualitas tinggi (HD 600x600)
     */
    public function searchOfficialMusicArtwork(string $title, string $artist = ''): ?array
    {
        $queries = array_unique(array_filter([
            trim($title . ' ' . $artist),
            $title
        ]));

        // 1. Katalog Resmi iTunes / Apple Music (Regional Indonesia)
        foreach ($queries as $q) {
            $url = 'https://itunes.apple.com/search?term=' . urlencode($q) . '&country=ID&entity=song&limit=1';
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 6);
            $resp = curl_exec($ch);
            curl_close($ch);

            if ($resp) {
                $json = json_decode($resp, true);
                if (!empty($json['results'][0]['artworkUrl100'])) {
                    $item = $json['results'][0];
                    $cover = str_replace('100x100bb.jpg', '600x600bb.jpg', $item['artworkUrl100']);
                    return [
                        'spotify_track_id' => 'sp_' . substr(md5($title . $artist), 0, 16),
                        'judul_lagu' => $item['trackName'] ?? $title,
                        'nama_artis' => $item['artistName'] ?? $artist,
                        'album_cover_url' => $cover,
                        'preview_url' => $item['previewUrl'] ?? null
                    ];
                }
            }
        }

        // 2. Katalog Resmi Deezer
        foreach ($queries as $q) {
            $url = 'https://api.deezer.com/search?q=' . urlencode($q) . '&limit=1';
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 6);
            $resp = curl_exec($ch);
            curl_close($ch);

            if ($resp) {
                $json = json_decode($resp, true);
                if (!empty($json['data'][0]['album']['cover_big'])) {
                    $item = $json['data'][0];
                    return [
                        'spotify_track_id' => 'sp_' . substr(md5($title . $artist), 0, 16),
                        'judul_lagu' => $item['title'] ?? $title,
                        'nama_artis' => $item['artist']['name'] ?? $artist,
                        'album_cover_url' => $item['album']['cover_big'],
                        'preview_url' => $item['preview'] ?? null
                    ];
                }
            }
        }

        return null;
    }

    /**
     * Memetakan artis atau judul ke salah satu dari 10 genre standar:
     * Pop, Rock, Dangdut, Punk, Emo, Pop Punk, R&B, Jazz, Shoegaze, Metal
     */
    public function detectGenre(string $artist, string $title = ''): string
    {
        $text = mb_strtolower($artist . ' ' . $title);

        $genrePatterns = [
            'Folk/Indie' => ['folk', 'indie', 'fourtwnty', '420', 'fiersa besari', 'nadin amizah', 'hindia', 'pamungkas', 'barasuara', 'soegi bornean', 'amigdala', 'feby putri', 'idgitaf', 'dere', 'danar', 'raissa anggiani', 'misellia', 'budi doremi', 'payung teduh', 'banda neira', 'danilla'],
            'Dangdut' => ['dangdut', 'koplo', 'rhoma irama', 'via vallen', 'ayu ting ting', 'nella kharisma', 'happy asmara', 'denny caknan', 'ndarboy', 'didi kempot', 'mansyur s', 'meggy z', 'elvy sukaesih', 'king nassar', 'royal music', 'kangen band', 'st12', 'wali', 'd\'bagindas'],
            'Metal' => ['metal', 'burgerkill', 'deadsquad', 'seringai', 'siksakubur', 'jasad', 'metallica', 'slipknot', 'iron maiden', 'avenged sevenfold', 'slayer', 'megadeth', 'judas priest', 'lamb of god', 'trivium'],
            'Punk' => ['punk', 'superman is dead', 'marjinal', 'green day', 'nofx', 'ramones', 'sex pistols', 'bad religion', 'anti-flag'],
            'Pop Punk' => ['pop punk', 'poppunk', 'tipe-x', 'tipe x', 'the changcuters', 'pee wee gaskins', 'rocket rockers', 'closehead', 'stand here alone', 'blink-182', 'sum 41', 'neck deep', 'all time low', 'fall out boy', 'endank soekamti'],
            'Shoegaze' => ['shoegaze', 'slowdive', 'my bloody valentine', 'alvvays', 'luster', 'heals', 'eastcape', 'colorcode', 'whirr', 'nothing'],
            'Emo' => ['emo', 'last child', 'for revenge', 'killing me inside', 'alone at last', 'beeswax', 'my chemical romance', 'the used', 'saosin', 'paramore', 'pierce the veil', 'sleeping with sirens'],
            'Jazz' => ['jazz', 'maliq', 'ardhito', 'tompi', 'monita tahalea', 'ify alyssa', 'reza artamevia', 'utha likumahuwa', 'billie holiday', 'miles davis', 'chet baker', 'norah jones'],
            'R&B' => ['r&b', 'rnb', 'glenn fredly', 'teza sumendra', 'kunto aji', 'marion jola', 'bruno mars', 'the weeknd', 'daniel caesar', 'sza', 'giveon'],
            'Rock' => ['rock', 'dewa 19', 'dewa19', 'slank', 'kotak', 'cokelat', 'padi', 'andra and the backbone', 'barasuara', 'nidji', 'samsons', 'peterpan', 'noah', 'sheila on 7', 'so7', 'ari lasso', 'once mekel', 'iwan fals', 'koes plus', 'drive', 'utopia', 'virzha', 'nike ardilla', 'firman siagian', 'queen', 'oasis', 'arctic monkeys', 'radiohead', 'muse', 'foo fighters', 'nirvana', 'linkin park', 'coldplay']
        ];

        foreach ($genrePatterns as $genreName => $keywords) {
            foreach ($keywords as $kw) {
                if (strpos($text, $kw) !== false) {
                    return $genreName;
                }
            }
        }

        return 'Pop';
    }

    /**
     * Mencari daftar lagu langsung ke Spotify Web API (Global Spotify Catalog)
     */
    public function searchTracks(string $query, int $limit = 10): array
    {
        $token = $this->getAccessToken();
        if (!$token) {
            return [];
        }

        $url = 'https://api.spotify.com/v1/search?q=' . urlencode($query) . '&type=track&limit=' . $limit;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $results = [];
        if ($httpCode === 200 && $response) {
            $data = json_decode($response, true);
            $items = $data['tracks']['items'] ?? [];

            foreach ($items as $t) {
                $images = $t['album']['images'] ?? [];
                $cover = !empty($images) ? $images[0]['url'] : null;
                $artistName = $t['artists'][0]['name'] ?? 'Unknown Artist';
                $trackTitle = $t['name'] ?? '';

                $detectedGenre = $this->detectGenre($artistName, $trackTitle);

                $results[] = [
                    'spotify_track_id' => $t['id'],
                    'judul_lagu' => $trackTitle,
                    'nama_artis' => $artistName,
                    'album_cover_url' => $cover,
                    'preview_url' => $t['preview_url'] ?? null,
                    'genre' => $detectedGenre
                ];
            }
        }

        // Fallback jika Spotify API limit / quota exceeded agar katalog lagu tetap selalu muncul
        if (empty($results)) {
            $results = $this->fallbackSearchTracks($query, $limit);
        }

        return $results;
    }

    /**
     * Fallback pencarian katalog musik streaming jika kuota Spotify habis
     */
    private function fallbackSearchTracks(string $query, int $limit = 10): array
    {
        $url = 'https://api.deezer.com/search?q=' . urlencode($query) . '&limit=' . $limit;
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 6);
        $resp = curl_exec($ch);
        curl_close($ch);

        $results = [];
        if ($resp) {
            $data = json_decode($resp, true);
            $items = $data['data'] ?? [];
            foreach ($items as $t) {
                $artistName = $t['artist']['name'] ?? 'Unknown Artist';
                $trackTitle = $t['title'] ?? '';
                $cover = $t['album']['cover_big'] ?? $t['album']['cover_medium'] ?? null;
                $preview = $t['preview'] ?? null;
                $detectedGenre = $this->detectGenre($artistName, $trackTitle);

                $results[] = [
                    'spotify_track_id' => 'sp_' . substr(md5($trackTitle . $artistName), 0, 16),
                    'judul_lagu' => $trackTitle,
                    'nama_artis' => $artistName,
                    'album_cover_url' => $cover,
                    'preview_url' => $preview,
                    'genre' => $detectedGenre
                ];
            }
        }

        return $results;
    }
}
