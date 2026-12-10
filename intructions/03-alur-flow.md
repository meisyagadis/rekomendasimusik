# 03 — Dokumentasi Alur (Flow)

## 1. Alur Pengguna

### 1.1 User

```mermaid
flowchart TD
    A([Buka web]) --> B[Register]
    B -->|validasi OK| C[Simpan user role=user<br/>onboarding_selesai=false]
    C --> D[Onboarding: Genre suka apa?]
    D -->|min. 1 genre valid| E[Simpan genre_favorit<br/>onboarding_selesai=true]
    E --> F[Login]
    F --> G[Dashboard User]
    G --> H[Cari via potongan lirik]
    G --> I[Dengarkan preview]
    G --> J[Widget rekomendasi]
    H --> K[Hasil pencarian + skor]
    K --> L[Beri rating 1–5]
    I --> L
    J --> L
    L --> M[(ratings)]
    M --> N[Riwayat rating & rekomendasi diperbarui]
    N --> G
```

> **Catatan urutan Register → Onboarding → Login.** Pada riset, onboarding terjadi *sebelum* login. Agar onboarding tidak berjalan tanpa identitas, ada dua opsi:
> - **A (disarankan):** setelah register, user otomatis ter-autentikasi dan diarahkan ke onboarding. Halaman Login dipakai untuk kunjungan berikutnya. Middleware `EnsureOnboarded` memaksa user yang belum onboarding kembali ke halaman genre.
> - **B (literal):** simpan `id_user` di session sementara, jalankan onboarding, lalu paksa ke halaman Login.
>
> Dokumen ini memakai opsi A. Hasil akhirnya sama untuk user.

### 1.2 Admin

```mermaid
flowchart TD
    A([Buka web]) --> B[Login role=admin]
    B --> C[Dashboard Admin]
    C --> D[Kelola User<br/>CRUD]
    C --> E[Sinkronisasi Dataset<br/>Kaggle → Spotify → Embedding]
    C --> F[Rekap penggunaan & statistik rating]
    D --> G[(users)]
    E --> H[(songs, sync_logs, ChromaDB)]
    F --> I[(ratings, search_logs)]
```

Admin dibuat lewat seeder; registrasi publik selalu menghasilkan `role = user` (role tidak boleh diterima dari form publik).

## 2. Peta Route (Laravel)

| Method | URL | Controller@aksi | Guard |
|---|---|---|---|
| GET/POST | `/register` | RegisterController | guest |
| GET/POST | `/login`, POST `/logout` | LoginController | guest / auth |
| GET/POST | `/onboarding/genre` | OnboardingController@show,store | auth, role:user |
| GET | `/dashboard` | User\DashboardController | auth, role:user, onboarded |
| POST | `/search/lyric` | User\LyricSearchController@search | idem |
| POST | `/ratings` | RatingController@store (upsert) | idem |
| PUT/DELETE | `/ratings/{id_rating}` | RatingController@update,destroy | idem + milik sendiri |
| GET | `/ratings/riwayat` | RatingController@index | idem |
| GET | `/recommendations` | RecommendationController@index | idem |
| GET | `/admin` | Admin\DashboardController | auth, role:admin |
| resource | `/admin/users` | Admin\UserController | auth, role:admin |
| GET/POST | `/admin/dataset`, `/admin/dataset/sync` | DatasetSyncController | auth, role:admin |
| GET | `/admin/statistik` | StatistikController | auth, role:admin |

## 3. Alur Teknis per Fitur

### 3.1 Register & Onboarding

```mermaid
sequenceDiagram
    participant U as User
    participant C as Controller
    participant DB as MySQL
    U->>C: POST /register (nama, email, password)
    C->>C: Validasi (email unik, password ≥ 6)
    C->>DB: INSERT users (password di-hash, role=user)
    C-->>U: auto-login → redirect /onboarding/genre
    U->>C: POST /onboarding/genre (genre[])
    C->>DB: SELECT genres WHERE nama IN (...)  (validasi)
    C->>DB: UPDATE users SET genre_favorit="Pop, Rock", onboarding_selesai=1
    C-->>U: redirect /dashboard
```

### 3.2 Pencarian Lirik (Semantic Search)

```mermaid
sequenceDiagram
    participant U as User
    participant L as Laravel
    participant M as ML Service
    participant V as ChromaDB
    participant DB as MySQL
    U->>L: POST /search/lyric {query}
    L->>L: Validasi (tidak kosong, ≤ 500 char)
    L->>M: POST /search/lyric {query, top_k:10}
    M->>M: embed(query)
    M->>V: query by vector (cosine)
    V-->>M: [{id_song, score}]
    M-->>L: hasil
    L->>DB: SELECT songs WHERE id_song IN (...)
    L->>DB: INSERT search_logs
    L-->>U: Kartu lagu + skor + cover/preview + bintang rating
```

Metadata cover/preview **diambil saat sync** dan disimpan di `songs`, bukan dipanggil ke Spotify tiap pencarian (lebih cepat, hemat rate limit). Bila `album_cover_url` kosong, ML service boleh melengkapi secara lazy.

### 3.3 Rating (upsert)

```mermaid
flowchart LR
    A[Klik bintang 1–5] --> B{Validasi<br/>1 ≤ nilai ≤ 5<br/>lagu ada}
    B -- gagal --> X[422 + pesan]
    B -- ok --> C{Rating user+lagu<br/>sudah ada?}
    C -- belum --> D[INSERT ratings]
    C -- sudah --> E[UPDATE rating_val]
    D --> F[Hapus cache rekomendasi user]
    E --> F
    F --> G[Respon JSON → UI update]
```

### 3.4 Sinkronisasi Dataset (Admin)

```mermaid
flowchart TD
    A[Admin klik Sync] --> B[Buat sync_logs: sumber=kaggle, status=berjalan]
    B --> C[ML: baca CSV Kaggle, normalisasi kolom]
    C --> D[Upsert songs by spotify_track_id]
    D --> E[Buat sync_logs: sumber=spotify]
    E --> F[ML: spotipy → album_cover_url, preview_url]
    F --> G[Buat sync_logs: sumber=embedding]
    G --> H[ML: embed lirik embedded_at IS NULL → ChromaDB]
    H --> I[Set songs.embedded_at]
    I --> J[Update sync_logs: sukses/gagal, total, berhasil, gagal]
```

Setiap tahap boleh gagal sebagian; baris gagal dihitung di `gagal` dan tidak menghentikan tahap lain.

## 4. Logika Rekomendasi

### 4.1 Penentuan jalur

```mermaid
flowchart TD
    A[Request rekomendasi user X] --> B{Jumlah rating X < 3?}
    B -- Ya: User Baru --> C[Skor genre + skor lirik]
    B -- Tidak: User Aktif --> D[Skor SVD + skor lirik]
    C --> E[S_final 0–100]
    D --> E
    E --> F[Buang lagu yang sudah di-rating X]
    F --> G[Urut menurun, ambil top-N]
    G --> H{S_final}
    H -- "> 80" --> I[🟢 Hijau]
    H -- "50–79" --> J[🟡 Kuning]
    H -- "< 50" --> K[🔴 Merah]
```

> **Asumsi:** "User Baru (Rating < 3)" ditafsirkan sebagai **jumlah rating yang diberikan user kurang dari 3**, bukan nilai bintang. Kalau maksudmu nilai bintang rata-rata, ubah `User::isNewUser()` dan kondisi di `hybrid.py`.

### 4.2 Rumus (nilai awal, bisa dituning)

Semua komponen dinormalisasi ke **0–1**, `S_final` dikali 100.

**User Baru**
```
S_genre   = 1 jika songs.genre ∈ genre_favorit user, selain itu 0   (boleh diberi bobot per urutan pilihan)
S_lirik   = cosine( embedding lagu , centroid )
            centroid = rata-rata embedding lagu yang sudah di-rating user (jika ada),
                       jika belum ada → embedding query pencarian terakhir,
                       jika belum ada pula → S_lirik = 0 (hanya genre yang bekerja)
S_final   = 100 × ( w_g · S_genre + (1 − w_g) · S_lirik )          w_g = 0.6
```

**User Aktif**
```
S_svd     = (prediksi_rating_SVD − 1) / 4          # skala 1–5 → 0–1
S_lirik   = rata-rata cosine ke lagu ber-rating ≥ 4 milik user  (content-based)
S_final   = 100 × ( α · S_svd + (1 − α) · S_lirik )                α = 0.6
```

Bobot `w_g` dan `α` disimpan di `config/recommender.php` (Laravel) / `config.py` (ML), bukan di-hardcode.

**Fallback:** bila SVD belum bisa dilatih (data terlalu sedikit) atau lagu tidak dikenal SVD (item baru), pakai `S_lirik` saja.

### 4.3 Label warna

| S_final | Label | Warna |
|---|---|---|
| > 80 | Match tinggi | Hijau |
| 50 – 79 | Match sedang | Kuning |
| < 50 | Match rendah | Merah |

Batas 80 tepat jatuh ke Kuning (riset menulis "> 80" untuk hijau dan "50–79" untuk kuning). Bulatkan `S_final` ke bilangan bulat sebelum menentukan label agar tidak ada celah (mis. 79,6).

## 5. Penanganan Error

| Situasi | Perilaku |
|---|---|
| ML service mati / timeout | Pencarian & rekomendasi menampilkan pesan "layanan sedang tidak tersedia"; rating & riwayat tetap jalan |
| `preview_url` null | Sembunyikan tombol play, tampilkan embed Spotify atau ikon non-aktif |
| Query lirik kosong | 422, pesan validasi |
| Rating di luar 1–5 | 422 (aplikasi) dan ditolak CHECK constraint (DB) |
| Email duplikat | 422 pada kolom email |
| Sync gagal sebagian | `sync_logs.status = gagal` atau `sukses` dengan `gagal > 0`; pesan di `pesan_error` |
