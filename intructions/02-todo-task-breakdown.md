# 02 — Todo & Task Breakdown

Legenda: `[ ]` belum · estimasi dalam jam (kasar, 1 developer) · **Dep** = prasyarat · **DoD** = kriteria selesai.
Kode task dipakai sebagai nama branch (`feat/P1-03`) dan pesan commit.

---

## FASE 0 — Setup & Fondasi

- [ ] **P0-01** Inisialisasi repo Laravel + Git + `.gitignore` (2 jam)
- [ ] **P0-02** Setup Tailwind + Vite, layout dasar `app.blade.php` (3 jam)
- [ ] **P0-03** Konfigurasi `.env`, koneksi MySQL (1 jam)
- [ ] **P0-04** Terapkan migration + seeder dari paket ini (`php artisan migrate --seed`) (1 jam) — **Dep** P0-01, P0-03
  - **DoD**: semua tabel muncul (`users, password_reset_tokens, sessions, genres, songs, ratings, search_logs, sync_logs`), admin ter-seed, `migrate:fresh --seed` berjalan mulus
- [ ] **P0-05** Setup folder `ml-service/` + FastAPI "hello" + endpoint `/health` (2 jam)
- [ ] **P0-06** `MlServiceClient` di Laravel (base URL, token header, timeout, error handling) (2 jam) — **Dep** P0-05
- [ ] **P0-07** Cek kelayakan Spotify API (1 request nyata: cover + preview) dan cek kolom dataset Kaggle (2 jam) — *risiko tertinggi, kerjakan awal*

---

## FASE 1 — Prioritas 1

### 1A. Autentikasi & Role
- [ ] **P1-01** `RegisterController` + `RegisterRequest` (nama, email unik, password min 6) (3 jam)
- [ ] **P1-02** `LoginController` + logout + redirect berdasar role (2 jam)
- [ ] **P1-03** Middleware `EnsureRole` dan `EnsureOnboarded` (2 jam)
- [ ] **P1-04** View `register`, `login` (3 jam)
  - **DoD 1A**: email duplikat ditolak; password < 6 ditolak; admin masuk `/admin`, user masuk `/dashboard`; user tak bisa buka `/admin/*` (403)

### 1B. Onboarding Genre (cold-start)
- [ ] **P1-05** `OnboardingController` + `OnboardingRequest` (minimal 1 genre, semua ada di tabel `genres`) (3 jam)
- [ ] **P1-06** View pilih genre (kartu multi-select) (3 jam)
- [ ] **P1-07** Simpan ke `users.genre_favorit` (join koma) + set `onboarding_selesai = true` (1 jam)
  - **DoD**: user belum onboarding selalu diarahkan ke halaman genre; genre di luar master ditolak

### 1C. CRUD User (Admin)
- [ ] **P1-08** `Admin\UserController` index (tabel + search + paginasi) (3 jam)
- [ ] **P1-09** Create/Edit (nama, email, password, role, genre favorit) + `StoreUserRequest`/`UpdateUserRequest` (4 jam)
- [ ] **P1-10** Delete (cegah admin menghapus dirinya sendiri) (1 jam)
- [ ] **P1-11** Feature test CRUD user (3 jam)
  - **DoD**: password tersimpan ter-hash; saat edit, password kosong = tidak diubah; email unik mengabaikan record sendiri

### 1D. Sync Dataset Kaggle + Spotify (Admin)
- [ ] **P1-12** ML: endpoint `POST /sync/kaggle` — baca CSV, normalisasi kolom, kirim/insert ke MySQL (6 jam) — **Dep** P0-07
- [ ] **P1-13** ML: `spotify_client.py` — isi `album_cover_url`, `preview_url` per `spotify_track_id` (rate limit + retry) (5 jam)
- [ ] **P1-14** Laravel: `DatasetSyncController` — tombol jalankan sync, buat baris `sync_logs`, tampilkan progres (5 jam)
- [ ] **P1-15** Upsert idempotent berdasar `spotify_track_id` (jalankan 2× tidak menggandakan data) (2 jam)
  - **DoD**: tabel `songs` terisi; `sync_logs` mencatat total/berhasil/gagal; lagu tanpa preview tetap tersimpan (nullable)

### 1E. CRUD Rating (User)
- [ ] **P1-16** `RatingController` store/update (upsert per user+lagu), delete, `RatingRequest` (1–5) (3 jam)
- [ ] **P1-17** Komponen `rating-stars` (quick-rating 1–5 bintang, AJAX/fetch) (4 jam)
- [ ] **P1-18** Halaman riwayat rating (tabel: cover, judul, artis, bintang, tanggal) (3 jam)
- [ ] **P1-19** Feature test rating (nilai 0 / 6 / "abc" ditolak; rating kedua pada lagu sama = update) (2 jam)
  - **DoD**: tidak ada duplikat (user, lagu); constraint DB dan validasi aplikasi sama-sama menolak nilai di luar 1–5

### 1F. Dashboard dasar
- [ ] **P1-20** Dashboard user single-page: ringkasan (jumlah rating, rata-rata, genre favorit) + riwayat (4 jam)
- [ ] **P1-21** Dashboard admin: jumlah user, jumlah lagu, jumlah rating, distribusi bintang (4 jam)
- [ ] **P1-22** Audio preview player (`<audio>` bila `preview_url` ada, fallback embed Spotify) (3 jam)

**Milestone M1 (akhir Fase 1)**: user bisa daftar → pilih genre → melihat lagu → memberi rating; admin mengelola user & dataset.

---

## FASE 2 — Prioritas 2

### 2A. Semantic Lyric Search
- [ ] **P2-01** ML: `embedder.py` + `vector_store.py` (koleksi ChromaDB `lirik`, id = `id_song`) (4 jam)
- [ ] **P2-02** ML: `POST /embed/rebuild` — embed semua lagu `embedded_at IS NULL`, batch, update `embedded_at` (5 jam)
- [ ] **P2-03** ML: `POST /search/lyric` → top-K `{id_song, score}` (cosine) (3 jam)
- [ ] **P2-04** Laravel: `LyricSearchController` + `LyricSearchRequest` (tidak kosong, maks 500 karakter), tulis `search_logs` (4 jam)
- [ ] **P2-05** View hasil pencarian: kartu lagu + skor kemiripan + rating langsung (4 jam)
  - **DoD**: potongan lirik tidak persis sama tetap menemukan lagu yang benar di top-5 pada ≥ 10 sampel uji manual

### 2B. Rekomendasi Hybrid
- [ ] **P2-06** ML: `svd_recommender.py` — latih dari tabel ratings, simpan model, endpoint retrain (6 jam)
- [ ] **P2-07** ML: `hybrid.py` — jalur *user baru* (genre + lirik) dan *user aktif* (SVD + lirik), normalisasi 0–100, label warna (6 jam)
- [ ] **P2-08** ML: `POST /recommend` sesuai kontrak (lihat dokumen 04) (3 jam)
- [ ] **P2-09** Laravel: `RecommendationService` + cache hasil per user (mis. 10 menit, hapus saat rating berubah) (4 jam)
- [ ] **P2-10** Widget kartu rekomendasi di dashboard + `match-badge` (hijau/kuning/merah) (4 jam)
- [ ] **P2-11** Job terjadwal retrain SVD (`php artisan schedule:run` memanggil `/recommend/retrain`) (2 jam)
  - **DoD**: user dengan < 3 rating mendapat rekomendasi berbasis genre; user ≥ 3 rating mendapat hasil hybrid; urutan menurun berdasar `S_final`

### 2C. Statistik Admin & Polishing
- [ ] **P2-12** Halaman statistik admin: top lagu, rata-rata rating per genre, pencarian lirik terbanyak (5 jam)
- [ ] **P2-13** Evaluasi rekomendasi sederhana (RMSE SVD, hold-out 20%) untuk laporan (4 jam)
- [ ] **P2-14** Error state UI: ML service mati → tampilkan pesan ramah, bukan halaman 500 (2 jam)
- [ ] **P2-15** README, seed demo, dan skrip demo end-to-end (3 jam)

**Milestone M2**: seluruh fitur pada riset terpenuhi.

---

## Ringkasan beban

| Fase | Jumlah task | Estimasi kasar |
|---|---|---|
| 0 | 7 | ± 13 jam |
| 1 | 22 | ± 75 jam |
| 2 | 15 | ± 55 jam |

## Urutan kerja yang disarankan

`P0-07` (cek Spotify & dataset) → `P0-*` → `1A` → `1B` → `1C` → `1D` → `1E` → `1F` → **M1** → `2A` → `2B` → `2C`.
Mulai dari 1A–1C bisa paralel dengan 1D bila kerja berdua (web vs ML).
