<?php
// resources/views/admin/users/edit.php
require __DIR__ . '/../../layouts/header.php';
?>

<div class="max-w-2xl mx-auto my-6 bg-slate-900 border border-slate-800 rounded-3xl p-8 shadow-2xl">
    <div class="flex items-center justify-between border-b border-slate-800 pb-5 mb-6">
        <div>
            <h1 class="text-xl font-bold text-white tracking-tight">Edit Pengguna: <?= htmlspecialchars($user['nama']) ?></h1>
            <p class="text-xs text-slate-400 mt-0.5">Perbarui informasi akun, hak akses, atau ubah kata sandi</p>
        </div>
        <a href="<?= url('/admin/users') ?>" class="text-xs text-slate-400 hover:text-white flex items-center space-x-1">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali</span>
        </a>
    </div>

    <form action="<?= url('/admin/users/' . $user['id_user']) ?>" method="POST" class="space-y-4">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">

        <div>
            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Nama Lengkap</label>
            <input 
                type="text" 
                name="nama" 
                required 
                value="<?= htmlspecialchars($user['nama']) ?>"
                class="w-full px-4 py-3 bg-slate-950 border <?= isset($errors['nama']) ? 'border-rose-500' : 'border-slate-800' ?> rounded-xl text-slate-100 text-sm focus:outline-none focus:border-brand-500"
            >
            <?php if (isset($errors['nama'])): ?><p class="text-xs text-rose-400 mt-1"><?= $errors['nama'] ?></p><?php endif; ?>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Alamat Email</label>
            <input 
                type="email" 
                name="email" 
                required 
                value="<?= htmlspecialchars($user['email']) ?>"
                class="w-full px-4 py-3 bg-slate-950 border <?= isset($errors['email']) ? 'border-rose-500' : 'border-slate-800' ?> rounded-xl text-slate-100 text-sm focus:outline-none focus:border-brand-500"
            >
            <?php if (isset($errors['email'])): ?><p class="text-xs text-rose-400 mt-1"><?= $errors['email'] ?></p><?php endif; ?>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Kata Sandi Baru (Opsional)</label>
                <input 
                    type="password" 
                    name="password" 
                    placeholder="Kosongkan bila tidak diubah"
                    class="w-full px-4 py-3 bg-slate-950 border <?= isset($errors['password']) ? 'border-rose-500' : 'border-slate-800' ?> rounded-xl text-slate-100 text-sm focus:outline-none focus:border-brand-500"
                >
                <?php if (isset($errors['password'])): ?><p class="text-xs text-rose-400 mt-1"><?= $errors['password'] ?></p><?php endif; ?>
            </div>

            <div>
                <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Peran (Role)</label>
                <select name="role" class="w-full px-4 py-3 bg-slate-950 border border-slate-800 rounded-xl text-slate-100 text-sm focus:outline-none focus:border-brand-500">
                    <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>User Biasa</option>
                    <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>Administrator</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-2">Preferensi Genre</label>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                <?php foreach ($genres as $g): ?>
                    <?php $isChecked = in_array($g['nama_genre'], $selectedGenres ?? []); ?>
                    <label class="flex items-center space-x-2 text-xs text-slate-300 p-2 rounded-lg bg-slate-950 border border-slate-800 hover:border-slate-700 cursor-pointer">
                        <input type="checkbox" name="genres[]" value="<?= htmlspecialchars($g['nama_genre']) ?>" <?= $isChecked ? 'checked' : '' ?> class="rounded bg-slate-900 border-slate-700 text-brand-500">
                        <span><?= htmlspecialchars($g['nama_genre']) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 flex justify-end space-x-3">
            <a href="<?= url('/admin/users') ?>" class="px-5 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-300 text-xs font-semibold transition">Batal</a>
            <button type="submit" class="px-6 py-2.5 rounded-xl bg-brand-500 hover:bg-brand-400 text-slate-950 text-xs font-bold transition shadow-lg shadow-brand-500/20">Perbarui Pengguna</button>
        </div>
    </form>
</div>

<?php require __DIR__ . '/../../layouts/footer.php'; ?>
