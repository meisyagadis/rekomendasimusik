<?php
// resources/views/admin/dashboard.php
require __DIR__ . '/../layouts/header.php';
?>

<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-5">
        <div>
            <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-purple-900/30 text-purple-300 border border-purple-700/40 mb-2">
                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                <span>Panel Administrator MusicRec</span>
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Ringkasan Sistem & Performa</h1>
            <p class="text-sm text-slate-400 mt-1">Pemantauan data pengguna, katalog lagu, interaksi rating, dan dataset</p>
        </div>

        <div class="flex items-center space-x-3">
            <a href="<?= url('/admin/dataset') ?>" class="px-4 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-400 text-slate-950 font-bold text-xs transition shadow-lg shadow-brand-500/20 flex items-center space-x-2">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                <span>Sinkronisasi Dataset</span>
            </a>
            <a href="<?= url('/admin/users/create') ?>" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-100 font-semibold text-xs border border-slate-700 transition flex items-center space-x-2">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Tambah Pengguna</span>
            </a>
        </div>
    </div>

    <!-- Stat Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center border border-blue-500/20">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-white"><?= $totalUsers ?></div>
                <div class="text-xs text-slate-400 font-medium">Total Pengguna Terdaftar</div>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center border border-emerald-500/20">
                <i data-lucide="music" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-white"><?= $totalSongs ?></div>
                <div class="text-xs text-slate-400 font-medium">Total Katalog Lagu</div>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center border border-amber-500/20">
                <i data-lucide="star" class="w-6 h-6 fill-current"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-white"><?= $ratingStats['total'] ?></div>
                <div class="text-xs text-slate-400 font-medium">Total Rating Diberikan</div>
            </div>
        </div>

        <div class="p-5 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-center space-x-4">
            <div class="w-12 h-12 rounded-xl bg-purple-500/10 text-purple-400 flex items-center justify-center border border-purple-500/20">
                <i data-lucide="bar-chart-3" class="w-6 h-6"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-white"><?= $ratingStats['avg'] ?> <span class="text-xs text-slate-400 font-normal">/ 5.0</span></div>
                <div class="text-xs text-slate-400 font-medium">Rata-Rata Rating Global</div>
            </div>
        </div>
    </div>

    <!-- Rating Distribution & Recent Syncs -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Distribusi Bintang -->
        <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-4">
            <h3 class="font-bold text-white text-base flex items-center space-x-2">
                <i data-lucide="pie-chart" class="w-5 h-5 text-amber-400"></i>
                <span>Distribusi Penilaian Bintang (1 - 5)</span>
            </h3>

            <div class="space-y-3 pt-2">
                <?php 
                    $maxDist = max(1, max($ratingStats['distribution']));
                    for ($star = 5; $star >= 1; $star--): 
                        $count = $ratingStats['distribution'][$star] ?? 0;
                        $pct = round(($count / max(1, $ratingStats['total'])) * 100);
                        $barPct = round(($count / $maxDist) * 100);
                ?>
                    <div class="flex items-center space-x-3 text-xs">
                        <div class="flex items-center w-16 text-amber-400 font-bold space-x-1">
                            <span><?= $star ?></span>
                            <i data-lucide="star" class="w-3.5 h-3.5 fill-current"></i>
                        </div>
                        <div class="flex-1 bg-slate-950 rounded-full h-3 overflow-hidden border border-slate-800">
                            <div class="bg-gradient-to-r from-amber-500 to-emerald-400 h-full rounded-full transition-all duration-500" style="width: <?= $barPct ?>%"></div>
                        </div>
                        <div class="w-14 text-right text-slate-400 font-medium">
                            <?= $count ?> (<?= $pct ?>%)
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>

        <!-- Riwayat Sinkronisasi Terbaru -->
        <div class="p-6 rounded-2xl bg-slate-900 border border-slate-800 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-white text-base flex items-center space-x-2">
                    <i data-lucide="activity" class="w-5 h-5 text-brand-400"></i>
                    <span>Aktivitas Sinkronisasi Dataset Terkini</span>
                </h3>
                <a href="<?= url('/admin/dataset') ?>" class="text-xs text-brand-400 hover:underline font-semibold">Semua Log</a>
            </div>

            <?php if (!empty($recentSyncs)): ?>
                <div class="divide-y divide-slate-800 text-xs">
                    <?php foreach ($recentSyncs as $sl): ?>
                        <div class="py-3 flex items-center justify-between">
                            <div>
                                <div class="font-bold text-white uppercase tracking-wider"><?= htmlspecialchars($sl['sumber']) ?></div>
                                <div class="text-slate-400 mt-0.5">Oleh: <?= htmlspecialchars($sl['nama_admin'] ?? 'System') ?> • <?= date('d M H:i', strtotime($sl['mulai_at'])) ?></div>
                            </div>
                            <div class="text-right">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase <?= $sl['status'] === 'sukses' ? 'bg-emerald-950/60 text-emerald-400 border border-emerald-800' : 'bg-amber-950/60 text-amber-400 border border-amber-800' ?>">
                                    <?= $sl['status'] ?>
                                </span>
                                <div class="text-slate-400 mt-1"><?= $sl['berhasil'] ?> berhasil / <?= $sl['total_baris'] ?> total</div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="p-8 text-center text-slate-400 text-xs">
                    Belum ada riwayat sinkronisasi dataset.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
