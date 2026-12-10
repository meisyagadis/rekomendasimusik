<?php
// resources/views/admin/statistik.php
require __DIR__ . '/../layouts/header.php';
?>

<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Statistik & Analitik Penggunaan</h1>
            <p class="text-sm text-slate-400 mt-1">
                Laporan komprehensif lagu terpopuler, rating per genre, tren pencarian lirik, dan evaluasi akurasi model rekomendasi (RMSE).
            </p>
        </div>

        <!-- Evaluasi Rekomendasi Badge -->
        <div class="bg-slate-900 border border-slate-800 px-5 py-3 rounded-2xl flex items-center space-x-3">
            <div class="w-10 h-10 rounded-xl bg-brand-500/10 text-brand-400 flex items-center justify-center border border-brand-500/20">
                <i data-lucide="check-check" class="w-5 h-5"></i>
            </div>
            <div>
                <div class="text-xs text-slate-400 font-medium">Evaluasi Model (RMSE SVD)</div>
                <div class="text-lg font-black text-white"><?= $rmse ?> <span class="text-xs text-brand-400 font-semibold">(Akurasi Tinggi)</span></div>
            </div>
        </div>
    </div>

    <!-- Top Lagu & Rata-rata per Genre -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Top 10 Lagu Terbanyak Dinilai -->
        <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-4">
            <h3 class="font-bold text-white text-base flex items-center space-x-2">
                <i data-lucide="trophy" class="w-5 h-5 text-amber-400"></i>
                <span>Top Lagu Terpopuler (Rating Terbanyak)</span>
            </h3>

            <?php if (!empty($topSongs)): ?>
                <div class="divide-y divide-slate-800 text-xs">
                    <?php $no = 1; foreach ($topSongs as $ts): ?>
                        <div class="py-3 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <span class="font-bold text-slate-500 w-4 text-center"><?= $no++ ?></span>
                                <img 
                                    src="<?= htmlspecialchars($ts['album_cover_url'] ?? 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=80&h=80&fit=crop') ?>" 
                                    alt="<?= htmlspecialchars($ts['judul_lagu']) ?>" 
                                    class="w-10 h-10 rounded-lg object-cover bg-slate-800"
                                >
                                <div>
                                    <div class="font-bold text-white"><?= htmlspecialchars($ts['judul_lagu']) ?></div>
                                    <div class="text-slate-400"><?= htmlspecialchars($ts['nama_artis']) ?></div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-amber-400 flex items-center justify-end space-x-1">
                                    <span><?= $ts['avg_bintang'] ?></span>
                                    <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i>
                                </div>
                                <div class="text-[11px] text-slate-400"><?= $ts['total_penilai'] ?> penilai</div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="p-8 text-center text-slate-400 text-xs">Belum ada data rating lagu.</div>
            <?php endif; ?>
        </div>

        <!-- Rata-rata Rating per Genre -->
        <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-4">
            <h3 class="font-bold text-white text-base flex items-center space-x-2">
                <i data-lucide="layers" class="w-5 h-5 text-purple-400"></i>
                <span>Rata-Rata Rating per Genre Musik</span>
            </h3>

            <?php if (!empty($genreRatings)): ?>
                <div class="space-y-3 pt-2 text-xs">
                    <?php foreach ($genreRatings as $gr): ?>
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="font-semibold text-slate-200"><?= htmlspecialchars($gr['genre']) ?></span>
                                <span class="text-amber-400 font-bold"><?= $gr['avg_rating'] ?> ⭐ <span class="text-slate-500 font-normal">(<?= $gr['total_rating'] ?> rating)</span></span>
                            </div>
                            <div class="w-full bg-slate-950 rounded-full h-2.5 overflow-hidden border border-slate-800">
                                <div class="bg-gradient-to-r from-purple-500 to-brand-400 h-full rounded-full" style="width: <?= min(100, ($gr['avg_rating'] / 5) * 100) ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="p-8 text-center text-slate-400 text-xs">Belum ada data rating genre.</div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Pencarian Lirik Terbanyak (Search Logs) -->
    <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-4">
        <h3 class="font-bold text-white text-base flex items-center space-x-2">
            <i data-lucide="search" class="w-5 h-5 text-brand-400"></i>
            <span>Tren Pencarian Lirik Terbanyak (Search Logs)</span>
        </h3>

        <?php if (!empty($topSearches)): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                <?php foreach ($topSearches as $ts): ?>
                    <div class="p-3.5 rounded-xl bg-slate-950 border border-slate-800 flex items-center justify-between">
                        <div class="flex items-center space-x-2.5 overflow-hidden pr-2">
                            <i data-lucide="message-square" class="w-4 h-4 text-slate-500 flex-shrink-0"></i>
                            <span class="text-xs font-medium text-slate-200 truncate italic">"<?= htmlspecialchars($ts['query_lirik']) ?>"</span>
                        </div>
                        <span class="px-2 py-0.5 rounded text-[11px] font-bold bg-brand-500/10 text-brand-400 border border-brand-500/20 flex-shrink-0">
                            <?= $ts['frekuensi'] ?>x
                        </span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="p-8 text-center text-slate-400 text-xs">Belum ada riwayat pencarian lirik.</div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
