<?php
// resources/views/user/dashboard.php
require __DIR__ . '/../layouts/header.php';
?>

<div class="space-y-8">
    <!-- Hero Banner with Quick Search -->
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#11192e] via-[#15223e] to-[#1a2c50] border border-[#23355a] text-white p-6 sm:p-10 shadow-2xl">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center space-x-2 px-3.5 py-1 rounded-full text-xs font-semibold bg-indigo-500/15 text-indigo-300 border border-indigo-500/30 mb-4 backdrop-blur-md">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-sky-400"></i>
                <span>Sistem Rekomendasi Musik Hybrid</span>
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight mb-2">
                Halo, <?= htmlspecialchars($user['nama']) ?>! 👋
            </h1>
            <p class="text-sm sm:text-base text-slate-300 mb-6 font-normal">
                Temukan lagu yang menyentuh hatimu lewat potongan lirik atau jelajahi lagu rekomendasi yang disesuaikan khusus dengan preferensimu.
            </p>

            <!-- Search Bar Inline -->
            <form action="<?= url('/search/lyric') ?>" method="POST" class="flex items-center gap-2 max-w-xl">
                <?= csrf_field() ?>
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input 
                        type="text" 
                        name="query" 
                        required 
                        placeholder="Cari judul lagu, penyanyi, atau penggalan lirik... (misal: 'Judika', 'Komang', atau 'runtuh')" 
                        class="w-full pl-11 pr-4 py-3 bg-[#0b0f19] border border-[#23355a] rounded-2xl text-slate-100 placeholder-slate-400 text-sm focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 shadow-inner transition"
                    >
                </div>
                <button 
                    type="submit" 
                    class="px-6 py-3 rounded-2xl bg-gradient-to-r from-indigo-600 to-sky-500 hover:from-indigo-500 hover:to-sky-400 text-white font-bold text-sm transition shadow-lg shadow-indigo-500/20 flex items-center space-x-2"
                >
                    <span>Cari</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
        </div>

        <!-- Ambient decorative shapes -->
        <div class="absolute -right-10 -bottom-10 w-80 h-80 bg-indigo-600/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute right-40 -top-10 w-60 h-60 bg-sky-500/10 rounded-full blur-3xl pointer-events-none"></div>
    </div>

    <!-- Quick User Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center border border-amber-500/20">
                <i data-lucide="star" class="w-6 h-6 fill-current"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-white"><?= $stats['total'] ?></div>
                <div class="text-xs text-slate-400 font-medium">Lagu Dinilai</div>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-brand-500/10 text-brand-400 flex items-center justify-center border border-brand-500/20">
                <i data-lucide="award" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-white"><?= $stats['avg'] ?> <span class="text-xs text-slate-400 font-normal">/ 5.0</span></div>
                <div class="text-xs text-slate-400 font-medium">Rata-Rata Rating Anda</div>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center border border-purple-500/20">
                <i data-lucide="disc" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-sm font-bold text-white line-clamp-1"><?= htmlspecialchars($user['genre_favorit'] ?? 'Belum dipilih') ?></div>
                <div class="text-xs text-slate-400 font-medium">Genre Favorit Anda</div>
            </div>
        </div>
    </div>

    <!-- Interactive Mood Question & Picker -->
    <div class="rounded-3xl bg-gradient-to-r from-[#121c33] via-[#152342] to-[#1a2d52] border border-[#23355a] p-5 sm:p-6 shadow-xl relative overflow-hidden">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-sky-500/15 text-sky-300 border border-sky-500/30 mb-2 backdrop-blur-md">
                    <i data-lucide="smile" class="w-3.5 h-3.5 text-sky-400"></i>
                    <span>Rekomendasi Sesuai Mood</span>
                </span>
                <h3 class="text-xl sm:text-2xl font-black text-white tracking-tight">Bagaimana Mood-mu Hari Ini?</h3>
                <p class="text-xs sm:text-sm text-slate-300 mt-1">
                    Pilih perasaanmu dan sistem akan mencarikan lagu yang paling cocok dengan suasana hatimu.
                </p>
            </div>

            <!-- Mood Buttons (Sesuai Label Emosi Dataset) -->
            <div class="flex flex-wrap items-center gap-2">
                <!-- Semua Mood -->
                <a href="<?= url('/dashboard') ?>" class="px-4 py-2.5 rounded-2xl text-xs font-bold transition flex items-center space-x-2 <?= empty($activeMood) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/30 ring-2 ring-indigo-400/50' : 'bg-[#0b0f19] text-slate-300 hover:bg-[#18243e] border border-[#23355a]' ?>">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5 text-indigo-300"></i>
                    <span>Semua</span>
                </a>

                <!-- Bahagia -->
                <a href="<?= url('/dashboard?mood=bahagia') ?>" class="px-4 py-2.5 rounded-2xl text-xs font-bold transition flex items-center space-x-2 <?= ($activeMood === 'bahagia') ? 'bg-emerald-500 text-slate-950 shadow-lg shadow-emerald-500/30 ring-2 ring-emerald-300 font-extrabold' : 'bg-[#0b0f19] text-emerald-300 hover:bg-emerald-950/40 border border-emerald-500/30' ?>">
                    <span class="text-base">😊</span>
                    <span>Bahagia</span>
                </a>

                <!-- Sedih -->
                <a href="<?= url('/dashboard?mood=sedih') ?>" class="px-4 py-2.5 rounded-2xl text-xs font-bold transition flex items-center space-x-2 <?= ($activeMood === 'sedih') ? 'bg-sky-500 text-slate-950 shadow-lg shadow-sky-500/30 ring-2 ring-sky-300 font-extrabold' : 'bg-[#0b0f19] text-sky-300 hover:bg-sky-950/40 border border-sky-500/30' ?>">
                    <span class="text-base">😢</span>
                    <span>Sedih</span>
                </a>

                <!-- Marah -->
                <a href="<?= url('/dashboard?mood=marah') ?>" class="px-4 py-2.5 rounded-2xl text-xs font-bold transition flex items-center space-x-2 <?= ($activeMood === 'marah') ? 'bg-rose-500 text-white shadow-lg shadow-rose-500/30 ring-2 ring-rose-300 font-extrabold' : 'bg-[#0b0f19] text-rose-300 hover:bg-rose-950/40 border border-rose-500/30' ?>">
                    <span class="text-base">😡</span>
                    <span>Marah</span>
                </a>

                <!-- Takut -->
                <a href="<?= url('/dashboard?mood=takut') ?>" class="px-4 py-2.5 rounded-2xl text-xs font-bold transition flex items-center space-x-2 <?= ($activeMood === 'takut') ? 'bg-purple-500 text-white shadow-lg shadow-purple-500/30 ring-2 ring-purple-300 font-extrabold' : 'bg-[#0b0f19] text-purple-300 hover:bg-purple-950/40 border border-purple-500/30' ?>">
                    <span class="text-base">😨</span>
                    <span>Takut</span>
                </a>
            </div>
        </div>
        <div class="absolute -right-8 -bottom-8 w-40 h-40 bg-sky-500/10 rounded-full blur-2xl pointer-events-none"></div>
    </div>

    <!-- Widget Rekomendasi Khusus -->
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <div class="flex items-center space-x-2">
                    <h2 class="text-xl sm:text-2xl font-bold text-white tracking-tight">
                        <?php if ($activeMood): ?>
                            Rekomendasi Mood: <span class="capitalize text-sky-400"><?= htmlspecialchars($activeMood) ?></span>
                        <?php else: ?>
                            Rekomendasi Untukmu
                        <?php endif; ?>
                    </h2>
                </div>
                <p class="text-xs text-slate-400 mt-1">
                    <?php if ($activeMood): ?>
                        Lagu-lagu pilihan beremosi <span class="font-semibold text-slate-200 capitalize"><?= htmlspecialchars($activeMood) ?></span> yang diprioritaskan dari artis rating terbaikmu & genre favorit.
                    <?php else: ?>
                        Disesuaikan dengan artis rating terbaikmu & preferensi genre musikmu.
                    <?php endif; ?>
                </p>
            </div>
            <a href="<?= url('/recommendations' . ($activeMood ? '?mood=' . urlencode($activeMood) : '')) ?>" class="text-xs font-semibold text-brand-400 hover:text-brand-300 flex items-center space-x-1">
                <span>Lihat Semua</span>
                <i data-lucide="chevron-right" class="w-4 h-4"></i>
            </a>
        </div>

        <?php if (!empty($recommendations)): ?>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                <?php foreach ($recommendations as $recSong): ?>
                    <?php 
                        $song = $recSong;
                        $skor = $recSong['s_final'] ?? $recSong['skor'];
                        $label = $recSong['label'];
                        require __DIR__ . '/../components/song_card.php';
                    ?>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-8 rounded-2xl bg-slate-900 border border-slate-800 text-center text-slate-400 text-sm">
                Belum ada rekomendasi baru. Berikan beberapa rating lagu di bawah ini untuk mengaktifkan mesin rekomendasi!
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
