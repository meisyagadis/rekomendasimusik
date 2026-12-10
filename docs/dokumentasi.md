# Dokumentasi Proyek MusicRec — Sistem Rekomendasi Musik (PHP Native)

## 1. Pendahuluan
MusicRec adalah aplikasi web sistem rekomendasi musik berbasis **PHP Native** murni dengan arsitektur **Model-View-Controller (MVC)**. Aplikasi ini dirancang untuk menyajikan pengalaman rekomendasi musik yang personal, pencarian semantik berdasarkan penggalan lirik, pemutaran preview lagu, serta panel administrasi dataset dan statistik penggunaan.

Aplikasi ini menggunakan database MySQL lokal dengan nama: **`db_musik`**.

---

## 2. Struktur Proyek
```
d:/xampp/htdocs/rekomendasimusik/
├── app/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── DatasetSyncController.php
│   │   │   ├── StatistikController.php
│   │   │   └── UserController.php
│   │   ├── Auth/
│   │   │   ├── LoginController.php
│   │   │   └── RegisterController.php
│   │   ├── User/
│   │   │   ├── DashboardController.php
│   │   │   └── LyricSearchController.php
│   │   ├── OnboardingController.php
│   │   ├── RatingController.php
│   │   └── RecommendationController.php
│   ├── Core/
│   │   ├── Controller.php
│   │   ├── Database.php
│   │   ├── Helpers.php
│   │   └── Router.php
│   ├── Middlewares/
│   │   ├── AuthMiddleware.php
│   │   ├── EnsureOnboarded.php
│   │   ├── EnsureRoleAdmin.php
│   │   ├── EnsureRoleUser.php
│   │   └── GuestMiddleware.php
│   ├── Models/
│   │   ├── Genre.php
│   │   ├── Rating.php
│   │   ├── SearchLog.php
│   │   ├── Song.php
│   │   ├── SyncLog.php
│   │   └── User.php
│   └── Services/
│       ├── RecommendationService.php
│       └── SemanticLyricSearchService.php
├── config/
│   └── database.php
├── database/
│   ├── migrate.php
│   ├── schema.sql
│   └── seed.php
├── docs/
│   ├── dokumentasi.md
│   └── log.md
├── intructions/
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── users/
│       │   │   ├── create.php
│       │   │   ├── edit.php
│       │   │   └── index.php
│       │   ├── dashboard.php
│       │   ├── dataset.php
│       │   └── statistik.php
│       ├── auth/
│       │   ├── login.php
│       │   └── register.php
│       ├── components/
│       │   └── song_card.php
│       ├── layouts/
│       │   ├── footer.php
│       │   └── header.php
│       ├── onboarding/
│       │   └── genre.php
│       └── user/
│           ├── dashboard.php
│           ├── ratings_history.php
│           ├── recommendations.php
│           └── search.php
├── routes/
│   └── web.php
├── tests/
│   └── test_core.php
├── .htaccess
└── index.php
```

---

## 3. Skema Basis Data (`db_musik`)

Semua tabel dibuat melalui script migrasi `database/migrate.php` berbasis SQL `database/schema.sql` sesuai kontrak:

1. **`users`**:
   - `id_user` (BIGINT UNSIGNED, Primary Key, Auto Increment)
   - `nama` (VARCHAR 100, Not Null)
   - `email` (VARCHAR 100, Unique, Not Null)
   - `password` (VARCHAR 255, Bcrypt Hash, Not Null)
   - `role` (ENUM('admin', 'user'), Default 'user')
   - `genre_favorit` (TEXT, format koma seperti "Pop, Rock")
   - `onboarding_selesai` (TINYINT 1, Default 0)
   - `created_at`, `updated_at` (Timestamp)

2. **`genres`**:
   - `id_genre` (BIGINT UNSIGNED, Primary Key, Auto Increment)
   - `nama_genre` (VARCHAR 100, Unique, Not Null)
   - `created_at`, `updated_at` (Timestamp)

3. **`songs`**:
   - `id_song` (BIGINT UNSIGNED, Primary Key, Auto Increment)
   - `spotify_track_id` (VARCHAR 100, Unique, Not Null — Kunci Upsert Idempotent)
   - `judul_lagu` (VARCHAR 150, Not Null)
   - `nama_artis` (VARCHAR 150, Not Null)
   - `genre` (VARCHAR 100, Nullable)
   - `lirik` (LONGTEXT, Nullable)
   - `album_cover_url` (VARCHAR 255, Nullable)
   - `preview_url` (VARCHAR 255, Nullable)
   - `embedded_at` (TIMESTAMP, Nullable)
   - `created_at`, `updated_at` (Timestamp)

4. **`ratings`**:
   - `id_rating` (BIGINT UNSIGNED, Primary Key, Auto Increment)
   - `id_user` (FK → `users.id_user`, ON DELETE CASCADE)
   - `id_song` (FK → `songs.id_song`, ON DELETE CASCADE)
   - `rating_val` (TINYINT UNSIGNED, CHECK BETWEEN 1 AND 5)
   - UNIQUE KEY `ratings_user_song_unique` (`id_user`, `id_song`)
   - `created_at`, `updated_at` (Timestamp)

5. **`search_logs`**:
   - `id_log` (BIGINT UNSIGNED, Primary Key, Auto Increment)
   - `id_user` (FK → `users.id_user`, ON DELETE CASCADE)
   - `query_lirik` (TEXT, Not Null)
   - `jumlah_hasil` (SMALLINT, Default 0)
   - `id_song_teratas` (FK → `songs.id_song`, ON DELETE SET NULL, Nullable)
   - `skor_teratas` (DECIMAL(5,4), Nullable)
   - `created_at` (Timestamp)

6. **`sync_logs`**:
   - `id_sync` (BIGINT UNSIGNED, Primary Key, Auto Increment)
   - `id_admin` (FK → `users.id_user`, ON DELETE SET NULL, Nullable)
   - `sumber` (ENUM('kaggle', 'spotify', 'embedding'))
   - `status` (ENUM('berjalan', 'sukses', 'gagal'))
   - `total_baris`, `berhasil`, `gagal` (INT)
   - `pesan_error` (TEXT, Nullable)
   - `mulai_at`, `selesai_at` (Timestamp)

---

## 4. Fitur Utama & Alur Pengguna

### 4.1 Autentikasi & Onboarding Genre
- **Registrasi**: User baru mendaftar dengan nama, email unik, dan password minimal 6 karakter. Sistem langsung melakukan auto-login dan mengarahkan user ke halaman Onboarding.
- **Onboarding Genre**: User memilih minimal 1 genre musik favorit melalui tampilan kartu multi-select. Preferensi disimpan ke `users.genre_favorit` dan status `onboarding_selesai` diset `1`.
- **Login & Role Guarding**:
  - Role `admin` langsung diarahkan ke `/admin`.
  - Role `user` diarahkan ke `/dashboard` jika sudah onboarding, atau dipaksa ke `/onboarding/genre` oleh `EnsureOnboarded` middleware.
  - Akses ilegal user biasa ke rute `/admin/*` ditolak dengan respon HTTP 403.

### 4.2 Dashboard & Eksplorasi Lagu
- Ringkasan statistik pengguna (total lagu dinilai, rata-rata bintang, genre favorit).
- Widget rekomendasi hybrid cerdas.
- Katalog eksplorasi lagu dengan audio player preview resmi atau Spotify iframe embed.

### 4.3 Semantic Lyric Search
- Menggunakan `SemanticLyricSearchService` dengan vector cosine similarity dan tokenisasi N-gram.
- Pengguna cukup mengetik potongan lirik (misal: *"blinded by the lights"* atau *"merasa rapuh sejenak"*).
- Menampilkan hasil lagu dengan skor kecocokan 0–100% dan badge label warna:
  - 🟢 **Hijau**: Skor > 80% (Match Tinggi)
  - 🟡 **Kuning**: Skor 50–79% (Match Sedang)
  - 🔴 **Merah**: Skor < 50% (Match Rendah)
- Setiap query otomatis dicatat ke tabel `search_logs`.

### 4.4 Quick Rating (AJAX Upsert)
- Pengguna dapat memberikan rating 1-5 bintang pada kartu lagu manapun secara interaktif tanpa reload halaman.
- Sistem mengeksekusi upsert (INSERT jika belum ada rating, UPDATE jika sudah ada rating pada lagu yang sama).
- Divalidasi di sisi aplikasi dan database (CHECK constraint 1..5).

### 4.5 Panel Administrasi
- **Dashboard Admin**: Metrik KPI jumlah user, total katalog, total rating, dan grafik distribusi persentase bintang (1–5).
- **CRUD Pengguna**:
  - Melihat daftar user dengan pencarian dan pagination.
  - Tambah pengguna baru (role user / admin).
  - Edit pengguna (password dapat dikosongkan jika tidak ingin diubah).
  - Hapus pengguna (dengan proteksi admin tidak dapat menghapus akunnya sendiri).
- **Sinkronisasi Dataset & Spotify**:
  - Tombol sinkronisasi idempotent berdasar `spotify_track_id`.
  - Log audit aktivitas di tabel `sync_logs`.
- **Statistik & Analitik**:
  - Top 10 lagu rating terbanyak.
  - Rata-rata rating per genre musik.
  - Tren query lirik terbanyak dari `search_logs`.
  - Evaluasi akurasi model rekomendasi (RMSE SVD).

---

## 5. Kredensial Demo Awal

| Peran | Alamat Email | Kata Sandi | Akses Route |
|---|---|---|---|
| **Administrator** | `admin@musicrec.local` | `password` | `/admin` |
| **Pengguna Demo** | `user@musicrec.local` | `password` | `/dashboard` |

*(Tersedia tombol satu-klik "Kredensial Cepat Demo" pada halaman login untuk memudahkan pengujian).*

---

## 6. Cara Menjalankan & Menguji Proyek

1. **Jalankan Apache & MySQL di XAMPP Control Panel**.
2. **Jalankan Migrasi Database**:
   ```bash
   php database/migrate.php
   ```
3. **Jalankan Seeder Data Awal**:
   ```bash
   php database/seed.php
   ```
4. **Jalankan Unit & Feature Test**:
   ```bash
   php tests/test_core.php
   ```
5. **Buka di Web Browser**:
   Buka URL: [http://localhost/rekomendasimusik/](http://localhost/rekomendasimusik/)
