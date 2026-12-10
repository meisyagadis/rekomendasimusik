<?php
// resources/views/landing.php
require __DIR__ . '/layouts/header.php';
?>

<div class="space-y-20 sm:space-y-32 py-4 sm:py-8">

    <!-- 1. HERO SECTION (Split 2-Column Luxury Dark) -->
    <section class="relative pt-6 sm:pt-10">
        <!-- Ambient radial background glow -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[400px] bg-gradient-to-tr from-indigo-600/15 via-sky-500/10 to-purple-600/10 rounded-full blur-[120px] pointer-events-none -z-10"></div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">
            <!-- Left Column: Copy & Actions -->
            <div class="lg:col-span-7 space-y-6 sm:space-y-8 text-center lg:text-left">
                <!-- Pill Tag -->
                <div class="inline-flex items-center space-x-2.5 px-3.5 py-1.5 rounded-full text-xs font-medium bg-[#131d33] border border-[#24355a] text-indigo-300 shadow-inner">
                    <span class="flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                    </span>
                    <span class="text-slate-300">Sistem Rekomendasi Musik Hybrid</span>
                    <span class="text-slate-500">•</span>
                    <span class="text-indigo-400 font-semibold">v2.0</span>
                </div>

                <!-- Main Headline -->
                <h1 class="text-3xl sm:text-5xl lg:text-[3.5rem] font-black text-white tracking-tight leading-[1.15]">
                    Temukan Musik yang <br class="hidden sm:inline">
                    <span class="bg-gradient-to-r from-white via-indigo-100 to-indigo-300 bg-clip-text text-transparent">
                        Selaras dengan Jiwamu.
                    </span>
                </h1>

                <!-- Subtitle -->
                <p class="text-base sm:text-lg text-slate-300 leading-relaxed max-w-xl mx-auto lg:mx-0 font-normal">
                    Kombinasi cerdas antara kedalaman analisis emosi lirik bahasa Indonesia dan katalog streaming Spotify. Dapatkan rekomendasi eksklusif yang dirancang dari genre lagu favoritmu.
                </p>

                <!-- Actions / CTA -->
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5 pt-2">
                    <?php if (is_auth()): ?>
                        <a 
                            href="<?= url('/dashboard') ?>" 
                            class="w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-gradient-to-r from-indigo-600 via-indigo-500 to-sky-500 hover:from-indigo-500 hover:to-sky-400 text-white font-bold text-sm transition-all duration-300 shadow-xl shadow-indigo-600/25 flex items-center justify-center space-x-2 transform hover:-translate-y-0.5"
                        >
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            <span>Buka Dashboard Saya</span>
                        </a>
                        <a 
                            href="<?= url('/recommendations') ?>" 
                            class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-[#121b2f] hover:bg-[#1a2642] text-slate-200 hover:text-white font-semibold text-sm border border-[#23355a] transition duration-200 flex items-center justify-center space-x-2"
                        >
                            <i data-lucide="sparkles" class="w-4 h-4 text-sky-400"></i>
                            <span>Lihat Rekomendasi</span>
                        </a>
                    <?php else: ?>
                        <a 
                            href="<?= url('/register') ?>" 
                            class="w-full sm:w-auto px-7 py-3.5 rounded-2xl bg-gradient-to-r from-indigo-600 via-indigo-500 to-sky-500 hover:from-indigo-500 hover:to-sky-400 text-white font-bold text-sm transition-all duration-300 shadow-xl shadow-indigo-600/25 flex items-center justify-center space-x-2.5 transform hover:-translate-y-0.5"
                        >
                            <span>Mulai Sekarang — Gratis</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                        <a 
                            href="<?= url('/login') ?>" 
                            class="w-full sm:w-auto px-6 py-3.5 rounded-2xl bg-[#121b2f] hover:bg-[#1a2642] text-slate-200 hover:text-white font-semibold text-sm border border-[#23355a] transition duration-200 flex items-center justify-center space-x-2"
                        >
                            <i data-lucide="log-in" class="w-4 h-4 text-slate-400"></i>
                            <span>Masuk ke Akun</span>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Stats summary -->
                <div class="pt-6 border-t border-[#1e2a44] flex flex-wrap items-center justify-center lg:justify-start gap-6 sm:gap-10 text-left">
                    <div>
                        <div class="text-2xl font-black text-white"><?= $totalSongs ?>+</div>
                        <div class="text-xs text-slate-400 font-medium">Lagu Indonesia</div>
                    </div>
                    <div class="w-px h-8 bg-[#1e2a44] hidden sm:block"></div>
                    <div>
                        <div class="text-2xl font-black text-sky-400"><?= $totalGenres ?></div>
                        <div class="text-xs text-slate-400 font-medium">Genre Kurasi</div>
                    </div>
                    <div class="w-px h-8 bg-[#1e2a44] hidden sm:block"></div>
                    <div>
                        <div class="text-2xl font-black text-amber-400">★ 4–5</div>
                        <div class="text-xs text-slate-400 font-medium">Syarat Rekomendasi</div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Interactive Featured Music Card (Floating Glass Mockup) -->
            <div class="lg:col-span-5 flex justify-center">
                <div class="w-full max-w-sm relative">
                    <!-- Glow behind card -->
                    <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-sky-500 rounded-3xl blur-xl opacity-30 group-hover:opacity-60 transition duration-1000"></div>

                    <!-- Main Glass Card -->
                    <div class="relative rounded-3xl bg-[#121a2d]/90 backdrop-blur-2xl border border-[#273a63] p-6 shadow-2xl space-y-6">
                        <!-- Top status bar -->
                        <div class="flex items-center justify-between text-xs text-slate-400">
                            <span class="flex items-center space-x-1.5 font-semibold text-indigo-400">
                                <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                                <span>Rekomendasi Teratas</span>
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-950/80 text-emerald-300 border border-emerald-700/50">
                                98% Match
                            </span>
                        </div>

                        <!-- Album Artwork with Equalizer Overlay -->
                        <div class="relative aspect-square w-full rounded-2xl overflow-hidden bg-[#0a0f1d] shadow-lg border border-[#202f50]">
                            <img 
                                src="<?= htmlspecialchars($featuredSongs[0]['album_cover_url'] ?? 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=500&fit=crop') ?>" 
                                alt="<?= htmlspecialchars($featuredSongs[0]['judul_lagu'] ?? 'Lagu Pilihan') ?>" 
                                class="w-full h-full object-cover"
                            >
                            <!-- Audio wave animation overlay -->
                            <div class="absolute bottom-3 right-3 flex items-end space-x-1 px-3 py-1.5 rounded-xl bg-black/60 backdrop-blur-md border border-white/10">
                                <span class="w-1 bg-sky-400 rounded-full animate-[pulse_1s_ease-in-out_infinite] h-4"></span>
                                <span class="w-1 bg-indigo-400 rounded-full animate-[pulse_1.4s_ease-in-out_infinite] h-6"></span>
                                <span class="w-1 bg-emerald-400 rounded-full animate-[pulse_0.8s_ease-in-out_infinite] h-3"></span>
                                <span class="w-1 bg-sky-400 rounded-full animate-[pulse_1.2s_ease-in-out_infinite] h-5"></span>
                            </div>

                            <!-- Genre Badge -->
                            <div class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-[10px] font-bold bg-black/70 backdrop-blur-md text-slate-200 border border-white/15">
                                <?= htmlspecialchars($featuredSongs[0]['genre'] ?? 'Pop') ?>
                            </div>
                        </div>

                        <!-- Track Info & Controls -->
                        <div class="space-y-4">
                            <div>
                                <h3 class="text-lg font-bold text-white tracking-tight line-clamp-1">
                                    <?= htmlspecialchars($featuredSongs[0]['judul_lagu'] ?? 'Judul Lagu') ?>
                                </h3>
                                <p class="text-xs text-slate-400 line-clamp-1 mt-0.5 font-medium">
                                    <?= htmlspecialchars($featuredSongs[0]['nama_artis'] ?? 'Penyanyi') ?>
                                </p>
                            </div>

                            <!-- Interactive Play button trigger -->
                            <button 
                                type="button"
                                onclick="playAudio('<?= htmlspecialchars($featuredSongs[0]['preview_url'] ?? '') ?>', '<?= htmlspecialchars($featuredSongs[0]['spotify_track_id'] ?? '') ?>', '<?= htmlspecialchars(addslashes($featuredSongs[0]['judul_lagu'] ?? '')) ?>', '<?= htmlspecialchars(addslashes($featuredSongs[0]['nama_artis'] ?? '')) ?>', '<?= htmlspecialchars($featuredSongs[0]['album_cover_url'] ?? '') ?>')"
                                class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-indigo-600 to-sky-500 hover:from-indigo-500 hover:to-sky-400 text-white font-bold text-xs transition duration-200 shadow-lg shadow-indigo-600/20 flex items-center justify-center space-x-2"
                            >
                                <i data-lucide="play" class="w-4 h-4 fill-current"></i>
                                <span>Putar Cuplikan Audio (30 Detik)</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. BENTO GRID FEATURES (Modern Card Layout) -->
    <section class="space-y-10">
        <div class="text-center max-w-2xl mx-auto space-y-3">
            <span class="text-xs font-bold text-indigo-400 uppercase tracking-widest">Keunggulan Sistem</span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight">
                Teknologi di Balik Rekomendasi
            </h2>
            <p class="text-sm text-slate-400">
                Dirancang khusus untuk kultur musik Indonesia dengan memadukan kecerdasan teks lirik dan ekosistem streaming.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
            <!-- Bento 1 (Large - 8 Cols): Semantic Lyric Search -->
            <div class="md:col-span-8 rounded-3xl bg-[#10172a] border border-[#202e4d] p-6 sm:p-8 flex flex-col justify-between hover:border-indigo-500/40 transition duration-300 relative overflow-hidden group">
                <div class="space-y-4 relative z-10">
                    <div class="w-12 h-12 rounded-2xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center border border-indigo-500/20">
                        <i data-lucide="search" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white tracking-tight">Pencarian Lirik Semantik (TF-IDF NLP)</h3>
                        <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                            Cukup ketikkan potongan bait atau kata yang terngiang di kepalamu. Sistem menggunakan pembobotan kata semantik untuk mencocokkan kemiripan lirik bahkan jika kamu lupa judul lagunya.
                        </p>
                    </div>

                    <!-- Visual Mock Input -->
                    <div class="pt-2">
                        <div class="p-3.5 rounded-2xl bg-[#090e1a] border border-[#1d2a45] flex items-center space-x-3 text-xs text-slate-400">
                            <i data-lucide="sparkles" class="w-4 h-4 text-sky-400"></i>
                            <span class="text-slate-300 font-mono">"angin malam bawalah rindu ini padanya..."</span>
                            <span class="ml-auto px-2 py-0.5 rounded-md bg-emerald-950 text-emerald-400 border border-emerald-800 text-[10px] font-bold">Cocok 96%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bento 2 (Small - 4 Cols): Rating >= 4 Rule -->
            <div class="md:col-span-4 rounded-3xl bg-[#10172a] border border-[#202e4d] p-6 sm:p-8 flex flex-col justify-between hover:border-amber-500/40 transition duration-300 group">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500/10 text-amber-400 flex items-center justify-center border border-amber-500/20">
                        <i data-lucide="star" class="w-6 h-6 fill-current"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white tracking-tight">Genre Rating ★ 4–5</h3>
                        <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                            Rekomendasi yang muncul <span class="text-amber-400 font-semibold">100% eksklusif</span> hanya diambil dari genre lagu yang kamu beri rating bintang 4 atau 5. Lagu dari genre lain otomatis disaring.
                        </p>
                    </div>
                </div>
                <div class="pt-4 flex items-center space-x-1 text-amber-400 text-sm">
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                    <span class="text-xs text-slate-400 ml-2 font-medium">Filter Mutlak</span>
                </div>
            </div>

            <!-- Bento 3 (Small - 4 Cols): Spotify Integration -->
            <div class="md:col-span-4 rounded-3xl bg-[#10172a] border border-[#202e4d] p-6 sm:p-8 flex flex-col justify-between hover:border-emerald-500/40 transition duration-300 group">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center border border-emerald-500/20">
                        <i data-lucide="disc" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white tracking-tight">Spotify Web Streaming</h3>
                        <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                            Tiap lagu terhubung ke identitas track Spotify resmi, artwork resolusi HD, dan cuplikan audio untuk verifikasi sebelum menilai.
                        </p>
                    </div>
                </div>
                <div class="pt-4 flex items-center space-x-2 text-xs text-emerald-400 font-semibold">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Live Metadata & Playback Ready</span>
                </div>
            </div>

            <!-- Bento 4 (Large - 8 Cols): Mood & Emotion Classification -->
            <div class="md:col-span-8 rounded-3xl bg-[#10172a] border border-[#202e4d] p-6 sm:p-8 flex flex-col justify-between hover:border-sky-500/40 transition duration-300 group">
                <div class="space-y-4">
                    <div class="w-12 h-12 rounded-2xl bg-sky-500/10 text-sky-400 flex items-center justify-center border border-sky-500/20">
                        <i data-lucide="heart" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-white tracking-tight">Klasifikasi Emosi Lagu (Mood Intelligence)</h3>
                        <p class="text-sm text-slate-400 mt-2 leading-relaxed">
                            Dataset dianalisis berdasarkan 4 kuadran emosi psikologis: <span class="text-sky-300 font-medium">Bahagia</span>, <span class="text-indigo-300 font-medium">Sedih</span>, <span class="text-emerald-300 font-medium">Tenang</span>, dan <span class="text-rose-300 font-medium">Marah</span> untuk mencocokkan suasana hatimu saat ini.
                        </p>
                    </div>

                    <!-- Mood Badges -->
                    <div class="flex flex-wrap gap-2 pt-2">
                        <span class="px-3 py-1.5 rounded-xl bg-sky-950/60 text-sky-300 border border-sky-800 text-xs font-semibold flex items-center space-x-1.5">
                            <span>✨ Bahagia (Joy)</span>
                        </span>
                        <span class="px-3 py-1.5 rounded-xl bg-indigo-950/60 text-indigo-300 border border-indigo-800 text-xs font-semibold flex items-center space-x-1.5">
                            <span>🌧️ Sedih (Melancholy)</span>
                        </span>
                        <span class="px-3 py-1.5 rounded-xl bg-emerald-950/60 text-emerald-300 border border-emerald-800 text-xs font-semibold flex items-center space-x-1.5">
                            <span>🍃 Tenang (Calm)</span>
                        </span>
                        <span class="px-3 py-1.5 rounded-xl bg-rose-950/60 text-rose-300 border border-rose-800 text-xs font-semibold flex items-center space-x-1.5">
                            <span>🔥 Semangat (Energetic)</span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. LIVE SHOWCASE DENGAN FILTER GENRE INTERAKTIF -->
    <section class="space-y-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 border-b border-[#1f2d4a] pb-6">
            <div>
                <span class="text-xs font-bold text-indigo-400 uppercase tracking-widest">Eksplorasi Katalog</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight mt-1">
                    Cuplikan Lagu Koleksi Kami
                </h2>
                <p class="text-xs sm:text-sm text-slate-400 mt-1">
                    Klik tombol play untuk langsung mendengarkan sampel audio berkualitas tinggi.
                </p>
            </div>

            <!-- Client-side Genre Filter Tabs -->
            <div class="flex items-center space-x-2 overflow-x-auto pb-2 md:pb-0 scrollbar-none" id="showcaseFilters">
                <button type="button" onclick="filterShowcase('all')" class="genre-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-indigo-600 text-white transition whitespace-nowrap active-filter">Semua</button>
                <button type="button" onclick="filterShowcase('Folk/Indie')" class="genre-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#131d33] hover:bg-[#1a2847] text-slate-300 transition whitespace-nowrap border border-[#23355a]">Folk/Indie</button>
                <button type="button" onclick="filterShowcase('Pop')" class="genre-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#131d33] hover:bg-[#1a2847] text-slate-300 transition whitespace-nowrap border border-[#23355a]">Pop</button>
                <button type="button" onclick="filterShowcase('Rock')" class="genre-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#131d33] hover:bg-[#1a2847] text-slate-300 transition whitespace-nowrap border border-[#23355a]">Rock</button>
                <button type="button" onclick="filterShowcase('Pop Punk')" class="genre-filter-btn px-3.5 py-1.5 rounded-full text-xs font-semibold bg-[#131d33] hover:bg-[#1a2847] text-slate-300 transition whitespace-nowrap border border-[#23355a]">Pop Punk</button>
            </div>
        </div>

        <!-- Song Cards Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4" id="showcaseSongGrid">
            <?php foreach ($featuredSongs as $song): ?>
                <?php 
                    $coverUrl = !empty($song['album_cover_url']) ? $song['album_cover_url'] : 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=350&h=350&fit=crop&q=80';
                    $songGenre = $song['genre'] ?? 'Pop';
                ?>
                <div class="showcase-card group relative bg-[#11192c] border border-[#1e2c48] hover:border-indigo-500/50 rounded-2xl p-3 transition-all duration-300 hover:shadow-xl flex flex-col justify-between" data-genre="<?= htmlspecialchars($songGenre) ?>">
                    <div>
                        <!-- Cover Art -->
                        <div class="relative aspect-square w-full rounded-xl overflow-hidden bg-[#090d18] mb-2.5 shadow-md">
                            <img 
                                src="<?= htmlspecialchars($coverUrl) ?>" 
                                alt="<?= htmlspecialchars($song['judul_lagu']) ?>" 
                                loading="lazy" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                            >
                            <!-- Play Button Trigger -->
                            <button 
                                type="button" 
                                onclick="playAudio('<?= htmlspecialchars($song['preview_url'] ?? '') ?>', '<?= htmlspecialchars($song['spotify_track_id'] ?? '') ?>', '<?= htmlspecialchars(addslashes($song['judul_lagu'])) ?>', '<?= htmlspecialchars(addslashes($song['nama_artis'])) ?>', '<?= htmlspecialchars($coverUrl) ?>')"
                                class="absolute inset-0 m-auto w-10 h-10 rounded-full bg-indigo-600/90 text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 shadow-xl hover:scale-110 transform"
                                title="Putar Cuplikan"
                            >
                                <i data-lucide="play" class="w-5 h-5 fill-current pl-0.5"></i>
                            </button>

                            <!-- Genre Tag -->
                            <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-[9px] font-bold bg-[#0b0f19]/85 text-slate-200 backdrop-blur-md border border-slate-700/60">
                                <?= htmlspecialchars($songGenre) ?>
                            </span>
                        </div>

                        <!-- Title & Artist -->
                        <h4 class="text-xs font-bold text-white line-clamp-1 group-hover:text-indigo-400 transition">
                            <?= htmlspecialchars($song['judul_lagu']) ?>
                        </h4>
                        <p class="text-[11px] text-slate-400 line-clamp-1 mt-0.5">
                            <?= htmlspecialchars($song['nama_artis']) ?>
                        </p>
                    </div>

                    <div class="mt-2.5 pt-2 border-t border-[#1d2943] flex items-center justify-between text-[10px] text-slate-400">
                        <span class="text-sky-300 font-medium">
                            <?= htmlspecialchars(ucfirst($song['emotion'] ?? 'Bahagia')) ?>
                        </span>
                        <a href="<?= url('/login') ?>" class="text-indigo-400 hover:text-indigo-300 font-bold">
                            Rating ★
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- 4. STEP-BY-STEP WORKFLOW -->
    <section class="p-8 sm:p-12 rounded-3xl bg-[#0f172a] border border-[#1f2d4a] space-y-8">
        <div class="text-center max-w-xl mx-auto space-y-2">
            <span class="text-xs font-bold text-indigo-400 uppercase tracking-widest">Langkah Cepat</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                Bagaimana Cara Kerjanya?
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative">
            <div class="p-6 rounded-2xl bg-[#0b0f19] border border-[#1e2a44] space-y-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-black text-base border border-indigo-500/20">
                    1
                </div>
                <h4 class="font-bold text-white text-base">Daftar Akun Baru</h4>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Buat akun gratis dalam hitungan detik dan pilih genre favorit pertamamu pada proses onboarding.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-[#0b0f19] border border-[#1e2a44] space-y-3">
                <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-black text-base border border-amber-500/20">
                    2
                </div>
                <h4 class="font-bold text-white text-base">Beri Rating ★ 4 atau 5</h4>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Dengarkan sampel lagu di dashboard. Berikan rating 4 atau 5 bintang pada lagu-lagu yang benar-benar kamu nikmati.
                </p>
            </div>

            <div class="p-6 rounded-2xl bg-[#0b0f19] border border-[#1e2a44] space-y-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-black text-base border border-emerald-500/20">
                    3
                </div>
                <h4 class="font-bold text-white text-base">Rekomendasi Terarah</h4>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Sistem langsung menyajikan lagu-lagu se-genre dari rating tinggi tersebut secara otomatis dan terus diperbarui.
                </p>
            </div>
        </div>
    </section>

    <!-- 5. FAQ (PERTANYAAN UMUM) -->
    <section class="max-w-3xl mx-auto space-y-6">
        <div class="text-center space-y-2">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                Pertanyaan yang Sering Diajukan
            </h2>
            <p class="text-xs sm:text-sm text-slate-400">
                Punya pertanyaan tentang cara kerja web ini? Simak rincian berikut.
            </p>
        </div>

        <div class="space-y-3">
            <details class="group p-5 rounded-2xl bg-[#10172a] border border-[#1f2d4a] transition open:border-indigo-500/50">
                <summary class="flex items-center justify-between cursor-pointer font-bold text-sm text-white select-none">
                    <span>Bagaimana algoritma rekomendasi memilih lagu untuk saya?</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform"></i>
                </summary>
                <p class="mt-3 text-xs sm:text-sm text-slate-400 leading-relaxed">
                    Sistem mendeteksi genre lagu yang pernah Anda beri rating 4 bintang atau 5 bintang. Rekomendasi yang disajikan kemudian hanya mengambil lagu-lagu dari genre tersebut yang belum pernah Anda beri rating, diurutkan dari skor kecocokan tertinggi.
                </p>
            </details>

            <details class="group p-5 rounded-2xl bg-[#10172a] border border-[#1f2d4a] transition open:border-indigo-500/50">
                <summary class="flex items-center justify-between cursor-pointer font-bold text-sm text-white select-none">
                    <span>Apakah pencarian lirik bisa menemukan lagu jika judulnya tidak saya ingat?</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform"></i>
                </summary>
                <p class="mt-3 text-xs sm:text-sm text-slate-400 leading-relaxed">
                    Bisa! Sistem dilengkapi mesin pencarian semantik TF-IDF yang menganalisis seluruh teks lirik lagu dan reff. Cukup masukkan beberapa kata atau penggalan lirik yang Anda ingat.
                </p>
            </details>

            <details class="group p-5 rounded-2xl bg-[#10172a] border border-[#1f2d4a] transition open:border-indigo-500/50">
                <summary class="flex items-center justify-between cursor-pointer font-bold text-sm text-white select-none">
                    <span>Dari mana sumber pemutar audio dan gambar cover album?</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 group-open:rotate-180 transition-transform"></i>
                </summary>
                <p class="mt-3 text-xs sm:text-sm text-slate-400 leading-relaxed">
                    Cover album dan sampel audio didapatkan secara resmi melalui integrasi katalog streaming Spotify Web API dan katalog resmi beresolusi tinggi (HD).
                </p>
            </details>
        </div>
    </section>

    <!-- 6. FINAL CALL TO ACTION (Luxury Banner) -->
    <section class="relative rounded-3xl bg-gradient-to-r from-indigo-900/60 via-[#131b31] to-sky-950/60 border border-indigo-500/30 p-8 sm:p-14 text-center space-y-6 shadow-2xl overflow-hidden">
        <div class="max-w-xl mx-auto space-y-3 relative z-10">
            <h2 class="text-2xl sm:text-4xl font-black text-white tracking-tight">
                Mulai Eksplorasi Musikmu Hari Ini.
            </h2>
            <p class="text-xs sm:text-sm text-slate-300 font-normal">
                Bergabunglah dan temukan lagu-lagu bermakna yang selaras dengan selera dan suasana hatimu.
            </p>
            <div class="pt-2">
                <a 
                    href="<?= is_auth() ? url('/dashboard') : url('/register') ?>" 
                    class="inline-flex items-center space-x-2 px-8 py-3.5 rounded-2xl bg-white hover:bg-slate-100 text-slate-950 font-bold text-sm shadow-xl transition transform hover:scale-105 duration-200"
                >
                    <span><?= is_auth() ? 'Buka Dashboard Sekarang' : 'Daftar Sekarang — Gratis' ?></span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        </div>
    </section>

</div>

<!-- Client-side filter script for showcase -->
<script>
    function filterShowcase(genre) {
        const cards = document.querySelectorAll('.showcase-card');
        const buttons = document.querySelectorAll('.genre-filter-btn');

        // Update button active state
        buttons.forEach(btn => {
            btn.classList.remove('bg-indigo-600', 'text-white');
            btn.classList.add('bg-[#131d33]', 'text-slate-300', 'border', 'border-[#23355a]');
        });

        event.target.classList.remove('bg-[#131d33]', 'text-slate-300', 'border', 'border-[#23355a]');
        event.target.classList.add('bg-indigo-600', 'text-white');

        // Filter cards
        cards.forEach(card => {
            const cardGenre = card.getAttribute('data-genre');
            if (genre === 'all' || cardGenre === genre) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>

<?php require __DIR__ . '/layouts/footer.php'; ?>
