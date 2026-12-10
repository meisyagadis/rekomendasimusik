<?php
// resources/views/user/search.php
require __DIR__ . '/../layouts/header.php';
?>

<div class="space-y-8">
    <!-- Header & Search Input Box -->
    <div class="max-w-3xl mx-auto text-center space-y-4">
        <div class="inline-flex p-3 rounded-2xl bg-brand-500/10 text-brand-400 mb-1 border border-brand-500/20">
            <i data-lucide="sparkles" class="w-8 h-8"></i>
        </div>
        <h1 class="text-3xl font-extrabold text-white tracking-tight">Pencarian Lagu & Lirik</h1>
        <p class="text-sm text-slate-400 max-w-xl mx-auto">
            Cari lagu favoritmu berdasarkan <b>Judul Lagu</b>, <b>Nama Artis / Penyanyi</b>, maupun <b>Potongan
                Lirik</b> yang kamu ingat.
        </p>

        <form action="<?= url('/search/lyric') ?>" method="POST" class="pt-4 flex items-center gap-2">
            <?= csrf_field() ?>
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </span>
                <input type="text" name="query" required value="<?= htmlspecialchars($query ?? '') ?>"
                    placeholder="Ketik judul lagu, nama penyanyi, atau lirik... (misal: 'Shape of You', 'Queen', atau 'merasa rapuh')"
                    class="w-full pl-12 pr-4 py-3.5 bg-slate-900 border border-slate-700 rounded-2xl text-slate-100 placeholder-slate-400 text-sm focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 shadow-xl transition">
            </div>
            <button type="submit"
                class="px-6 py-3.5 rounded-2xl bg-gradient-to-r from-brand-600 to-sky-500 hover:from-brand-500 hover:to-sky-400 text-white font-bold text-sm transition shadow-lg shadow-brand-500/25 flex items-center space-x-2">
                <span>Temukan Lagu</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </form>
    </div>

    <!-- Search Results Section -->
    <?php if (!empty($query)): ?>
        <section class="space-y-4 pt-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-800 pb-3">
                <div class="text-sm text-slate-300">
                    Menampilkan <span class="font-bold text-brand-400"><?= count($results) ?></span> lagu yang cocok untuk:
                    <span class="italic text-white">"<?= htmlspecialchars($query) ?>"</span>
                </div>
                <div class="flex flex-wrap items-center gap-3 text-xs text-slate-400">
                    <span
                        class="flex items-center space-x-1.5 px-2 py-0.5 rounded bg-indigo-950/80 border border-indigo-700/50 text-indigo-300">
                        <i data-lucide="database" class="w-3 h-3 text-indigo-400"></i>
                        <span>Dataset (Dengan Skor Akurasi)</span>
                    </span>
                    <span
                        class="flex items-center space-x-1.5 px-2 py-0.5 rounded bg-emerald-950/80 border border-emerald-700/50 text-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span>Spotify API (Katalog Global)</span>
                    </span>
                </div>
            </div>

            <?php if (!empty($results)): ?>
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    <?php foreach ($results as $resSong): ?>
                        <?php
                        $song = $resSong;
                        $skor = $resSong['skor'];
                        $label = $resSong['label'];
                        require __DIR__ . '/../components/song_card.php';
                        ?>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="p-12 text-center rounded-2xl bg-slate-900 border border-slate-800 space-y-3">
                    <div class="w-12 h-12 rounded-full bg-slate-800 text-slate-400 flex items-center justify-center mx-auto">
                        <i data-lucide="search-x" class="w-6 h-6"></i>
                    </div>
                    <h3 class="text-base font-bold text-slate-200">Tidak ada lagu yang cocok</h3>
                    <p class="text-xs text-slate-400 max-w-sm mx-auto">
                        Coba gunakan kata kunci atau penggalan lirik lain yang lebih spesifik.
                    </p>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>