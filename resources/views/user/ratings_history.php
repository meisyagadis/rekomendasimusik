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
                <span id="historyTotalRated" class="font-bold text-white ml-1"><?= $stats['total'] ?></span>
            </div>
            <span class="text-slate-700">|</span>
            <div>
                <span class="text-xs text-slate-400">Rata-rata:</span>
                <span class="font-bold text-amber-400 ml-1"><span id="historyAvgRating"><?= $stats['avg'] ?></span> ⭐</span>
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
                            <th scope="col" class="px-6 py-4">Rating Saya <span class="text-[10px] font-normal normal-case text-slate-500">(klik bintang untuk ubah)</span></th>
                            <th scope="col" class="px-6 py-4">Waktu Dinilai</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        <?php foreach ($ratings as $r): ?>
                            <?php $coverUrl = $r['album_cover_url'] ?? 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=100&h=100&fit=crop'; ?>
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="px-6 py-4 flex items-center space-x-3">
                                    <img 
                                        src="<?= htmlspecialchars($coverUrl) ?>" 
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
                                    <div class="flex items-center space-x-0.5" id="history-stars-<?= (int)$r['id_rating'] ?>">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <button
                                                type="button"
                                                data-star="<?= $i ?>"
                                                onclick="updateHistoryRating(<?= (int)$r['id_rating'] ?>, <?= (int)$r['id_song'] ?>, <?= $i ?>)"
                                                class="p-0.5 rounded cursor-pointer hover:scale-125 transition-transform <?= $i <= (int)$r['rating_val'] ? 'text-amber-400' : 'text-slate-700 hover:text-amber-400' ?>"
                                                title="Ubah rating ke <?= $i ?> bintang"
                                            >
                                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                            </button>
                                        <?php endfor; ?>
                                        <span id="history-score-<?= (int)$r['id_rating'] ?>" class="ml-2 text-xs font-bold text-slate-200"><?= (int)$r['rating_val'] ?>.0</span>
                                    </div>
                                </td>
                                <td id="history-updated-<?= (int)$r['id_rating'] ?>" class="px-6 py-4 text-xs text-slate-400">
                                    <?= date('d M Y, H:i', strtotime($r['updated_at'])) ?>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <button 
                                        onclick='playAudio(<?= json_encode($r['preview_url'] ?? '', JSON_HEX_APOS | JSON_HEX_QUOT) ?>, <?= json_encode($r['spotify_track_id'] ?? '', JSON_HEX_APOS | JSON_HEX_QUOT) ?>, <?= json_encode($r['judul_lagu'], JSON_HEX_APOS | JSON_HEX_QUOT) ?>, <?= json_encode($r['nama_artis'], JSON_HEX_APOS | JSON_HEX_QUOT) ?>, <?= json_encode($coverUrl, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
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

<script>
function updateHistoryRating(idRating, idSong, ratingVal) {
    const container = document.getElementById('history-stars-' + idRating);
    if (!container || container.dataset.loading === '1') return;
    container.dataset.loading = '1';

    const formData = new FormData();
    formData.append('id_song', idSong);
    formData.append('rating_val', ratingVal);

    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    fetch('<?= url("/ratings") ?>', {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': csrfMeta ? csrfMeta.getAttribute('content') : ''
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            const buttons = container.querySelectorAll('button[data-star]');
            buttons.forEach(btn => {
                const starNum = parseInt(btn.getAttribute('data-star'), 10);
                if (starNum <= ratingVal) {
                    btn.classList.add('text-amber-400');
                    btn.classList.remove('text-slate-700');
                } else {
                    btn.classList.remove('text-amber-400');
                    btn.classList.add('text-slate-700');
                }
            });

            const scoreEl = document.getElementById('history-score-' + idRating);
            if (scoreEl) scoreEl.textContent = ratingVal + '.0';

            const updatedEl = document.getElementById('history-updated-' + idRating);
            if (updatedEl) updatedEl.textContent = 'Baru saja';

            if (data.stats) {
                const totalEl = document.getElementById('historyTotalRated');
                const avgEl = document.getElementById('historyAvgRating');
                if (totalEl && data.stats.total !== undefined) totalEl.textContent = data.stats.total;
                if (avgEl && data.stats.avg !== undefined) avgEl.textContent = data.stats.avg;
            }

            if (typeof showToast === 'function') {
                showToast('⭐ Rating diperbarui menjadi ' + ratingVal + ' bintang!');
            }
        } else if (typeof showToast === 'function') {
            showToast('❌ ' + (data.message || 'Gagal memperbarui rating'));
        }
    })
    .catch(err => {
        console.error(err);
        if (typeof showToast === 'function') {
            showToast('❌ Terjadi kesalahan saat memperbarui rating');
        }
    })
    .finally(() => {
        container.dataset.loading = '0';
    });
}
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
