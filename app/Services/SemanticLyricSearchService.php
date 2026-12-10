<?php
// app/Services/SemanticLyricSearchService.php

namespace App\Services;

use App\Core\Database;
use PDO;

class SemanticLyricSearchService
{
    private TfIdfService $tfidfService;

    public function __construct()
    {
        $this->tfidfService = new TfIdfService();
    }

    /**
     * Menjalankan pencarian lagu & lirik menggunakan Vector Space Model (TF-IDF & Bi-gram Tokenizer)
     * Menggabungkan pencocokan metadata dan Cosine Similarity pada lirik lagu.
     */
    public function search(string $query, int $topK = 10): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT id_song, judul_lagu, nama_artis, genre, emotion, lirik, reff, album_cover_url, preview_url, spotify_track_id FROM songs");
        $songs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (empty($songs)) {
            return [];
        }

        $cleanQuery = trim($query);
        if ($cleanQuery === '') {
            return [];
        }

        $model = $this->tfidfService->getModel();
        $idf = $model['idf'] ?? [];
        $docVectors = $model['doc_vectors'] ?? [];
        $docNorms = $model['doc_norms'] ?? [];

        // Praproses query teks
        $pre = $this->tfidfService->preprocess($cleanQuery);
        $qTokens = $pre['all_tokens'];
        $qCount = count($qTokens);

        // Bentuk vektor TF-IDF untuk query
        $qVec = [];
        $qNormSq = 0.0;
        if ($qCount > 0) {
            $tfQ = array_count_values($qTokens);
            foreach ($tfQ as $term => $f) {
                $tfVal = $f / $qCount;
                $w = $tfVal * ($idf[$term] ?? log(361 / 1)); // jika term baru, gunakan IDF default
                if ($w > 0) {
                    $qVec[$term] = $w;
                    $qNormSq += $w * $w;
                }
            }
        }
        $qNorm = sqrt($qNormSq);

        $scoredResults = [];

        foreach ($songs as $song) {
            $id = (int)$song['id_song'];
            $judul = $song['judul_lagu'] ?? '';
            $artis = $song['nama_artis'] ?? '';
            $lirik = $song['lirik'] ?? '';
            $reff = $song['reff'] ?? '';

            $similarity = 0.0;

            // 1. Pencocokan Judul Lagu (Prioritas Tertinggi)
            if (strcasecmp($judul, $cleanQuery) === 0) {
                $similarity = 1.0;
            } elseif (stripos($judul, $cleanQuery) !== false) {
                $similarity = 0.95;
            } elseif (stripos($cleanQuery, $judul) !== false) {
                $similarity = 0.90;
            }
            // 2. Pencocokan Nama Artis
            elseif (stripos($artis, $cleanQuery) !== false) {
                $similarity = 0.88;
            }
            // 3. Pencocokan Substring Reff / Lirik
            elseif ((!empty($reff) && stripos($reff, $cleanQuery) !== false) ||
                    (!empty($lirik) && stripos($lirik, $cleanQuery) !== false)) {
                $similarity = 0.85;
            }
            // 4. TF-IDF Cosine Similarity pada Lirik
            elseif ($qNorm > 0 && isset($docVectors[$id])) {
                $dVec = $docVectors[$id];
                $dNorm = $docNorms[$id] ?? 0.0;
                $cos = $this->tfidfService->cosineSimilarity($qVec, $qNorm, $dVec, $dNorm);
                $similarity = $cos;
            }

            if ($similarity > 0.02) {
                $skor = (int)round($similarity * 100);
                $song['skor'] = min(100, max(5, $skor));
                $song['score_raw'] = round($similarity, 4);
                $song['label'] = $this->getMatchLabel($song['skor']);
                $scoredResults[] = $song;
            }
        }

        // Urutkan menurun berdasarkan skor kecocokan tertinggi
        usort($scoredResults, function ($a, $b) {
            if ($b['skor'] === $a['skor']) {
                return ($b['score_raw'] ?? 0) <=> ($a['score_raw'] ?? 0);
            }
            return $b['skor'] <=> $a['skor'];
        });

        return array_slice($scoredResults, 0, $topK);
    }

    public function getMatchLabel(int $skor): string
    {
        if ($skor > 80) return 'hijau';
        if ($skor >= 50) return 'kuning';
        return 'merah';
    }
}
