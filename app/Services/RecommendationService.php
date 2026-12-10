<?php
// app/Services/RecommendationService.php

namespace App\Services;

use App\Core\Database;
use App\Models\Rating;
use App\Models\Song;
use App\Models\User;
use PDO;

class RecommendationService
{
    private TfIdfService $tfidfService;

    public function __construct()
    {
        $this->tfidfService = new TfIdfService();
    }

    /**
     * Menghasilkan rekomendasi musik berbasis konten (Content-Based Filtering)
     * Menggunakan vektor TF-IDF lirik dan Cosine Similarity terhadap profil pengguna.
     * Sesuai dengan metode dan formula matematis di penelitian.
     */
    /**
     * Menghasilkan rekomendasi musik di halaman utama berdasarkan Rating, Artis & Genre, serta Mood/Emosi.
     * Jalur Cold-Start: Berdasarkan genre pilihan saat registrasi / onboarding & filter emosi.
     * Jalur User Aktif: Memprioritaskan lagu dari artis-artis ber-rating terbaik (5 & 4 bintang)
     * agar rekomendasi sangat relate, dipadukan dengan filter mood/emosi serta preferensi genre.
     */
    public function getRecommendations(int $userId, int $topN = 10, ?string $selectedEmotion = null, ?string $lastQuery = null): array
    {
        $user = User::findById($userId);
        if (!$user) {
            return ['mode' => 'fallback', 'items' => []];
        }

        $ratedSongIds = Rating::getRatedSongIds($userId);
        $totalRating = count($ratedSongIds);

        // Ambil genre favorit user dari onboarding
        $userGenres = [];
        if (!empty($user['genre_favorit'])) {
            $userGenres = array_map('trim', explode(',', $user['genre_favorit']));
        }

        $pdo = Database::getConnection();
        $stmtAll = $pdo->query("SELECT id_song, spotify_track_id, judul_lagu, nama_artis, genre, emotion, lirik, album_cover_url, preview_url FROM songs");
        $allSongs = $stmtAll->fetchAll(PDO::FETCH_ASSOC);

        $recommendations = [];
        $normEmotion = !empty($selectedEmotion) ? mb_strtolower(trim($selectedEmotion)) : null;

        if ($totalRating === 0) {
            // === JALUR COLD-START (Berdasarkan Genre Pilihan Awal & Mood) ===
            $mode = 'user_baru';

            foreach ($allSongs as $song) {
                $e = mb_strtolower(trim($song['emotion'] ?? ''));
                if ($normEmotion !== null && $e !== $normEmotion) {
                    continue; // Saring lagu sesuai emosi yang dipilih
                }

                $isMatchingGenre = !empty($song['genre']) && in_array($song['genre'], $userGenres);
                $skor = $isMatchingGenre ? 88 : 65;
                if ($normEmotion !== null && $isMatchingGenre) {
                    $skor = 92;
                }

                $song['skor'] = $skor;
                $song['s_final'] = $skor;
                $song['sim_raw'] = $skor / 100;
                $song['label'] = $this->getMatchLabel($skor);
                $song['is_top_artist'] = false;
                $song['mode'] = 'user_baru';
                $recommendations[] = $song;
            }

            usort($recommendations, function ($a, $b) {
                return $b['s_final'] <=> $a['s_final'];
            });

            return [
                'mode' => $mode,
                'items' => array_slice($recommendations, 0, $topN)
            ];
        } else {
            // === JALUR USER AKTIF (Berdasarkan Riwayat Rating, Artis & Genre, serta Mood) ===
            $mode = 'user_aktif';

            // Ambil seluruh riwayat rating user (diurutkan dari yang terbaru)
            $stmtRatings = $pdo->prepare("
                SELECT r.id_song, r.rating_val, r.updated_at, s.genre, s.nama_artis, s.judul_lagu 
                FROM ratings r 
                JOIN songs s ON r.id_song = s.id_song 
                WHERE r.id_user = ? 
                ORDER BY r.updated_at DESC, r.id_rating DESC
            ");
            $stmtRatings->execute([$userId]);
            $userRatings = $stmtRatings->fetchAll(PDO::FETCH_ASSOC);

            // 1. Analisis Riwayat Rating: Ekstraksi Afinitas Artis & Artis Ber-Rating Terbaik
            $artistMaxRating = [];
            $artistDisplayNames = [];
            $topRatedArtists = []; // Artis yang diberi rating 5 atau 4 (atau rating tertinggi user)
            $genreWeights = [];
            $highestRatingVal = 0;

            foreach ($userRatings as $idx => $ur) {
                $rVal = (float)$ur['rating_val'];
                if ($rVal > $highestRatingVal) {
                    $highestRatingVal = $rVal;
                }

                $a = mb_strtolower(trim($ur['nama_artis'] ?? ''));
                $g = trim($ur['genre'] ?? '');

                // Bobot recency: rating paling baru diberikan peluruhan waktu halus
                $recencyMult = ($idx === 0) ? 2.0 : (($idx < 3) ? 1.4 : 1.0);
                $weightedVal = $rVal * $recencyMult;

                if ($a !== '') {
                    $artistDisplayNames[$a] = $ur['nama_artis'];
                    $artistMaxRating[$a] = max($artistMaxRating[$a] ?? 0, $rVal);
                }

                if ($g !== '') {
                    $genreWeights[$g] = ($genreWeights[$g] ?? 0) + $weightedVal;
                }
            }

            // Tentukan artis rating terbaik (rating 5 dan 4, atau rating tertinggi user bila maks < 4)
            $threshold = ($highestRatingVal >= 4) ? 4 : $highestRatingVal;
            foreach ($artistMaxRating as $aKey => $maxR) {
                if ($maxR >= $threshold && $threshold >= 3 && !in_array($aKey, $topRatedArtists)) {
                    $topRatedArtists[] = $aKey;
                }
            }

            // Tambahkan genre favorit onboarding dengan bobot dasar
            foreach ($userGenres as $ug) {
                $genreWeights[$ug] = ($genreWeights[$ug] ?? 0) + 2.5;
            }
            $maxGenreWeight = !empty($genreWeights) ? max($genreWeights) : 1.0;

            // 2. Auto-Fetch Lagu dari Spotify bila artis ber-rating terbaik memiliki < 2 lagu unrated di DB lokal (hanya saat mode all-mood)
            if ($normEmotion === null) {
                $spotifyService = new SpotifyService();
                if ($spotifyService->isConfigured() && !empty($topRatedArtists)) {
                    $existingIds = array_column($allSongs, 'id_song');
                    $existingIdsMap = array_flip($existingIds);

                    foreach ($topRatedArtists as $topArtistKey) {
                        $unratedCount = 0;
                        foreach ($allSongs as $s) {
                            if (mb_strtolower(trim($s['nama_artis'])) === $topArtistKey && !in_array((int)$s['id_song'], $ratedSongIds)) {
                                $unratedCount++;
                            }
                        }

                        if ($unratedCount < 2) {
                            $origName = $artistDisplayNames[$topArtistKey] ?? $topArtistKey;
                            $fetched = $spotifyService->searchTracks('artist:"' . $origName . '"', 3);
                            foreach ($fetched as $fTrack) {
                                try {
                                    $newId = Song::upsert($fTrack);
                                    if ($newId && !in_array($newId, $ratedSongIds) && !isset($existingIdsMap[$newId])) {
                                        $fTrack['id_song'] = $newId;
                                        $allSongs[] = $fTrack;
                                        $existingIdsMap[$newId] = true;
                                        $unratedCount++;
                                    }
                                } catch (\Throwable $e) {
                                    // Lewati track yang gagal disimpan agar dashboard tidak crash
                                    continue;
                                }
                            }
                        }
                    }
                }
            }

            // 3. Klasifikasikan dan beri skor untuk setiap lagu
            $topArtistSongs = [];
            $otherSongs = [];

            foreach ($allSongs as $song) {
                $sid = (int)$song['id_song'];
                if (in_array($sid, $ratedSongIds)) {
                    continue; // Lagu yang sudah dirating dilewati
                }

                $g = trim($song['genre'] ?? '');
                $a = mb_strtolower(trim($song['nama_artis'] ?? ''));
                $e = mb_strtolower(trim($song['emotion'] ?? ''));

                // Jika pengguna memilih mood tertentu, wajib cocok dengan label emosi lagu
                if ($normEmotion !== null && $e !== $normEmotion) {
                    continue;
                }

                $gScore = (!empty($g) && isset($genreWeights[$g])) ? ($genreWeights[$g] / $maxGenreWeight) : 0.2;
                $isTopArtist = in_array($a, $topRatedArtists);
                $isDisliked = isset($artistMaxRating[$a]) && $artistMaxRating[$a] <= 2;

                if ($isTopArtist) {
                    // === ARTIS RATING TERBAIK (Prioritas Tertinggi & Sangat Relate) ===
                    $artistMax = $artistMaxRating[$a] ?? 5;
                    $genreBonus = ($gScore > 0.4) ? 4 : 1;
                    $moodBonus = ($normEmotion !== null) ? 2 : 0;
                    
                    if ($artistMax >= 5) {
                        // Rating 5 Bintang: Skor 94% - 99%
                        $finalScore = min(99, 94 + $genreBonus + $moodBonus);
                    } else {
                        // Rating 4 Bintang: Skor 87% - 94%
                        $finalScore = min(94, 87 + $genreBonus + $moodBonus);
                    }
                    
                    $tieBreaker = (crc32($song['judul_lagu'] . $song['nama_artis']) % 20) / 10.0;
                    $song['skor'] = $finalScore;
                    $song['s_final'] = $finalScore;
                    $song['sim_raw'] = ($finalScore / 100) + ($tieBreaker / 100);
                    $song['label'] = $this->getMatchLabel($finalScore);
                    $song['is_top_artist'] = true;
                    $song['mode'] = 'user_aktif';
                    $topArtistSongs[$a][] = $song;
                } elseif (!$isDisliked) {
                    // Lagu dari katalog umum berdasarkan keselarasan genre favorit & emosi
                    $baseMood = ($normEmotion !== null) ? 60 : 52;
                    $finalScore = (int)round($baseMood + ($gScore * 28));
                    $finalScore = min(88, max(45, $finalScore));
                    
                    $tieBreaker = (crc32($song['judul_lagu'] . $song['nama_artis']) % 20) / 10.0;
                    $song['skor'] = $finalScore;
                    $song['s_final'] = $finalScore;
                    $song['sim_raw'] = ($finalScore / 100) + ($tieBreaker / 100);
                    $song['label'] = $this->getMatchLabel($finalScore);
                    $song['is_top_artist'] = false;
                    $song['mode'] = 'user_aktif';
                    $otherSongs[] = $song;
                }
            }

            // Urutkan lagu dalam setiap grup artis terbaik
            foreach ($topArtistSongs as &$tSongs) {
                usort($tSongs, fn($x, $y) => $y['s_final'] <=> $x['s_final'] ?: ($y['sim_raw'] <=> $x['sim_raw']));
            }
            unset($tSongs);

            // Urutkan lagu-lagu rekomendasi genre
            usort($otherSongs, fn($x, $y) => $y['s_final'] <=> $x['s_final'] ?: ($y['sim_raw'] <=> $x['sim_raw']));

            // 4. Kurasi Rekomendasi yang Relate dan Seimbang
            // Ambil hingga 2-3 lagu teratas dari setiap artis favorit
            $selected = [];
            $maxPerTopArtist = ($topN >= 15) ? 3 : 2;

            foreach ($topArtistSongs as $aKey => $tSongs) {
                $take = array_slice($tSongs, 0, $maxPerTopArtist);
                foreach ($take as $ts) {
                    $selected[] = $ts;
                }
            }

            // Urutkan lagu artis favorit yang terpilih berdasarkan skor tertinggi
            usort($selected, fn($x, $y) => $y['s_final'] <=> $x['s_final'] ?: ($y['sim_raw'] <=> $x['sim_raw']));

            // Lengkapi sisa slot dengan lagu-lagu rekomendasi terbaik dari genre kesukaan
            foreach ($otherSongs as $os) {
                if (count($selected) >= $topN) {
                    break;
                }
                $selected[] = $os;
            }

            // Jika masih ada sisa slot, tambahkan lagu artis favorit yang tersisa
            if (count($selected) < $topN) {
                $selectedIds = array_flip(array_column($selected, 'id_song'));
                foreach ($topArtistSongs as $tSongs) {
                    foreach ($tSongs as $ts) {
                        if (!isset($selectedIds[$ts['id_song']])) {
                            $selected[] = $ts;
                            $selectedIds[$ts['id_song']] = true;
                            if (count($selected) >= $topN) {
                                break 2;
                            }
                        }
                    }
                }
            }

            return [
                'mode' => $mode,
                'items' => array_slice($selected, 0, $topN)
            ];
        }
    }

    /**
     * Memprediksi rating lagu untuk pengguna berdasarkan lagu-lagu yang telah dinilai
     * Formula: r_hat(u, i) = sum_{j in N(u)} (sim(i, j) * r(u, j)) / sum_{j in N(u)} sim(i, j)
     */
    public function predictRating(int $userId, int $targetSongId, array $userRatingsMap): float
    {
        $model = $this->tfidfService->getModel();
        $docVectors = $model['doc_vectors'];
        $docNorms = $model['doc_norms'];

        $targetVec = $docVectors[$targetSongId] ?? [];
        $targetNorm = $docNorms[$targetSongId] ?? 0.0;

        if ($targetNorm <= 0 || empty($userRatingsMap)) {
            return 3.0; // prior netral
        }

        $sumWeighted = 0.0;
        $sumSim = 0.0;

        foreach ($userRatingsMap as $songId => $actualRating) {
            if ($songId === $targetSongId) continue;

            $sVec = $docVectors[$songId] ?? [];
            $sNorm = $docNorms[$songId] ?? 0.0;

            $sim = $this->tfidfService->cosineSimilarity($targetVec, $targetNorm, $sVec, $sNorm);
            if ($sim > 0.0001) {
                $sumWeighted += ($sim * $actualRating);
                $sumSim += $sim;
            }
        }

        if ($sumSim > 0.0) {
            return min(5.0, max(1.0, $sumWeighted / $sumSim));
        }

        // Fallback rata-rata rating pengguna
        return array_sum($userRatingsMap) / count($userRatingsMap);
    }

    /**
     * Badge label warna tingkat kemiripan
     */
    public function getMatchLabel(int $skor): string
    {
        if ($skor > 80) return 'hijau';
        if ($skor >= 50) return 'kuning';
        return 'merah';
    }
}
