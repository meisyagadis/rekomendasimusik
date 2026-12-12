    </main>

    <!-- Global Audio & Spotify Modal Container -->
    <div id="audioModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/75 backdrop-blur-md hidden">
        <div class="bg-[#131c31] border border-[#23355a] rounded-3xl w-full max-w-lg p-6 relative shadow-2xl">
            <button onclick="closeAudioModal()" class="absolute top-4 right-4 p-2 text-slate-400 hover:text-white rounded-xl hover:bg-[#1a253d] transition">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            <div id="modalPlayerContent"></div>
        </div>
    </div>

    <!-- Quick Rating Toast -->
    <div id="toastNotification" class="fixed bottom-6 right-6 z-50 transform translate-y-20 opacity-0 transition duration-300 pointer-events-none">
        <div class="bg-[#15223e] text-white px-5 py-3 rounded-2xl shadow-2xl flex items-center space-x-3 border border-[#273a63]">
            <i data-lucide="sparkles" class="w-5 h-5 text-sky-400"></i>
            <span id="toastMessage" class="text-sm font-medium"></span>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-auto border-t border-[#1a253d] bg-[#0b0f19] py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-400 gap-4">
            <div>
                &copy; <?= date('Y') ?> <span class="text-slate-200 font-bold tracking-wide">HOREGSSS</span>. Rekomendasi Musik Pintar dengan Hybrid Algorithm & Semantic Lyric Search.
            </div>
            <div class="flex items-center space-x-4 text-slate-500 font-medium">
                <span>PHP 8.2+ Native MVC</span>
                <span>•</span>
                <span>MySQL (db_musik)</span>
                <span>•</span>
                <span>Spotify Metadata</span>
            </div>
        </div>
    </footer>

    <!-- Init Lucide Icons -->
    <script>
        lucide.createIcons();

        // AJAX Rating Handler (Mendukung Lagu Dataset & Lagu Spotify API)
        function handleSongRating(btnEl, songData, ratingVal) {
            const formData = new FormData();
            if (songData.id_song) {
                formData.append('id_song', songData.id_song);
            }
            if (songData.spotify_track_id) {
                formData.append('spotify_track_id', songData.spotify_track_id);
            }
            formData.append('judul_lagu', songData.judul_lagu || '');
            formData.append('nama_artis', songData.nama_artis || '');
            formData.append('genre', songData.genre || 'Pop');
            formData.append('album_cover_url', songData.album_cover_url || '');
            formData.append('preview_url', songData.preview_url || '');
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
                    showToast('⭐ Rating ' + ratingVal + ' bintang tersimpan!');
                    if (data.id_song && !songData.id_song) {
                        songData.id_song = data.id_song;
                    }
                    updateCardStarUI(songData.unique_id, ratingVal);
                } else {
                    showToast('❌ ' + (data.message || 'Gagal menyimpan rating'));
                }
            })
            .catch(err => {
                console.error(err);
                showToast('❌ Terjadi kesalahan saat menyimpan rating');
            });
        }

        function updateCardStarUI(uniqueId, ratingVal) {
            const container = document.getElementById('stars-' + uniqueId);
            if (!container) return;
            const buttons = container.querySelectorAll('button[data-star]');
            buttons.forEach(btn => {
                const starNum = parseInt(btn.getAttribute('data-star'));
                if (starNum <= ratingVal) {
                    btn.classList.add('text-amber-400');
                    btn.classList.remove('text-slate-600');
                } else {
                    btn.classList.remove('text-amber-400');
                    btn.classList.add('text-slate-600');
                }
            });
        }

        function showToast(message) {
            const toast = document.getElementById('toastNotification');
            const msgSpan = document.getElementById('toastMessage');
            msgSpan.textContent = message;
            toast.classList.remove('translate-y-20', 'opacity-0');
            toast.classList.add('translate-y-0', 'opacity-100');
            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 3000);
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function safeMediaUrl(url, fallback) {
            const raw = String(url ?? '').trim();
            if (/^https?:\/\//i.test(raw)) {
                return escapeHtml(raw);
            }
            return escapeHtml(fallback || '');
        }

        // Audio preview 30 detik / Spotify player modal
        let previewTimer = null;

        function playAudio(previewUrl, spotifyId, title, artist, coverUrl) {
            const modal = document.getElementById('audioModal');
            const content = document.getElementById('modalPlayerContent');
            if (previewTimer) clearInterval(previewTimer);

            const displayCover = safeMediaUrl(coverUrl, 'https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=350&h=350&fit=crop&q=80');
            const safeTitle = escapeHtml(title);
            const safeArtist = escapeHtml(artist);
            const safePreview = safeMediaUrl(previewUrl, '');
            const safeSpotifyId = encodeURIComponent(String(spotifyId ?? '').replace(/[^a-zA-Z0-9_-]/g, ''));

            if (safePreview !== '' && previewUrl !== 'null') {
                content.innerHTML = `
                    <div class="space-y-5">
                        <div class="flex items-center space-x-4">
                            <img src="${displayCover}" alt="${safeTitle}" class="w-16 h-16 rounded-2xl object-cover shadow-lg border border-[#273a63]">
                            <div class="flex-1 min-w-0">
                                <div class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-indigo-950/80 text-indigo-300 border border-indigo-700/60 mb-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-400 animate-pulse"></span>
                                    <span>Cuplikan Audio 50 Detik</span>
                                </div>
                                <h3 class="font-extrabold text-white text-base truncate">${safeTitle}</h3>
                                <p class="text-xs text-slate-400 truncate">${safeArtist}</p>
                            </div>
                        </div>

                        <!-- Audio Element & Progress Bar 50 Detik -->
                        <div class="p-4 rounded-2xl bg-[#0b0f19] border border-[#223152] space-y-3">
                            <audio id="html5AudioPlayer" controls autoplay class="w-full h-10 rounded-xl">
                                <source src="${safePreview}" type="audio/mpeg">
                                Browser Anda tidak mendukung elemen audio.
                            </audio>
                            <div class="flex items-center justify-between text-[11px] text-slate-400">
                                <span class="flex items-center space-x-1">
                                    <i data-lucide="clock" class="w-3.5 h-3.5 text-indigo-400"></i>
                                    <span>Batas Maksimal Cuplikan: 50 Detik</span>
                                </span>
                                <span id="countdownTimer" class="font-mono text-indigo-300 font-bold">00:50</span>
                            </div>
                            <div class="w-full bg-[#1a253d] h-1.5 rounded-full overflow-hidden">
                                <div id="previewProgressBar" class="bg-gradient-to-r from-indigo-500 to-sky-400 h-full w-0 transition-all duration-200"></div>
                            </div>
                        </div>
                    </div>
                `;

                // Kontrol Pembatasan Pemutaran Audio Tepat 50 Detik
                const audioEl = document.getElementById('html5AudioPlayer');
                const MAX_PREVIEW_SECONDS = 50;

                if (audioEl) {
                    audioEl.ontimeupdate = function() {
                        const current = audioEl.currentTime;

                        // Otomatis STOP jika sudah mencapai batas 50 detik
                        if (current >= MAX_PREVIEW_SECONDS) {
                            audioEl.pause();
                            audioEl.currentTime = 0;
                            const timerSpan = document.getElementById('countdownTimer');
                            if (timerSpan) timerSpan.textContent = '00:00 (Selesai)';
                            const bar = document.getElementById('previewProgressBar');
                            if (bar) bar.style.width = '100%';
                            return;
                        }

                        // Update Countdown & Progress Bar
                        const remaining = Math.max(0, Math.ceil(MAX_PREVIEW_SECONDS - current));
                        const timerSpan = document.getElementById('countdownTimer');
                        if (timerSpan) {
                            timerSpan.textContent = '00:' + (remaining < 10 ? '0' : '') + remaining;
                        }

                        const bar = document.getElementById('previewProgressBar');
                        if (bar) {
                            const percent = (current / MAX_PREVIEW_SECONDS) * 100;
                            bar.style.width = Math.min(100, percent) + '%';
                        }
                    };
                }
            } else {
                // Fallback Spotify Embed Player (Memainkan preview 30 detik langsung via Spotify Player)
                content.innerHTML = `
                    <div class="space-y-4">
                        <div class="flex items-center space-x-3 mb-2">
                            <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center border border-emerald-500/30">
                                <i data-lucide="disc-3" class="w-5 h-5 animate-spin"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-white text-base leading-tight">${safeTitle}</h3>
                                <p class="text-xs text-slate-400">${safeArtist} • Spotify Preview Player</p>
                            </div>
                        </div>
                        <iframe 
                            src="https://open.spotify.com/embed/track/${safeSpotifyId}?utm_source=generator&theme=0" 
                            width="100%" 
                            height="152" 
                            frameBorder="0" 
                            allowfullscreen="" 
                            allow="autoplay; clipboard-write; encrypted-media; fullscreen; picture-in-picture" 
                            loading="lazy" 
                            class="rounded-2xl shadow-xl border border-[#23355a]">
                        </iframe>
                    </div>
                `;
            }

            modal.classList.remove('hidden');
            lucide.createIcons();
        }

        function closeAudioModal() {
            const modal = document.getElementById('audioModal');
            const content = document.getElementById('modalPlayerContent');
            content.innerHTML = '';
            modal.classList.add('hidden');
        }
    </script>
</body>
</html>
