<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars(csrf_token()) ?>">
    <title><?= htmlspecialchars($title ?? 'HOREGSSS — Smart Music Recommendation') ?></title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1', // Indigo Accent
                            600: '#4f46e5',
                            700: '#4338ca',
                        },
                        navy: {
                            950: '#0b0f19', // Deep dark navy (bukan hitam pekat)
                            900: '#0f172a', // Rich navy slate
                            850: '#151f38',
                            800: '#1e293b', // Elevated card navy
                            750: '#25334d',
                            700: '#334155',
                            600: '#475569',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0b0f19;
            color: #f1f5f9;
        }
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #0b0f19;
        }
        ::-webkit-scrollbar-thumb {
            background: #1e293b;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #334155;
        }

        /* Midnight Navy Palette Overrides */
        .bg-slate-900, .bg-slate-900\/90, .bg-slate-900\/80, .bg-white {
            background-color: #131b2e !important;
        }
        .bg-slate-950, .bg-slate-950\/90, .bg-slate-950\/80 {
            background-color: #0b0f19 !important;
        }
        .bg-slate-800, .bg-slate-800\/80, .bg-slate-100 {
            background-color: #1e293b !important;
        }
        .border-slate-800, .border-slate-700, .border-slate-700\/80, .border-slate-200, .border-slate-100 {
            border-color: #232f48 !important;
        }
        .text-slate-100, .text-white {
            color: #f8fafc !important;
        }
        .text-slate-800, .text-slate-900 {
            color: #f1f5f9 !important;
        }
        .text-slate-200, .text-slate-300 {
            color: #cbd5e1 !important;
        }
        .text-slate-400, .text-slate-500, .text-slate-600 {
            color: #94a3b8 !important;
        }
        input, select, textarea {
            background-color: #0b0f19 !important;
            color: #f8fafc !important;
            border-color: #232f48 !important;
        }
        input::placeholder {
            color: #64748b !important;
        }
    </style>
</head>
<body class="bg-navy-950 text-slate-100 min-h-screen flex flex-col antialiased selection:bg-brand-500 selection:text-white">

    <!-- Top Navigation -->
    <nav class="sticky top-0 z-50 backdrop-blur-md bg-navy-950/85 border-b border-[#232f48] shadow-lg shadow-black/20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Brand Logo -->
                <div class="flex items-center space-x-3">
                    <a href="<?= is_auth() ? (auth_user()['role'] === 'admin' ? url('/admin') : url('/dashboard')) : url('/login') ?>" class="flex items-center space-x-2.5 group">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 via-indigo-500 to-sky-400 flex items-center justify-center shadow-lg shadow-indigo-500/25 group-hover:scale-105 transition duration-200">
                            <i data-lucide="music-4" class="w-5 h-5 text-white"></i>
                        </div>
                        <span class="text-xl font-black tracking-wider bg-gradient-to-r from-white via-indigo-100 to-indigo-400 bg-clip-text text-transparent">
                            HOREGSSS
                        </span>
                    </a>
                </div>

                <!-- Nav Links for Auth User -->
                <?php if (is_auth()): ?>
                    <?php $currentUser = auth_user(); ?>
                    <div class="hidden md:flex items-center space-x-1">
                        <?php if ($currentUser['role'] === 'admin'): ?>
                            <a href="<?= url('/admin') ?>" class="px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-[#1a253d] transition flex items-center space-x-1.5">
                                <i data-lucide="layout-dashboard" class="w-4 h-4 text-indigo-400"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="<?= url('/admin/users') ?>" class="px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-[#1a253d] transition flex items-center space-x-1.5">
                                <i data-lucide="users" class="w-4 h-4 text-indigo-400"></i>
                                <span>Pengguna</span>
                            </a>
                            <a href="<?= url('/admin/dataset') ?>" class="px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-[#1a253d] transition flex items-center space-x-1.5">
                                <i data-lucide="database" class="w-4 h-4 text-indigo-400"></i>
                                <span>Dataset & Sync</span>
                            </a>
                            <a href="<?= url('/admin/statistik') ?>" class="px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-[#1a253d] transition flex items-center space-x-1.5">
                                <i data-lucide="bar-chart-2" class="w-4 h-4 text-indigo-400"></i>
                                <span>Statistik</span>
                            </a>
                        <?php else: ?>
                            <a href="<?= url('/dashboard') ?>" class="px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-[#1a253d] transition flex items-center space-x-1.5">
                                <i data-lucide="home" class="w-4 h-4 text-indigo-400"></i>
                                <span>Beranda</span>
                            </a>
                            <a href="<?= url('/search/lyric') ?>" class="px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-[#1a253d] transition flex items-center space-x-1.5">
                                <i data-lucide="search" class="w-4 h-4 text-indigo-400"></i>
                                <span>Cari Lagu & Lirik</span>
                            </a>
                            <a href="<?= url('/ratings/riwayat') ?>" class="px-3 py-2 rounded-xl text-sm font-medium text-slate-300 hover:text-white hover:bg-[#1a253d] transition flex items-center space-x-1.5">
                                <i data-lucide="star" class="w-4 h-4 text-amber-400"></i>
                                <span>Rating Saya</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- User Profile & Logout -->
                    <div class="flex items-center space-x-4">
                        <div class="text-right hidden sm:block">
                            <div class="text-xs font-bold text-slate-200"><?= htmlspecialchars($currentUser['nama']) ?></div>
                            <span class="inline-block px-2.5 py-0.5 text-[10px] uppercase font-bold tracking-wider rounded-full <?= $currentUser['role'] === 'admin' ? 'bg-indigo-950/80 text-indigo-300 border border-indigo-700/60' : 'bg-[#152445] text-sky-300 border border-[#253f75]' ?>">
                                <?= $currentUser['role'] ?>
                            </span>
                        </div>
                        <form action="<?= url('/logout') ?>" method="POST" class="inline">
                            <?= csrf_field() ?>
                            <button type="submit" title="Keluar" class="p-2 rounded-xl bg-[#151f38] hover:bg-rose-950/60 text-slate-400 hover:text-rose-400 border border-[#232f48] hover:border-rose-800 transition">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                <?php else: ?>
                    <div class="flex items-center space-x-3">
                        <a href="<?= url('/login') ?>" class="text-sm font-medium text-slate-300 hover:text-white px-3 py-2">Masuk</a>
                        <a href="<?= url('/register') ?>" class="px-4 py-2 rounded-xl bg-brand-500 hover:bg-brand-600 text-slate-950 text-sm font-semibold transition shadow-lg shadow-brand-500/20">Daftar Sekarang</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Flash Notification Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        <?php if ($success = get_flash('success')): ?>
            <div class="flex items-center p-4 rounded-xl bg-emerald-950/40 border border-emerald-500/30 text-emerald-300 space-x-3 animate-fade-in">
                <i data-lucide="check-circle" class="w-5 h-5 text-emerald-400 flex-shrink-0"></i>
                <span class="text-sm"><?= htmlspecialchars($success) ?></span>
            </div>
        <?php endif; ?>

        <?php if ($error = get_flash('error')): ?>
            <div class="flex items-center p-4 rounded-xl bg-rose-950/40 border border-rose-500/30 text-rose-300 space-x-3 animate-fade-in">
                <i data-lucide="alert-circle" class="w-5 h-5 text-rose-400 flex-shrink-0"></i>
                <span class="text-sm"><?= htmlspecialchars($error) ?></span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Content Injection -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
