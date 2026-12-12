<?php
// resources/views/onboarding/genre.php
require __DIR__ . '/../layouts/header.php';
?>

<div class="max-w-3xl mx-auto my-8 bg-slate-900 border border-slate-800 rounded-3xl p-8 sm:p-10 shadow-2xl backdrop-blur-xl">
    <div class="text-center max-w-lg mx-auto mb-8">
        <div class="inline-flex p-3 rounded-2xl bg-indigo-500/10 text-indigo-400 mb-3 border border-indigo-500/20">
            <i data-lucide="headphones" class="w-8 h-8"></i>
        </div>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Genre Apa yang Paling Kamu Suka?</h2>
        <p class="text-sm text-slate-400 mt-2">
            Pilih minimal 1 genre musik untuk membantu algoritma kami menyiapkan rekomendasi terbaik pertamamu.
        </p>
    </div>

    <form action="<?= url('/onboarding/genre') ?>" method="POST" id="genreForm">
        <?= csrf_field() ?>

        <div id="genreAlert" class="hidden mb-6 p-3.5 rounded-xl bg-rose-950/60 border border-rose-500/40 text-rose-300 text-sm flex items-center space-x-2">
            <i data-lucide="alert-triangle" class="w-4 h-4 text-rose-400 flex-shrink-0"></i>
            <span>Wajib memilih minimal 1 genre musik terlebih dahulu sebelum melanjutkan.</span>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3.5 mb-8">
            <?php foreach ($genres as $genre): ?>
                <?php $isSelected = in_array($genre['nama_genre'], $selected ?? []); ?>
                <label class="cursor-pointer relative block group">
                    <input 
                        type="checkbox" 
                        name="genres[]" 
                        value="<?= htmlspecialchars($genre['nama_genre']) ?>" 
                        class="peer sr-only genre-checkbox"
                        <?= $isSelected ? 'checked' : '' ?>
                    >
                    <div class="p-5 rounded-2xl bg-[#0f172a] border-2 border-[#1e293b] text-slate-300 peer-checked:border-indigo-500 peer-checked:bg-indigo-950/40 peer-checked:text-indigo-300 hover:border-slate-600 transition flex flex-col items-center justify-center space-y-3 select-none">
                        <div class="w-10 h-10 rounded-full bg-[#1e293b] group-hover:bg-[#25334d] peer-checked:bg-indigo-600/30 flex items-center justify-center text-slate-400 peer-checked:text-indigo-400 transition">
                            <i data-lucide="music-2" class="w-5 h-5"></i>
                        </div>
                        <span class="text-sm font-bold tracking-wide text-center"><?= htmlspecialchars($genre['nama_genre']) ?></span>
                        <div class="w-5 h-5 rounded-md border-2 border-slate-600 peer-checked:border-indigo-500 peer-checked:bg-indigo-600 flex items-center justify-center transition">
                            <i data-lucide="check" class="w-3.5 h-3.5 text-white hidden peer-checked:block stroke-[3]"></i>
                        </div>
                    </div>
                </label>
            <?php endforeach; ?>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-slate-800">
            <div class="text-xs text-slate-400 flex items-center space-x-2">
                <i data-lucide="info" class="w-4 h-4 text-indigo-400 flex-shrink-0"></i>
                <span>Pilih satu atau beberapa genre sesuai seleramu.</span>
            </div>
            <button 
                type="submit" 
                class="w-full sm:w-auto px-8 py-3.5 bg-gradient-to-r from-indigo-600 to-sky-500 hover:from-indigo-500 hover:to-sky-400 text-white font-bold rounded-xl shadow-lg shadow-indigo-500/25 transition duration-200 transform hover:-translate-y-0.5 flex items-center justify-center space-x-2"
            >
                <span>Selesai & Masuk Dashboard</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const form = document.getElementById('genreForm');
        const checkboxes = document.querySelectorAll('.genre-checkbox');
        const genreAlert = document.getElementById('genreAlert');

        checkboxes.forEach(cb => {
            cb.addEventListener('change', function () {
                const anyChecked = Array.from(checkboxes).some(item => item.checked);
                if (anyChecked && genreAlert) {
                    genreAlert.classList.add('hidden');
                }
            });
        });

        if (form) {
            form.addEventListener('submit', function (e) {
                const anyChecked = Array.from(checkboxes).some(item => item.checked);
                if (!anyChecked) {
                    e.preventDefault();
                    if (genreAlert) genreAlert.classList.remove('hidden');
                    alert('Wajib memilih minimal 1 genre musik terlebih dahulu!');
                }
            });
        }
    });
</script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
