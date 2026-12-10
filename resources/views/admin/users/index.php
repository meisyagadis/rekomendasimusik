<?php
// resources/views/admin/users/index.php
require __DIR__ . '/../../layouts/header.php';
?>

<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-800 pb-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Manajemen Pengguna</h1>
            <p class="text-sm text-slate-400 mt-1">Kelola data akun pengguna, peran sistem (admin/user), dan preferensi genre</p>
        </div>

        <a href="<?= url('/admin/users/create') ?>" class="px-4 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-400 text-slate-950 font-bold text-xs transition shadow-lg shadow-brand-500/20 flex items-center space-x-2 self-start sm:self-auto">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Pengguna Baru</span>
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <div class="flex items-center justify-between gap-4">
        <form action="<?= url('/admin/users') ?>" method="GET" class="flex items-center gap-2 max-w-md w-full">
            <div class="relative flex-1">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </span>
                <input 
                    type="text" 
                    name="search" 
                    value="<?= htmlspecialchars($search ?? '') ?>"
                    placeholder="Cari nama, email, atau role..." 
                    class="w-full pl-10 pr-4 py-2.5 bg-slate-900 border border-slate-800 rounded-xl text-slate-100 placeholder-slate-400 text-xs focus:outline-none focus:border-brand-500 transition"
                >
            </div>
            <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold border border-slate-700 transition">
                Cari
            </button>
            <?php if (!empty($search)): ?>
                <a href="<?= url('/admin/users') ?>" class="px-3 py-2.5 text-xs text-slate-400 hover:text-white">Reset</a>
            <?php endif; ?>
        </form>

        <div class="text-xs text-slate-400 hidden sm:block">
            Total: <span class="font-bold text-white"><?= $total ?></span> pengguna
        </div>
    </div>

    <!-- Users Table -->
    <div class="bg-slate-900/90 border border-slate-800 rounded-2xl overflow-hidden shadow-xl">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-300">
                <thead class="bg-slate-950/80 text-xs uppercase font-semibold text-slate-400 border-b border-slate-800">
                    <tr>
                        <th scope="col" class="px-6 py-4">ID</th>
                        <th scope="col" class="px-6 py-4">Nama Lengkap</th>
                        <th scope="col" class="px-6 py-4">Email</th>
                        <th scope="col" class="px-6 py-4">Peran (Role)</th>
                        <th scope="col" class="px-6 py-4">Genre Favorit</th>
                        <th scope="col" class="px-6 py-4">Onboarded</th>
                        <th scope="col" class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $u): ?>
                            <tr class="hover:bg-slate-800/40 transition">
                                <td class="px-6 py-4 font-mono text-xs text-slate-500"><?= $u['id_user'] ?></td>
                                <td class="px-6 py-4 font-semibold text-white"><?= htmlspecialchars($u['nama']) ?></td>
                                <td class="px-6 py-4 text-slate-400"><?= htmlspecialchars($u['email']) ?></td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider <?= $u['role'] === 'admin' ? 'bg-purple-900/40 text-purple-300 border border-purple-700/50' : 'bg-brand-950/60 text-brand-400 border border-brand-800/50' ?>">
                                        <?= $u['role'] ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-300">
                                    <?= htmlspecialchars($u['genre_favorit'] ?? '-') ?>
                                </td>
                                <td class="px-6 py-4">
                                    <?php if ($u['onboarding_selesai']): ?>
                                        <span class="inline-flex items-center text-xs text-emerald-400"><i data-lucide="check" class="w-3.5 h-3.5 mr-1"></i> Ya</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center text-xs text-amber-400"><i data-lucide="clock" class="w-3.5 h-3.5 mr-1"></i> Belum</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="<?= url('/admin/users/' . $u['id_user'] . '/edit') ?>" class="p-2 rounded-lg bg-slate-800 hover:bg-slate-700 text-slate-300 hover:text-white transition inline-block" title="Edit Pengguna">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </a>
                                    <?php if ($u['id_user'] != auth_user()['id_user']): ?>
                                        <form action="<?= url('/admin/users/' . $u['id_user']) ?>" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna <?= htmlspecialchars($u['nama']) ?>?')">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="submit" class="p-2 rounded-lg bg-slate-800 hover:bg-rose-950/60 text-slate-400 hover:text-rose-400 transition" title="Hapus Pengguna">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button disabled class="p-2 rounded-lg bg-slate-800/40 text-slate-600 cursor-not-allowed inline-block" title="Anda tidak dapat menghapus akun Anda sendiri">
                                            <i data-lucide="slash" class="w-4 h-4"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-slate-400 text-xs">
                                Tidak ada data pengguna yang ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Paginasi -->
        <?php if ($totalPages > 1): ?>
            <div class="px-6 py-4 bg-slate-950 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
                <div>Halaman <?= $page ?> dari <?= $totalPages ?></div>
                <div class="flex items-center space-x-1">
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <a 
                            href="<?= url('/admin/users?page=' . $p . (!empty($search) ? '&search=' . urlencode($search) : '')) ?>" 
                            class="px-3 py-1.5 rounded-lg border <?= $p === $page ? 'bg-brand-500 text-slate-950 font-bold border-brand-500' : 'bg-slate-900 border-slate-800 text-slate-300 hover:bg-slate-800' ?>"
                        >
                            <?= $p ?>
                        </a>
                    <?php endfor; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
