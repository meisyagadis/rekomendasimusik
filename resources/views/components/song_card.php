<?php
// resources/views/components/song_card.php
/**
 * Variabel yang diharapkan:
 * $song: array data lagu (id_song, judul_lagu, nama_artis, genre, album_cover_url, preview_url, spotify_track_id)
 * $skor: optional (integer 0-100)
 * $label: optional ('hijau', 'kuning', 'merah')
 * $ratingSaya: optional (integer 1-5 or null)
 */
$coverUrl = !empty($song['album_cover_url']) ? $song['album_cover_url'] : null;

// Jika lagu belum punya cover tapi ada spotify_track_id, gunakan cover open CDN Spotify
if (empty($coverUrl) && !empty($song['spotify_track_id']) && strpos($song['spotify_track_id'], 'sp_') !== 0 && strpos($song['spotify_track_id'], 'local_') !== 0) {
    $coverUrl = "https://i.scdn.co/image/" . $song['spotify_track_id'];
}

// Fallback cover beresolusi tinggi dengan tema musik
if (empty($coverUrl)) {
    // Generate artwork dinamis elegan dengan palet warna selaras
    $seed = urlencode($song['nama_artis'] . ' ' . $song['judul_lagu']);
    $coverUrl = "https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=350&h=350&fit=crop&q=80";
}

$ratingVal = $ratingSaya ?? $song['rating_saya'] ?? null;
$scoreVal = $skor ?? $song['skor'] ?? $song['s_final'] ?? null;
$scoreLabel = $label ?? $song['label'] ?? null;
?>

<div class="group relative bg-[#131c31] border border-[#223152] hover:border-indigo-500/50 rounded-2xl p-4 transition-all duration-300 hover:shadow-2xl hover:shadow-indigo-500/10 flex flex-col justify-between">
    <div>
        <!-- Cover Art & Quick Play Button -->
        <div class="relative aspect-square w-full rounded-xl overflow-hidden bg-[#0e1628] mb-3 shadow-md">
            <img 
                src="<?= htmlspecialchars($coverUrl) ?>" 
                alt="<?= htmlspecialchars($song['judul_lagu']) ?>" 
                loading="lazy" 
                onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=300&h=300&fit=crop';"
                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
            >
            
            <!-- Badge Pembeda Sumber: Spotify API vs Dataset (Akurasi Rekomendasi/Pencarian) -->
            <?php 
                $isFromSpotify = !empty($song['is_spotify']) || empty($song['lirik']); 
            ?>
            <?php if ($isFromSpotify): ?>
                <!-- Sumber: SPOTIFY API -->
                <div class="absolute top-2.5 left-2.5 z-10 flex items-center space-x-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold border border-emerald-500/40 bg-[#0b0f19]/90 text-emerald-400 backdrop-blur-md shadow-md">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Spotify API</span>
                </div>
            <?php else: ?>
                <!-- Sumber: DATASET LOKAL (Model Akurasi Lirik) -->
                <div class="absolute top-2.5 left-2.5 z-10 flex items-center space-x-1 px-2 py-0.5 rounded-md text-[10px] font-semibold border border-indigo-500/30 bg-indigo-950/80 text-indigo-300 backdrop-blur-md shadow-sm">
                    <i data-lucide="database" class="w-3 h-3 text-indigo-400"></i>
                    <span>Dataset</span>
                </div>
            <?php endif; ?>

            <!-- Skor Akurasi Model (Khusus Dataset) -->
            <?php if (empty($song['is_spotify']) && $scoreVal !== null): ?>
                <?php
                    $badgeClass = 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30';
                    $badgeDot = 'bg-emerald-400';
                    if ($scoreLabel === 'kuning') {
                        $badgeClass = 'bg-amber-500/20 text-amber-300 border-amber-500/30';
                        $badgeDot = 'bg-amber-400';
                    } elseif ($scoreLabel === 'merah') {
                        $badgeClass = 'bg-rose-500/20 text-rose-300 border-rose-500/30';
                        $badgeDot = 'bg-rose-400';
                    }
                ?>
                <div class="absolute top-2.5 right-2.5 z-10 flex items-center space-x-1 px-2.5 py-1 rounded-full text-xs font-bold border backdrop-blur-md <?= $badgeClass ?>" title="Tingkat Akurasi Kemiripan Rekomendasi / Lirik">
                    <span class="w-1.5 h-1.5 rounded-full <?= $badgeDot ?>"></span>
                    <span><?= (int)$scoreVal ?>% Akurasi</span>
                </div>
            <?php endif; ?>

            <!-- Audio Preview Trigger Button (50 Detik Preview) -->
            <button 
                onclick="playAudio('<?= htmlspecialchars($song['preview_url'] ?? '') ?>', '<?= htmlspecialchars($song['spotify_track_id'] ?? '') ?>', '<?= htmlspecialchars(addslashes($song['judul_lagu'])) ?>', '<?= htmlspecialchars(addslashes($song['nama_artis'])) ?>', '<?= htmlspecialchars($coverUrl) ?>')"
                class="absolute bottom-2.5 right-2.5 px-3 py-1.5 rounded-full bg-gradient-to-tr from-indigo-600 via-brand-500 to-sky-400 hover:scale-105 text-white text-xs font-bold flex items-center space-x-1.5 shadow-xl shadow-indigo-500/30 transform translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-200"
                title="Dengarkan Cuplikan Audio 50 Detik"
            >
                <i data-lucide="play" class="w-3.5 h-3.5 fill-current"></i>
                <span class="text-[11px]">50s Preview</span>
            </button>
        </div>

        <!-- Song Title & Artist -->
        <h4 class="font-bold text-slate-100 text-sm tracking-tight line-clamp-1 group-hover:text-sky-300 transition" title="<?= htmlspecialchars($song['judul_lagu']) ?>">
            <?= htmlspecialchars($song['judul_lagu']) ?>
        </h4>
        <p class="text-xs text-slate-400 line-clamp-1 mb-2 font-medium" title="<?= htmlspecialchars($song['nama_artis']) ?>">
            <?= htmlspecialchars($song['nama_artis']) ?>
        </p>

        <!-- Genre, Emosi & Artis Favorit Pill -->
        <div class="flex flex-wrap items-center gap-1.5 mb-3">
            <?php if (!empty($song['genre'])): ?>
                <span class="inline-block px-2.5 py-0.5 text-[11px] font-medium rounded-full bg-[#18243e] text-indigo-200 border border-[#273a63]">
                    <?= htmlspecialchars($song['genre']) ?>
                </span>
            <?php endif; ?>
            <?php if (!empty($song['emotion'])): ?>
                <?php
                    $emMap = [
                        'bahagia' => ['label' => 'Bahagia', 'emoji' => '😊', 'class' => 'bg-emerald-500/15 text-emerald-300 border-emerald-500/30'],
                        'sedih' => ['label' => 'Sedih', 'emoji' => '😢', 'class' => 'bg-sky-500/15 text-sky-300 border-sky-500/30'],
                        'marah' => ['label' => 'Marah', 'emoji' => '😡', 'class' => 'bg-rose-500/15 text-rose-300 border-rose-500/30'],
                        'takut' => ['label' => 'Takut', 'emoji' => '😨', 'class' => 'bg-purple-500/15 text-purple-300 border-purple-500/30'],
                    ];
                    $emKey = mb_strtolower(trim($song['emotion']));
                    $emInfo = $emMap[$emKey] ?? null;
                ?>
                <?php if ($emInfo): ?>
                    <span class="inline-flex items-center space-x-1 px-2 py-0.5 text-[10px] font-semibold rounded-full border <?= $emInfo['class'] ?>" title="Label Emosi Dataset: <?= $emInfo['label'] ?>">
                        <span><?= $emInfo['emoji'] ?></span>
                        <span class="capitalize"><?= $emInfo['label'] ?></span>
                    </span>
                <?php endif; ?>
            <?php endif; ?>
            <?php if (!empty($song['is_top_artist'])): ?>
                <span class="inline-flex items-center space-x-1 px-2 py-0.5 text-[10px] font-semibold rounded-full bg-amber-500/15 text-amber-300 border border-amber-500/30" title="Rekomendasi dari artis ber-rating terbaikmu">
                    <i data-lucide="sparkles" class="w-3 h-3 text-amber-400"></i>
                    <span>Artis Favorit</span>
                </span>
            <?php endif; ?>
        </div>
    </div>

    <!-- Rating Stars Interactive (1-5) -->
    <?php
    $cardUniqueId = !empty($song['id_song']) ? 'song-' . $song['id_song'] : 'sp-' . md5($song['spotify_track_id'] ?? uniqid());
    ?>
    <div class="pt-2 border-t border-[#223152] flex items-center justify-between">
        <span class="text-[11px] text-slate-400 font-medium">Beri Rating:</span>
        <div class="flex items-center space-x-1" id="stars-<?= $cardUniqueId ?>">
            <?php for ($i = 1; $i <= 5; $i++): ?>
                <?php $isRated = ($ratingVal !== null && $i <= $ratingVal); ?>
                <button 
                    type="button" 
                    data-star="<?= $i ?>"
                    onclick='handleSongRating(this, <?= json_encode([
                        'id_song' => $song['id_song'] ?? null,
                        'spotify_track_id' => $song['spotify_track_id'] ?? null,
                        'judul_lagu' => $song['judul_lagu'] ?? '',
                        'nama_artis' => $song['nama_artis'] ?? '',
                        'genre' => $song['genre'] ?? 'Pop',
                        'album_cover_url' => $coverUrl,
                        'preview_url' => $song['preview_url'] ?? '',
                        'unique_id' => $cardUniqueId
                    ]) ?>, <?= $i ?>)'
                    class="p-0.5 rounded hover:scale-125 transition-transform <?= $isRated ? 'text-amber-400' : 'text-slate-600 hover:text-amber-400' ?>"
                    title="Beri <?= $i ?> Bintang"
                >
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                </button>
            <?php endfor; ?>
        </div>
    </div>
</div>
