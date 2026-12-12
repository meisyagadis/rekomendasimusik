<?php
// resources/views/admin/dataset.php
require __DIR__ . '/../layouts/header.php';
?>

<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Sinkronisasi Dataset & Spotify</h1>
            <p class="text-sm text-slate-400 mt-1">
                Katalog musik: <span class="font-bold text-brand-400"><?= $totalSongs ?></span> lagu tersimpan di database lokal (`db_musik`).
            </p>
        </div>

        <!-- Tombol Aksi: Download Template, Upload CSV & Sync -->
        <div class="flex flex-wrap items-center gap-3">
            <!-- Tombol Download Template CSV -->
            <a 
                href="<?= url('/admin/dataset/template') ?>" 
                class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-emerald-400 font-semibold text-xs border border-emerald-500/30 transition flex items-center space-x-2 shadow-md"
            >
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Unduh Template CSV</span>
            </a>

            <!-- Tombol Upload File CSV Baru -->
            <button 
                onclick="document.getElementById('modalUploadCSV').classList.remove('hidden')" 
                class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-white font-semibold text-xs border border-slate-700 transition flex items-center space-x-2 shadow-md hover:border-slate-600"
            >
                <i data-lucide="upload-cloud" class="w-4 h-4 text-blue-400"></i>
                <span>Unggah File CSV</span>
            </button>

            <!-- Tombol Jalankan Sync CSV -->
            <form id="formSyncCSV" action="<?= url('/admin/dataset/sync') ?>" method="POST" class="inline" onsubmit="return handleSyncSubmit(event)">
                <?= csrf_field() ?>
                <input type="hidden" name="sumber" value="kaggle">
                <button type="submit" id="btnSyncCSV" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-brand-600 via-fuchsia-600 to-cyber-pink hover:from-brand-500 hover:to-fuchsia-500 text-white font-bold text-xs transition shadow-lg shadow-brand-500/25 flex items-center space-x-2">
                    <i data-lucide="refresh-cw" id="iconSyncCSV" class="w-4 h-4"></i>
                    <span id="textSyncCSV">Jalankan Sync File CSV</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Status Koneksi Spotify API & Dataset CSV -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Status File CSV Kaggle -->
        <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center border border-blue-500/20">
                    <i data-lucide="file-spreadsheet" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="font-bold text-white text-sm">File Dataset Kaggle (CSV)</div>
                    <div class="text-xs text-slate-400">Lokasi: <code>database/dataset/kaggle_music_dataset.csv</code></div>
                </div>
            </div>
            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-950/60 text-emerald-400 border border-emerald-800 flex items-center space-x-1">
                <i data-lucide="check" class="w-3.5 h-3.5"></i>
                <span>Tersedia</span>
            </span>
        </div>

        <!-- Status Koneksi Spotify API -->
        <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center border border-emerald-500/20">
                    <i data-lucide="radio" class="w-6 h-6"></i>
                </div>
                <div>
                    <div class="font-bold text-white text-sm">Integrasi Spotify Web API</div>
                    <div class="text-xs text-slate-400">Konfigurasi di: <code>config/spotify.php</code></div>
                </div>
            </div>
            <?php if ($isSpotifyConfigured): ?>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-950/60 text-emerald-400 border border-emerald-800 flex items-center space-x-1">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        <span>Terhubung</span>
                    </span>
                    <button onclick="document.getElementById('modalSpotifyKey').classList.remove('hidden')" class="text-xs text-slate-400 hover:text-white underline">Ubah Key</button>
                </div>
            <?php else: ?>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-950/60 text-amber-400 border border-amber-800 flex items-center space-x-1" title="Menggunakan metadata cover CDN & Player Embed Spotify">
                        <i data-lucide="info" class="w-3.5 h-3.5"></i>
                        <span>Mode Fallback / Embed</span>
                    </span>
                    <button onclick="document.getElementById('modalSpotifyKey').classList.remove('hidden')" class="px-2.5 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-slate-950 text-xs font-bold transition">Pasang API Key</button>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Informasi Alur Sinkronisasi -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 space-y-2">
            <div class="flex items-center space-x-2 text-brand-400 font-bold text-sm">
                <i data-lucide="upload-cloud" class="w-5 h-5"></i>
                <span>1. Unggah File CSV</span>
            </div>
            <p class="text-xs text-slate-400 leading-relaxed">
                Gunakan tombol <b>"Unggah File CSV"</b> untuk memasukkan file dataset baru (format CSV) langsung dari perangkat Anda.
            </p>
        </div>

        <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 space-y-2">
            <div class="flex items-center space-x-2 text-blue-400 font-bold text-sm">
                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                <span>2. Sinkronisasi Idempotent</span>
            </div>
            <p class="text-xs text-slate-400 leading-relaxed">
                Klik <b>"Jalankan Sync File CSV"</b> untuk memproses ribuan lagu ke database MySQL secara otomatis tanpa risiko data ganda.
            </p>
        </div>

        <div class="p-5 rounded-2xl bg-slate-900 border border-slate-800 space-y-2">
            <div class="flex items-center space-x-2 text-purple-400 font-bold text-sm">
                <i data-lucide="sparkles" class="w-5 h-5"></i>
                <span>3. Siap Rekomendasi & Pencarian</span>
            </div>
            <p class="text-xs text-slate-400 leading-relaxed">
                Lagu yang telah disinkronkan langsung dapat dicari liriknya dan dihitung oleh mesin rekomendasi pengguna.
            </p>
        </div>
    </div>

    <!-- Daftar Katalog Lagu (songs) dengan Fitur Cari & Hapus -->
    <div class="space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="text-lg font-bold text-white tracking-tight flex items-center space-x-2">
                <i data-lucide="music" class="w-5 h-5 text-brand-400"></i>
                <span>Katalog Lagu dalam Database (<?= $songsTotal ?? $totalSongs ?>)</span>
            </h2>

            <form action="<?= url('/admin/dataset') ?>" method="GET" class="flex items-center gap-2 max-w-sm w-full">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </span>
                    <input 
                        type="text" 
                        name="search" 
                        value="<?= htmlspecialchars($search ?? '') ?>" 
                        placeholder="Cari judul, artis, atau genre..." 
                        class="w-full pl-10 pr-4 py-2 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 placeholder-slate-400 text-xs focus:outline-none focus:border-brand-500 transition"
                    >
                </div>
                <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 transition">
                    Cari
                </button>
                <?php if (!empty($search)): ?>
                    <a href="<?= url('/admin/dataset') ?>" class="px-2.5 py-2 text-xs text-slate-400 hover:text-white">Reset</a>
                <?php endif; ?>
            </form>
        </div>

        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950/80 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                        <tr>
                            <th scope="col" class="px-6 py-4">ID</th>
                            <th scope="col" class="px-6 py-4">Lagu</th>
                            <th scope="col" class="px-6 py-4">Genre & Emosi</th>
                            <th scope="col" class="px-6 py-4">Sumber</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        <?php if (!empty($songs)): ?>
                            <?php foreach ($songs as $s): ?>
                                <?php $songCover = !empty($s['album_cover_url']) ? $s['album_cover_url'] : 'https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=100&h=100&fit=crop'; ?>
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-6 py-4 font-mono text-xs text-slate-500">#<?= (int)$s['id_song'] ?></td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center space-x-3">
                                            <img 
                                                src="<?= htmlspecialchars($songCover) ?>" 
                                                alt="<?= htmlspecialchars($s['judul_lagu']) ?>" 
                                                onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1511671782779-c97d3d27a1d4?w=100&h=100&fit=crop';"
                                                class="w-10 h-10 rounded-lg object-cover bg-slate-800 flex-shrink-0"
                                            >
                                            <div>
                                                <div class="font-bold text-white text-sm"><?= htmlspecialchars($s['judul_lagu']) ?></div>
                                                <div class="text-xs text-slate-400"><?= htmlspecialchars($s['nama_artis']) ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="px-2 py-0.5 rounded text-xs bg-slate-800 text-slate-300 border border-slate-700/60">
                                                <?= htmlspecialchars($s['genre'] ?? '-') ?>
                                            </span>
                                            <?php if (!empty($s['emotion'])): ?>
                                                <span class="px-2 py-0.5 rounded text-[11px] bg-indigo-950/60 text-indigo-300 border border-indigo-800/50 capitalize">
                                                    <?= htmlspecialchars($s['emotion']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-xs">
                                        <?php if (empty($s['lirik'])): ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-950/60 text-emerald-400 border border-emerald-800">
                                                Spotify API
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-950/60 text-indigo-300 border border-indigo-800">
                                                Dataset
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        <form action="<?= url('/admin/songs/' . (int)$s['id_song']) ?>" method="POST" class="inline" onsubmit='return confirm(<?= json_encode("Hapus lagu " . $s["judul_lagu"] . " dari database?", JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="p-2 rounded-lg bg-slate-800 hover:bg-rose-950/60 text-slate-400 hover:text-rose-400 transition" title="Hapus Lagu">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-400 text-xs">
                                    Tidak ada lagu yang ditemukan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if (($totalPages ?? 1) > 1): ?>
                <?php
                    $queryPrefix = !empty($search) ? 'search=' . urlencode($search) . '&' : '';
                    $startPage = max(1, ($page ?? 1) - 2);
                    $endPage = min($totalPages, ($page ?? 1) + 2);
                ?>
                <div class="px-6 py-4 bg-slate-950 border-t border-slate-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-400">
                    <div>Halaman <?= $page ?> dari <?= $totalPages ?></div>
                    <div class="flex items-center space-x-1">
                        <?php if ($page > 1): ?>
                            <a href="<?= url('/admin/dataset?' . $queryPrefix . 'page=' . ($page - 1)) ?>" class="px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-300 transition">Prev</a>
                        <?php endif; ?>
                        <?php if ($startPage > 1): ?>
                            <a href="<?= url('/admin/dataset?' . $queryPrefix . 'page=1') ?>" class="px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-300 transition">1</a>
                            <?php if ($startPage > 2): ?><span class="px-1 text-slate-600">...</span><?php endif; ?>
                        <?php endif; ?>
                        <?php for ($p = $startPage; $p <= $endPage; $p++): ?>
                            <a href="<?= url('/admin/dataset?' . $queryPrefix . 'page=' . $p) ?>" class="px-3 py-1.5 rounded-lg border transition <?= $p === $page ? 'bg-brand-500 border-brand-500 text-slate-950 font-bold' : 'bg-slate-900 border-slate-800 hover:bg-slate-800 text-slate-300' ?>">
                                <?= $p ?>
                            </a>
                        <?php endfor; ?>
                        <?php if ($endPage < $totalPages): ?>
                            <?php if ($endPage < $totalPages - 1): ?><span class="px-1 text-slate-600">...</span><?php endif; ?>
                            <a href="<?= url('/admin/dataset?' . $queryPrefix . 'page=' . $totalPages) ?>" class="px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-300 transition"><?= $totalPages ?></a>
                        <?php endif; ?>
                        <?php if ($page < $totalPages): ?>
                            <a href="<?= url('/admin/dataset?' . $queryPrefix . 'page=' . ($page + 1)) ?>" class="px-3 py-1.5 rounded-lg bg-slate-900 border border-slate-800 hover:bg-slate-800 text-slate-300 transition">Next</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Riwayat & Log Sinkronisasi (sync_logs) -->
    <div class="space-y-4">
        <h2 class="text-lg font-bold text-white tracking-tight flex items-center space-x-2">
            <i data-lucide="history" class="w-5 h-5 text-indigo-400"></i>
            <span>Riwayat Log Audit Sinkronisasi (sync_logs)</span>
        </h2>

        <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="bg-slate-950/80 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                        <tr>
                            <th scope="col" class="px-6 py-4">ID Sync</th>
                            <th scope="col" class="px-6 py-4">Sumber</th>
                            <th scope="col" class="px-6 py-4">Status</th>
                            <th scope="col" class="px-6 py-4">Total Baris</th>
                            <th scope="col" class="px-6 py-4">Berhasil</th>
                            <th scope="col" class="px-6 py-4">Gagal</th>
                            <th scope="col" class="px-6 py-4">Eksekutor</th>
                            <th scope="col" class="px-6 py-4">Waktu Mulai</th>
                            <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/80">
                        <?php if (!empty($logs)): ?>
                            <?php foreach ($logs as $l): ?>
                                <tr class="hover:bg-slate-800/40 transition">
                                    <td class="px-6 py-4 font-mono text-xs text-slate-500">#<?= $l['id_sync'] ?></td>
                                    <td class="px-6 py-4 uppercase font-bold text-xs tracking-wider text-slate-200"><?= htmlspecialchars($l['sumber']) ?></td>
                                    <td class="px-6 py-4">
                                        <?php if ($l['status'] === 'sukses'): ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-emerald-950/60 text-emerald-400 border border-emerald-800">
                                                Sukses
                                            </span>
                                        <?php elseif ($l['status'] === 'berjalan'): ?>
                                            <span class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-amber-950/60 text-amber-300 border border-amber-800 animate-pulse">
                                                <i data-lucide="loader-2" class="w-3 h-3 animate-spin text-amber-400"></i>
                                                <span>Berjalan</span>
                                            </span>
                                        <?php else: ?>
                                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-rose-950/60 text-rose-400 border border-rose-800">
                                                <?= $l['status'] ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-6 py-4 text-xs font-semibold text-white"><?= $l['total_baris'] ?></td>
                                    <td class="px-6 py-4 text-xs text-emerald-400 font-semibold"><?= $l['berhasil'] ?></td>
                                    <td class="px-6 py-4 text-xs text-rose-400 font-semibold"><?= $l['gagal'] ?></td>
                                    <td class="px-6 py-4 text-xs text-slate-400"><?= htmlspecialchars($l['nama_admin'] ?? 'System') ?></td>
                                    <td class="px-6 py-4 text-xs text-slate-400"><?= date('d M Y, H:i:s', strtotime($l['mulai_at'])) ?></td>
                                    <td class="px-6 py-4 text-right">
                                        <form action="<?= url('/admin/dataset/logs/' . (int)$l['id_sync']) ?>" method="POST" class="inline" onsubmit="return confirm('Hapus log sinkronisasi #<?= (int)$l['id_sync'] ?>?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="p-2 rounded-lg bg-slate-800 hover:bg-rose-950/60 text-slate-400 hover:text-rose-400 transition" title="Hapus Log">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="9" class="px-6 py-8 text-center text-slate-400 text-xs">
                                    Belum ada log aktivitas sinkronisasi. Klik tombol di atas untuk memulai sinkronisasi dataset.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL: Form Upload File CSV -->
<div id="modalUploadCSV" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-6 relative shadow-2xl">
        <button onclick="document.getElementById('modalUploadCSV').classList.add('hidden')" class="absolute top-4 right-4 p-2 text-slate-400 hover:text-white rounded-lg hover:bg-slate-800 transition">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <div class="flex items-center space-x-3 mb-5 border-b border-slate-800 pb-4">
            <div class="w-10 h-10 rounded-xl bg-blue-500/20 text-blue-400 flex items-center justify-center">
                <i data-lucide="upload-cloud" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="font-bold text-white text-lg">Unggah Berkas CSV Dataset</h3>
                <p class="text-xs text-slate-400">Pilih file CSV dataset lagu dari komputer Anda</p>
            </div>
        </div>

        <form id="formUploadCSV" action="<?= url('/admin/dataset/upload') ?>" method="POST" enctype="multipart/form-data" class="space-y-4" novalidate onsubmit="return handleCsvUploadSubmit(event)">
            <?= csrf_field() ?>

            <div id="csvUploadAlert" class="hidden p-3 rounded-xl bg-rose-950/60 border border-rose-500/40 text-rose-300 text-xs flex items-start space-x-2">
                <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-400 flex-shrink-0 mt-0.5"></i>
                <span id="csvUploadAlertMsg"></span>
            </div>

            <div class="border-2 border-dashed border-slate-700 hover:border-blue-500/60 rounded-2xl p-6 text-center transition bg-slate-950/40">
                <input 
                    type="file" 
                    id="csvFileInput"
                    name="csv_file" 
                    accept=".csv" 
                    onchange="handleCsvFileChange(this)"
                    class="block w-full text-xs text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-600 file:text-white hover:file:bg-blue-500 cursor-pointer"
                >
                <p id="selectedFileName" class="hidden text-xs text-emerald-400 font-semibold mt-2.5"></p>
                <p class="text-[11px] text-slate-500 mt-2">
                    Format wajib <code>.csv</code>.
                </p>
            </div>

            <!-- Info Kolom Template Sesuai Database (tabel songs) -->
            <div class="p-3.5 rounded-xl bg-slate-950/70 border border-slate-800 space-y-2 text-left">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-bold text-slate-200 uppercase tracking-wider">Template Kolom Database (`songs`)</span>
                    <a href="<?= url('/admin/dataset/template') ?>" class="inline-flex items-center space-x-1 text-[11px] font-semibold text-emerald-400 hover:text-emerald-300 underline">
                        <i data-lucide="download" class="w-3 h-3"></i>
                        <span>Unduh Template</span>
                    </a>
                </div>
                <div class="text-[11px] text-slate-400 leading-relaxed space-y-1">
                    <div>
                        <span class="text-rose-300 font-semibold">Wajib:</span>
                        <code>judul_lagu</code>, <code>nama_artis</code>
                    </div>
                    <div>
                        <span class="text-slate-300 font-semibold">Opsional:</span>
                        <code>spotify_track_id</code>, <code>genre</code>, <code>emotion</code>, <code>lirik</code>, <code>reff</code>, <code>album_cover_url</code>, <code>preview_url</code>
                    </div>
                    <div class="text-[10px] text-slate-500">
                        *Juga mendukung nama kolom alias: <code>title</code>, <code>artist</code>, <code>full</code>, <code>genre_status</code>.
                    </div>
                </div>
            </div>

            <div class="pt-3 border-t border-slate-800 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('modalUploadCSV').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition">Batal</button>
                <button 
                    type="submit" 
                    id="btnSubmitUpload" 
                    class="px-5 py-2 rounded-xl bg-blue-500 hover:bg-blue-400 text-slate-950 text-xs font-bold transition shadow-lg shadow-blue-500/20"
                >
                    Unggah File
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL 2: Form Pasang Spotify API Key -->
<div id="modalSpotifyKey" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-sm hidden">
    <div class="bg-slate-900 border border-slate-800 rounded-2xl w-full max-w-md p-6 relative shadow-2xl">
        <button onclick="document.getElementById('modalSpotifyKey').classList.add('hidden')" class="absolute top-4 right-4 p-2 text-slate-400 hover:text-white rounded-lg hover:bg-slate-800 transition">
            <i data-lucide="x" class="w-5 h-5"></i>
        </button>

        <div class="flex items-center space-x-3 mb-5 border-b border-slate-800 pb-4">
            <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
                <i data-lucide="key" class="w-5 h-5"></i>
            </div>
            <div>
                <h3 class="font-bold text-white text-lg">Spotify Web API Credentials</h3>
                <p class="text-xs text-slate-400">Dapatkan dari developer.spotify.com/dashboard</p>
            </div>
        </div>

        <form action="<?= url('/admin/dataset/spotify-key') ?>" method="POST" class="space-y-4">
            <?= csrf_field() ?>

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Spotify Client ID</label>
                <input type="text" name="client_id" required placeholder="Masukkan Client ID Spotify" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-sm focus:outline-none focus:border-brand-500">
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1">Spotify Client Secret</label>
                <input type="password" name="client_secret" required placeholder="Masukkan Client Secret Spotify" class="w-full px-4 py-2.5 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-sm focus:outline-none focus:border-brand-500">
            </div>

            <p class="text-[11px] text-slate-400 leading-relaxed">
                Catatan: Tanpa memasukkan Client ID & Secret pun, aplikasi sudah otomatis menggunakan <b>Spotify Embed Iframe Player</b> untuk memutar lagu.
            </p>

            <div class="pt-3 border-t border-slate-800 flex justify-end space-x-2">
                <button type="button" onclick="document.getElementById('modalSpotifyKey').classList.add('hidden')" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 text-xs font-bold transition shadow-lg shadow-emerald-500/20">Simpan API Key</button>
            </div>
        </form>
    </div>
</div>

<!-- OVERLAY MODAL: Loading Sinkronisasi Sedang Berlangsung -->
<div id="modalSyncLoading" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/85 backdrop-blur-md hidden">
    <div class="bg-slate-900 border border-slate-700/80 rounded-2xl w-full max-w-sm p-6 text-center shadow-2xl space-y-4 animate-fade-in">
        <div class="relative w-16 h-16 mx-auto flex items-center justify-center">
            <div class="absolute inset-0 rounded-full border-4 border-brand-500/20 border-t-brand-500 animate-spin"></div>
            <i data-lucide="music-2" class="w-7 h-7 text-brand-400 animate-pulse"></i>
        </div>
        <div>
            <h3 class="font-extrabold text-white text-lg tracking-tight">Menyinkronkan Dataset...</h3>
            <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">
                Sedang memproses dan menyimpan ribuan lagu ke database MySQL lokal (`db_musik`). Halaman akan otomatis selesai ketika proses rampung.
            </p>
        </div>
        <div class="flex items-center justify-center space-x-2 text-[11px] text-amber-300/80 font-medium bg-amber-950/40 border border-amber-800/40 rounded-xl py-2 px-3">
            <i data-lucide="info" class="w-3.5 h-3.5 flex-shrink-0"></i>
            <span>Mohon tidak menutup tab ini saat proses berlangsung.</span>
        </div>
    </div>
</div>

<script>
const ALLOWED_CSV_COLS = new Set([
    'trackname', 'judullagu', 'title', 'track',
    'artistname', 'artistsname', 'namaartis', 'artist', 'artists',
    'trackid', 'spotifytrackid', 'id', 'idsong',
    'artistgenres', 'genre', 'genres', 'genrestatus',
    'full', 'lirik', 'lyrics', 'lyric',
    'reff', 'emotion',
    'albumcoverurl', 'coverurl', 'image',
    'previewurl', 'audiourl'
]);
const TITLE_COLS = new Set(['trackname', 'judullagu', 'title', 'track']);
const ARTIST_COLS = new Set(['artistname', 'artistsname', 'namaartis', 'artist', 'artists']);

function showCsvUploadError(msg) {
    const alertBox = document.getElementById('csvUploadAlert');
    const alertMsg = document.getElementById('csvUploadAlertMsg');
    if (alertMsg) alertMsg.textContent = msg;
    if (alertBox) alertBox.classList.remove('hidden');
    alert(msg);
}

function hideCsvUploadError() {
    const alertBox = document.getElementById('csvUploadAlert');
    if (alertBox) alertBox.classList.add('hidden');
}

function parseCsvHeaderLine(line) {
    const cols = [];
    let cur = '';
    let inQuotes = false;
    for (let i = 0; i < line.length; i++) {
        const ch = line[i];
        if (ch === '"') {
            if (inQuotes && line[i + 1] === '"') {
                cur += '"';
                i++;
            } else {
                inQuotes = !inQuotes;
            }
        } else if (ch === ',' && !inQuotes) {
            cols.push(cur);
            cur = '';
        } else {
            cur += ch;
        }
    }
    cols.push(cur);
    return cols;
}

function validateCsvHeaderText(text) {
    const firstLine = text.replace(/^\uFEFF/, '').split(/\r?\n/)[0] || '';
    if (!firstLine.trim()) {
        return 'File CSV kosong atau tidak memiliki baris header.';
    }

    const headers = parseCsvHeaderLine(firstLine);
    const unknown = [];
    let hasTitle = false;
    let hasArtist = false;

    headers.forEach((raw, idx) => {
        const name = raw.trim();
        const clean = name.toLowerCase().replace(/[\s_\-()%]/g, '');
        if (!clean || !ALLOWED_CSV_COLS.has(clean)) {
            unknown.push(name || `(kolom kosong #${idx + 1})`);
            return;
        }
        if (TITLE_COLS.has(clean)) hasTitle = true;
        if (ARTIST_COLS.has(clean)) hasArtist = true;
    });

    if (unknown.length > 0) {
        return 'Ada kolom CSV yang tidak sesuai template: ' + unknown.join(', ') + '. Kolom yang didukung: title/judul_lagu, artist/nama_artis, full/lirik, reff, emotion, genre, genre_status, track_id, album_cover_url, preview_url.';
    }
    if (!hasTitle || !hasArtist) {
        return 'Kolom wajib tidak ditemukan! CSV harus memiliki kolom judul (title / judul_lagu / track_name) dan artis (artist / nama_artis / artist_name).';
    }
    return null;
}

function handleCsvFileChange(input) {
    const nameDisplay = document.getElementById('selectedFileName');
    hideCsvUploadError();

    if (!input.files || input.files.length === 0) {
        if (nameDisplay) nameDisplay.classList.add('hidden');
        return;
    }

    const file = input.files[0];
    if (!file.name.toLowerCase().endsWith('.csv')) {
        input.value = '';
        if (nameDisplay) nameDisplay.classList.add('hidden');
        showCsvUploadError('Format file tidak valid! File yang dipilih bukan .csv.');
        return;
    }

    if (nameDisplay) {
        nameDisplay.textContent = 'File terpilih: ' + file.name;
        nameDisplay.classList.remove('hidden');
    }
}

function handleCsvUploadSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const input = document.getElementById('csvFileInput');
    hideCsvUploadError();

    if (!input || !input.files || input.files.length === 0) {
        showCsvUploadError('Silakan pilih file CSV terlebih dahulu sebelum mengunggah!');
        return false;
    }

    const file = input.files[0];
    if (!file.name.toLowerCase().endsWith('.csv')) {
        input.value = '';
        showCsvUploadError('Format file tidak valid! File harus berformat .csv.');
        return false;
    }

    const reader = new FileReader();
    reader.onload = function(evt) {
        const content = (evt.target && typeof evt.target.result === 'string') ? evt.target.result : '';
        if (content.indexOf('\0') !== -1) {
            showCsvUploadError('File tidak valid! Pastikan berkas adalah teks CSV yang benar.');
            return;
        }
        const err = validateCsvHeaderText(content);
        if (err) {
            showCsvUploadError(err);
            return;
        }
        form.submit();
    };
    reader.onerror = function() {
        showCsvUploadError('Gagal membaca file CSV di browser.');
    };
    reader.readAsText(file.slice(0, 8192));
    return false;
}

function handleSyncSubmit(e) {
    if (!confirm('Mulai sinkronisasi seluruh lagu dari file dataset CSV ke database?')) {
        return false;
    }
    // Tampilkan modal loading animasi
    document.getElementById('modalSyncLoading').classList.remove('hidden');
    const btn = document.getElementById('btnSyncCSV');
    btn.disabled = true;
    btn.classList.add('opacity-50', 'cursor-not-allowed');
    document.getElementById('textSyncCSV').textContent = 'Memproses...';
    document.getElementById('iconSyncCSV').classList.add('animate-spin');
    return true;
}

// Auto-reload otomatis jika di tabel ada status yang masih "berjalan"
document.addEventListener('DOMContentLoaded', function() {
    <?php 
    $hasRunning = false;
    if (!empty($logs)) {
        foreach ($logs as $l) {
            if ($l['status'] === 'berjalan') {
                $hasRunning = true;
                break;
            }
        }
    }
    ?>
    <?php if ($hasRunning): ?>
        // Tampilkan indikator loading dan auto refresh setiap 3 detik sampai status sukses
        document.getElementById('modalSyncLoading').classList.remove('hidden');
        setTimeout(function() {
            window.location.reload();
        }, 3000);
    <?php endif; ?>
});
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
