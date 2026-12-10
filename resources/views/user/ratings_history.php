<?php
// resources/views/user/ratings_history.php
require __DIR__ . '/../layouts/header.php';
?>

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Riwayat Rating Lagu Saya</h1>
            <p class="text-sm text-slate-400 mt-1">
                Koleksi lagu yang telah kamu beri peringkat. Ratingmu digunakan untuk mempersonalisasi rekomendasi.
            </p>
        </div>

        <div class="flex items-center space-x-4 bg-slate-900 border border-slate-800 px-4 py-2 rounded-2xl">
            <div>
                <span class="text-xs text-slate-400">Total Dinilai:</span>
                <span class="font-bold text-white ml-1"><?= $stats['total'] ?></span>
            </div>
            <span class="text-slate-700">|</span>
            <div>
                <span class="text-xs text-slate-400">Rata-rata:</span>
                <span class="font-bold text-amber-400 ml-1"><?= $stats['avg'] ?> ⭐</span>
            </div>
        </div>
    </div>

    <?php if (!empty($ratings)): ?>
        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950/80 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                        <tr>
                            <th scope="col" class="px-6 py-4">Lagu</th>
                            <th scope="col" class="px-6 py-4">Genre</th>
                            <th scope="col" class="px-6 py-4">Rating Saya</th>
                            <th scope="col" class="px-6 py-4">Waktu Dinilai</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        <?php foreach ($ratings as $r): ?>
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="px-6 py-4 flex items-center space-x-3">
                                    <img 
                                        src="<?= htmlspecialchars($r['album_cover_url'] ?? 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=100&h=100&fit=crop') ?>" 
                                        alt="<?= htmlspecialchars($r['judul_lagu']) ?>" 
                                        class="w-12 h-12 rounded-xl object-cover bg-slate-800 shadow-md"
                                    >
                                    <div>
                                        <div class="font-bold text-white"><?= htmlspecialchars($r['judul_lagu']) ?></div>
                                        <div class="text-xs text-slate-400"><?= htmlspecialchars($r['nama_artis']) ?></div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2 py-0.5 rounded text-xs bg-slate-800 text-slate-300 border border-slate-700/60">
                                        <?= htmlspecialchars($r['genre'] ?? '-') ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center text-amber-400 space-x-0.5">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i data-lucide="star" class="w-4 h-4 <?= $i <= $r['rating_val'] ? 'fill-current' : 'text-slate-700' ?>"></i>
                                        <?php endfor; ?>
                                        <span class="ml-1.5 text-xs font-bold text-slate-200"><?= $r['rating_val'] ?>.0</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-400">
                                    <?= date('d M Y, H:i', strtotime($r['updated_at'])) ?>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <button 
                                        onclick="playAudio('<?= htmlspecialchars($r['preview_url'] ?? '') ?>', '<?= htmlspecialchars($r['spotify_track_id'] ?? '') ?>', '<?= htmlspecialchars(addslashes($r['judul_lagu'])) ?>', '<?= htmlspecialchars(addslashes($r['nama_artis'])) ?>')"
                                        class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-brand-400 transition"
                                        title="Dengarkan Audio"
                                    >
                                        <i data-lucide="play" class="w-4 h-4 fill-current"></i>
                                    </button>
                                    <form action="<?= url('/ratings/' . $r['id_rating']) ?>" method="POST" class="inline" onsubmit="return confirm('Hapus rating untuk lagu ini?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="_method" value="DELETE">
                                        <button type="submit" class="p-2 rounded-lg bg-slate-800 hover:bg-rose-950/60 text-slate-400 hover:text-rose-400 transition" title="Hapus Rating">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <div class="p-12 text-center rounded-2xl bg-slate-900 border border-slate-800 space-y-3">
            <i data-lucide="star-off" class="w-10 h-10 text-slate-500 mx-auto"></i>
            <h3 class="text-base font-bold text-slate-200">Kamu belum pernah memberi rating</h3>
            <p class="text-xs text-slate-400 max-w-sm mx-auto">
                Beri bintang 1-5 pada lagu yang kamu dengarkan di Dashboard untuk membangun riwayat seleramu!
            </p>
            <a href="<?= url('/dashboard') ?>" class="inline-block mt-3 px-4 py-2 bg-brand-500 text-slate-950 text-xs font-bold rounded-xl hover:bg-brand-400 transition">
                Ke Dashboard & Beri Rating
            </a>
        </div>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
