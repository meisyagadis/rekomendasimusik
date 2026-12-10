<?php
// app/Services/TfIdfService.php

namespace App\Services;

use App\Core\Database;
use PDO;

class TfIdfService
{
    private static ?array $cachedModel = null;
    private string $cacheFile;

    private array $stopwords = [
        'dan', 'di', 'ke', 'dari', 'yang', 'ini', 'itu', 'untuk', 'pada', 'dengan', 'adalah',
        'ku', 'kau', 'aku', 'kamu', 'kita', 'dia', 'mereka', 'tak', 'tidak', 'ada',
        'the', 'and', 'to', 'of', 'a', 'in', 'is', 'it', 'you', 'that', 'he', 'was', 'for', 'on', 'are', 'as', 'with'
    ];
    private array $stopwordsMap;

    public function __construct()
    {
        $this->stopwordsMap = array_flip($this->stopwords);
        $this->cacheFile = __DIR__ . '/../../database/dataset/tfidf_cache.json';
    }

    /**
     * Praproses teks lirik sesuai 5 tahap pada metode paper:
     * 1. Case folding
     * 2. Pembersihan data (tanda baca & spasi berlebih)
     * 3. Tokenisasi
     * 4. Penghapusan stopword (38 kata) & filter len <= 1
     * 5. Pembentukan bi-gram dari kata yang telah difilter
     */
    public function preprocess(string $text): array
    {
        // 1. Case folding
        $text = mb_strtolower($text, 'UTF-8');

        // 2. Pembersihan tanda baca
        $text = preg_replace('/[^\p{L}\p{N}\s]/u', ' ', $text);

        // 3. Tokenisasi
        $words = preg_split('/\s+/', $text, -1, PREG_SPLIT_NO_EMPTY);

        // 4. Penghapusan stopword & kata 1 huruf
        $cleanWords = [];
        $unigrams = [];
        foreach ($words as $w) {
            if (mb_strlen($w) > 1 && !isset($this->stopwordsMap[$w])) {
                $cleanWords[] = $w;
                $unigrams[] = $w;
            }
        }

        // 5. Pembentukan bi-gram
        $bigrams = [];
        $count = count($cleanWords);
        for ($i = 0; $i < $count - 1; $i++) {
            $bigrams[] = $cleanWords[$i] . ' ' . $cleanWords[$i + 1];
        }

        return [
            'unigrams' => $unigrams,
            'bigrams' => $bigrams,
            'all_tokens' => array_merge($unigrams, $bigrams)
        ];
    }

    /**
     * Membangun atau memuat model TF-IDF dari cache
     */
    public function getModel(bool $forceRebuild = false): array
    {
        if (self::$cachedModel !== null && !$forceRebuild) {
            return self::$cachedModel;
        }

        if (!$forceRebuild && file_exists($this->cacheFile)) {
            $data = json_decode(file_get_contents($this->cacheFile), true);
            if ($data && isset($data['idf'], $data['doc_vectors'])) {
                self::$cachedModel = $data;
                return self::$cachedModel;
            }
        }

        return $this->rebuildModel();
    }

    /**
     * Menghitung matriks TF-IDF lengkap dari 361 lagu
     */
    public function rebuildModel(): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query("SELECT id_song, judul_lagu, nama_artis, genre, lirik FROM songs ORDER BY id_song ASC");
        $songs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $N = count($songs);
        if ($N === 0) {
            return ['idf' => [], 'doc_vectors' => [], 'doc_norms' => [], 'vocab_count' => 0];
        }

        $docTokens = [];
        $df = []; // document frequency

        foreach ($songs as $s) {
            $id = (int)$s['id_song'];
            // Teks dokumen gabungan: lirik + judul + artis + genre agar lagu Spotify tanpa lirik tetap punya vektor
            $textDoc = trim(($s['judul_lagu'] ?? '') . ' ' . ($s['nama_artis'] ?? '') . ' ' . ($s['genre'] ?? '') . ' ' . ($s['lirik'] ?? ''));
            $pre = $this->preprocess($textDoc);
            $tokens = $pre['all_tokens'];
            $docTokens[$id] = $tokens;

            $uniqueTokens = array_unique($tokens);
            foreach ($uniqueTokens as $term) {
                $df[$term] = ($df[$term] ?? 0) + 1;
            }
        }

        // Hitung IDF(t) = log(N / df(t))
        $idf = [];
        foreach ($df as $term => $docCount) {
            $idf[$term] = log($N / $docCount);
        }

        // Hitung TF-IDF per dokumen & Norm
        $docVectors = [];
        $docNorms = [];

        foreach ($docTokens as $id => $tokens) {
            $totalTerms = count($tokens);
            if ($totalTerms === 0) {
                $docVectors[$id] = [];
                $docNorms[$id] = 0.0;
                continue;
            }

            $tfRaw = array_count_values($tokens);
            $vec = [];
            $normSq = 0.0;

            foreach ($tfRaw as $term => $f) {
                // TF(t, d) = f(t, d) / sum_k f(k, d)
                $tfVal = $f / $totalTerms;
                $w = $tfVal * ($idf[$term] ?? 0.0);
                if ($w > 0) {
                    $vec[$term] = $w;
                    $normSq += $w * $w;
                }
            }

            $docVectors[$id] = $vec;
            $docNorms[$id] = sqrt($normSq);
        }

        $model = [
            'N' => $N,
            'vocab_count' => count($df),
            'idf' => $idf,
            'doc_vectors' => $docVectors,
            'doc_norms' => $docNorms
        ];

        // Simpan cache ke file
        file_put_contents($this->cacheFile, json_encode($model));
        self::$cachedModel = $model;

        return $model;
    }

    /**
     * Menghitung Cosine Similarity antara dua vektor asosiatif
     */
    public function cosineSimilarity(array $vecA, float $normA, array $vecB, float $normB): float
    {
        if ($normA <= 0 || $normB <= 0 || empty($vecA) || empty($vecB)) {
            return 0.0;
        }

        // Iterasikan vektor yang lebih kecil untuk efisiensi
        if (count($vecA) > count($vecB)) {
            [$vecA, $vecB] = [$vecB, $vecA];
        }

        $dotProduct = 0.0;
        foreach ($vecA as $term => $wA) {
            if (isset($vecB[$term])) {
                $dotProduct += $wA * $vecB[$term];
            }
        }

        return $dotProduct / ($normA * $normB);
    }
}

