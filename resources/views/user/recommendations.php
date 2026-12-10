<?php
// resources/views/user/recommendations.php
require __DIR__ . '/../layouts/header.php';
?>

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-5">
        <div>
            <a href="<?= url('/dashboard') ?>" class="inline-flex items-center space-x-1.5 text-xs font-semibold text-indigo-400 hover:text-indigo-300 mb-2 transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Beranda</span>
            </a>
            <div class="flex items-center space-x-2">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                    <?php if (!empty($activeMood)): ?>
                        Rekomendasi Mood: <span class="capitalize text-sky-400"><?= htmlspecialchars($activeMood) ?></span>
                    <?php else: ?>
                        Rekomendasi Untukmu
                    <?php endif; ?>
                </h1>
            </div>
            <p class="text-sm text-slate-400 mt-1">
                <?php if (!empty($activeMood)): ?>
                    Daftar lagu beremosi <span class="font-semibold text-slate-200 capitalize"><?= htmlspecialchars($activeMood) ?></span> yang diprioritaskan dari artis rating terbaikmu & genre favorit.
                <?php else: ?>
                    Daftar lagu yang diprediksi paling cocok dengan selera musikmu, memprioritaskan karya dari artis-artis ber-rating terbaikmu agar lebih relate.
                <?php endif; ?>
            </p>
        </div>

        <div class="flex items-center space-x-3 text-xs bg-slate-900 px-4 py-2 rounded-xl border border-slate-800">
            <span class="text-slate-400 font-medium">Tingkat Match:</span>
            <span class="flex items-center space-x-1"><span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span><span class="text-slate-300">>80%</span></span>
            <span class="flex items-center space-x-1"><span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span><span class="text-slate-300">50-79%</span></span>
            <span class="flex items-center space-x-1"><span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span><span class="text-slate-300"><50%</span></span>
        </div>
    </div>

    <!-- Mood Quick Switcher -->
    <div class="flex flex-wrap items-center gap-2 pt-1">
        <span class="text-xs font-semibold text-slate-400 mr-1 flex items-center space-x-1">
            <i data-lucide="smile" class="w-3.5 h-3.5 text-sky-400"></i>
            <span>Pilih Mood:</span>
        </span>
        <a href="<?= url('/recommendations') ?>" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center space-x-1.5 <?= empty($activeMood) ? 'bg-indigo-600 text-white shadow-md' : 'bg-[#121c33] text-slate-300 hover:bg-[#1a294d] border border-[#23355a]' ?>">
            <span>Semua Mood</span>
        </a>
        <a href="<?= url('/recommendations?mood=bahagia') ?>" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center space-x-1.5 <?= ($activeMood === 'bahagia') ? 'bg-emerald-500 text-slate-950 font-black shadow-md' : 'bg-[#121c33] text-emerald-300 hover:bg-emerald-950/40 border border-emerald-500/30' ?>">
            <span>😊 Bahagia</span>
        </a>
        <a href="<?= url('/recommendations?mood=sedih') ?>" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center space-x-1.5 <?= ($activeMood === 'sedih') ? 'bg-sky-500 text-slate-950 font-black shadow-md' : 'bg-[#121c33] text-sky-300 hover:bg-sky-950/40 border border-sky-500/30' ?>">
            <span>😢 Sedih</span>
        </a>
        <a href="<?= url('/recommendations?mood=marah') ?>" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center space-x-1.5 <?= ($activeMood === 'marah') ? 'bg-rose-500 text-white font-black shadow-md' : 'bg-[#121c33] text-rose-300 hover:bg-rose-950/40 border border-rose-500/30' ?>">
            <span>😡 Marah</span>
        </a>
        <a href="<?= url('/recommendations?mood=takut') ?>" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition flex items-center space-x-1.5 <?= ($activeMood === 'takut') ? 'bg-purple-500 text-white font-black shadow-md' : 'bg-[#121c33] text-purple-300 hover:bg-purple-950/40 border border-purple-500/30' ?>">
            <span>😨 Takut</span>
        </a>
    </div>

    <?php if (!empty($items)): ?>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
            <?php foreach ($items as $recSong): ?>
                <?php 
                    $song = $recSong;
                    $skor = $recSong['s_final'] ?? $recSong['skor'];
                    $label = $recSong['label'];
                    require __DIR__ . '/../components/song_card.php';
                ?>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="p-12 text-center rounded-2xl bg-slate-900 border border-slate-800 space-y-3">
            <i data-lucide="music-4" class="w-10 h-10 text-slate-500 mx-auto"></i>
            <h3 class="text-base font-bold text-slate-200">Belum ada rekomendasi lagu</h3>
            <p class="text-xs text-slate-400 max-w-sm mx-auto">
                Silakan jelajahi katalog musik di dashboard dan beri rating pada beberapa lagu untuk membantu sistem mengenali seleramu.
            </p>
            <a href="<?= url('/dashboard') ?>" class="inline-block mt-3 px-4 py-2 bg-brand-500 text-slate-950 text-xs font-bold rounded-xl hover:bg-brand-400 transition">
                Kembali ke Dashboard
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
