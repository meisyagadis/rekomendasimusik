<?php
// resources/views/auth/login.php
require __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-md mx-auto my-12 bg-slate-900/90 border border-slate-800 rounded-3xl p-8 shadow-2xl backdrop-blur-xl relative overflow-hidden">
    <!-- Ambient glow decorative effect -->
    <div class="absolute -top-16 -left-16 w-36 h-36 bg-emerald-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="text-center mb-8">
        <div class="w-14 h-14 rounded-2xl bg-brand-500/20 text-brand-400 mx-auto flex items-center justify-center mb-4 border border-brand-500/30 shadow-lg">
            <i data-lucide="log-in" class="w-7 h-7"></i>
        </div>
        <h2 class="text-2xl font-extrabold text-white tracking-tight">Selamat Datang Kembali</h2>
        <p class="text-sm text-slate-400 mt-1">Masuk untuk menikmati musik favorit dan rekomendasi pintar</p>
    </div>

    <?php if (!empty($errors['general'])): ?>
        <div class="mb-5 p-3.5 rounded-xl bg-rose-950/50 border border-rose-500/30 text-rose-300 text-sm flex items-center space-x-2">
            <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-400 flex-shrink-0"></i>
            <span><?= htmlspecialchars($errors['general']) ?></span>
        </div>
    <?php endif; ?>

    <form action="<?= url('/login') ?>" method="POST" class="space-y-4">
        <?= csrf_field() ?>

        <div>
            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Alamat Email</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-500">
                    <i data-lucide="mail" class="w-4 h-4"></i>
                </span>
                <input 
                    type="email" 
                    name="email" 
                    required 
                    value="<?= htmlspecialchars($old['email'] ?? '') ?>"
                    placeholder="nama@email.com"
                    class="w-full pl-10 pr-4 py-3 bg-slate-950 border <?= isset($errors['email']) ? 'border-rose-500' : 'border-slate-800' ?> rounded-xl text-slate-100 placeholder-slate-500 focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition text-sm"
                >
            </div>
            <?php if (isset($errors['email'])): ?>
                <p class="text-xs text-rose-400 mt-1"><?= htmlspecialchars($errors['email']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-300 uppercase tracking-wider mb-1.5">Kata Sandi</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-500">
                    <i data-lucide="lock" class="w-4 h-4"></i>
                </span>
                <input 
                    type="password" 
                    name="password" 
                    required 
                    placeholder="••••••••"
                    class="w-full pl-10 pr-4 py-3 bg-slate-950 border <?= isset($errors['password']) ? 'border-rose-500' : 'border-slate-800' ?> rounded-xl text-slate-100 placeholder-slate-500 focus:outline-none focus:border-brand-500 focus:ring-1 focus:ring-brand-500 transition text-sm"
                >
            </div>
            <?php if (isset($errors['password'])): ?>
                <p class="text-xs text-rose-400 mt-1"><?= htmlspecialchars($errors['password']) ?></p>
            <?php endif; ?>
        </div>

        <button 
            type="submit" 
            class="w-full mt-4 py-3.5 px-4 bg-gradient-to-r from-brand-600 to-sky-500 hover:from-brand-500 hover:to-sky-400 text-white font-bold rounded-xl shadow-lg shadow-brand-500/25 transition duration-200 transform hover:-translate-y-0.5"
        >
            Masuk ke HOREGSSS
        </button>
    </form>

    <!-- Akun Demo Cepat untuk Evaluasi -->
    <div class="mt-8 pt-6 border-t border-slate-800/80">
        <p class="text-xs text-slate-400 mb-2 font-semibold uppercase tracking-wider">Kredensial Cepat Demo:</p>
        <div class="grid grid-cols-2 gap-2 text-xs">
            <button 
                type="button" 
                onclick="document.querySelector('input[name=email]').value='admin@musicrec.local'; document.querySelector('input[name=password]').value='password';"
                class="p-2.5 rounded-xl bg-slate-800/70 hover:bg-slate-800 text-slate-300 border border-slate-700/60 text-left transition"
            >
                <div class="font-bold text-white">Akun Admin</div>
                <div class="text-[11px] text-slate-400">admin@musicrec.local</div>
            </button>
            <button 
                type="button" 
                onclick="document.querySelector('input[name=email]').value='user@musicrec.local'; document.querySelector('input[name=password]').value='password';"
                class="p-2.5 rounded-xl bg-slate-800/70 hover:bg-slate-800 text-slate-300 border border-slate-700/60 text-left transition"
            >
                <div class="font-bold text-white">Akun Pengguna</div>
                <div class="text-[11px] text-slate-400">user@musicrec.local</div>
            </button>
        </div>
    </div>

    <div class="mt-6 text-center text-xs text-slate-400">
        Belum punya akun? 
        <a href="<?= url('/register') ?>" class="text-brand-400 hover:underline font-semibold ml-1">Daftar Akun Baru</a>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
