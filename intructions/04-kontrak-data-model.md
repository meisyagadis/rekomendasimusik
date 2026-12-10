# 04 — Kontrak Data Model

Dokumen ini adalah **sumber kebenaran** untuk migration, model, validasi, dan JSON antar-layanan.
Penanda: **[RISET]** = ada di riset kamu · **[TAMBAHAN]** = ditambahkan karena dibutuhkan alur (boleh dihapus, lihat catatan).

## 1. Relasi (ERD)

```mermaid
erDiagram
    users ||--o{ ratings : "memberi (1:N)"
    songs ||--o{ ratings : "dinilai (1:N)"
    users ||--o{ search_logs : "mencari (1:N)"
    songs ||--o{ search_logs : "hasil teratas (1:N, nullable)"
    users ||--o{ sync_logs : "admin menjalankan (1:N, nullable)"
    genres }o..o{ users : "validasi genre_favorit (logis, bukan FK)"
    genres }o..o{ songs : "validasi songs.genre (logis, bukan FK)"

    users {
        bigint id_user PK
        varchar nama
        varchar email UK
        varchar password
        enum role
        text genre_favorit
        bool onboarding_selesai
    }
    songs {
        bigint id_song PK
        varchar spotify_track_id UK
        varchar judul_lagu
        varchar nama_artis
        varchar genre
        text lirik
        varchar album_cover_url
        varchar preview_url
        timestamp embedded_at
    }
    ratings {
        bigint id_rating PK
        bigint id_user FK
        bigint id_song FK
        tinyint rating_val
        timestamp created_at
        timestamp updated_at
    }
    genres {
        bigint id_genre PK
        varchar nama_genre UK
    }
    search_logs {
        bigint id_log PK
        bigint id_user FK
        text query_lirik
        smallint jumlah_hasil
        bigint id_song_teratas FK
        decimal skor_teratas
    }
    sync_logs {
        bigint id_sync PK
        bigint id_admin FK
        enum sumber
        enum status
        int total_baris
        int berhasil
        int gagal
    }
```

### Tabel relasi

| Relasi | Kardinalitas | FK | On delete | Status |
|---|---|---|---|---|
| `users` → `ratings` | 1 : N | `ratings.id_user` | CASCADE | **[RISET]** |
| `songs` → `ratings` | 1 : N | `ratings.id_song` | CASCADE | **[RISET]** |
| `users` ↔ `songs` via `ratings` | M : N (pivot membawa `rating_val`) | — | — | turunan |
| `users` → `search_logs` | 1 : N | `search_logs.id_user` | CASCADE | **[TAMBAHAN]** untuk rekap admin |
| `songs` → `search_logs` | 1 : N (nullable) | `search_logs.id_song_teratas` | SET NULL | **[TAMBAHAN]** |
| `users`(admin) → `sync_logs` | 1 : N (nullable) | `sync_logs.id_admin` | SET NULL | **[TAMBAHAN]** untuk riwayat sync |
| `genres` ⇢ `users.genre_favorit` | logis | tidak ada FK | — | **[TAMBAHAN]** sumber validasi genre |

Catatan desain:
- `genre_favorit` tetap **string dipisah koma** sesuai riset. Konsekuensinya tidak ada integritas referensial ke `genres`; validasi dilakukan di `OnboardingRequest`/`StoreUserRequest`. Bila nanti butuh query "semua user penyuka Jazz" yang efisien, ganti dengan pivot `user_genre` (perubahan kecil, pisahkan jadi migration baru).
- `songs.genre` satu nilai per lagu. Dataset Kaggle yang punya banyak genre per lagu perlu aturan normalisasi saat sync (mis. ambil genre pertama).
- Bila ingin versi minimal persis riset: hapus migration `genres`, `search_logs`, `sync_logs`, dan kolom `onboarding_selesai`, `embedded_at`, `updated_at`. Konsekuensinya: validasi genre memakai daftar konstanta, rekap pencarian admin tidak tersedia, dan penanda onboarding diganti dengan `genre_favorit IS NULL`.

## 2. Kontrak Field

### 2.1 `users`

| Field | Tipe DB | Constraint | Validasi aplikasi | Catatan |
|---|---|---|---|---|
| `id_user` | BIGINT UNSIGNED | PK, AI | — | **[RISET]** (riset menulis integer; Laravel `id()` = bigint) |
| `nama` | VARCHAR(100) | NOT NULL | required, string, max:100 | **[RISET]** |
| `email` | VARCHAR(100) | NOT NULL, UNIQUE | required, email, max:100, unique | **[RISET]** |
| `password` | VARCHAR(255) | NOT NULL | required, min:6 (saat create) | **[RISET]** simpan hash; jangan pernah kembalikan di respons |
| `role` | ENUM('admin','user') | NOT NULL, default `user` | in:admin,user | **[RISET]** hanya admin yang boleh mengisi |
| `genre_favorit` | TEXT | NULL | tiap item ∈ `genres.nama_genre`, min 1 saat onboarding | **[RISET]** format `"Pop, Rock, Jazz"` (pemisah `, `) |
| `onboarding_selesai` | TINYINT(1) | NOT NULL, default 0 | — | **[TAMBAHAN]** |
| `remember_token`, `created_at`, `updated_at` | — | — | — | bawaan Laravel |

### 2.2 `songs`

| Field | Tipe DB | Constraint | Sumber | Catatan |
|---|---|---|---|---|
| `id_song` | BIGINT UNSIGNED | PK, AI | sistem | **[RISET]** |
| `spotify_track_id` | VARCHAR(100) | NOT NULL, UNIQUE | Kaggle / Spotify | **[RISET]** kunci upsert sync |
| `judul_lagu` | VARCHAR(150) | NOT NULL | Kaggle | **[RISET]** |
| `nama_artis` | VARCHAR(150) | NOT NULL | Kaggle | **[RISET]** |
| `genre` | VARCHAR(100) | NULL | Kaggle | **[RISET]** (dibuat nullable karena data dataset bisa kosong) |
| `lirik` | LONGTEXT | NULL | Kaggle | **[RISET]** bertipe TEXT; LONGTEXT agar tidak terpotong |
| `album_cover_url` | VARCHAR(255) | NULL | Spotify API | **[RISET]** |
| `preview_url` | VARCHAR(255) | NULL | Spotify API | **[RISET]** sering null |
| `embedded_at` | TIMESTAMP | NULL | ML service | **[TAMBAHAN]** null = belum di ChromaDB |

### 2.3 `ratings`

| Field | Tipe DB | Constraint | Validasi | Catatan |
|---|---|---|---|---|
| `id_rating` | BIGINT UNSIGNED | PK, AI | — | **[RISET]** |
| `id_user` | BIGINT UNSIGNED | FK → `users.id_user`, NOT NULL | diambil dari `auth()->id()`, **bukan dari input** | **[RISET]** |
| `id_song` | BIGINT UNSIGNED | FK → `songs.id_song`, NOT NULL | required, `exists:songs,id_song` | **[RISET]** |
| `rating_val` | TINYINT UNSIGNED | NOT NULL, CHECK 1..5 | required, integer, between:1,5 | **[RISET]** |
| `created_at` | TIMESTAMP | default CURRENT_TIMESTAMP | — | **[RISET]** |
| `updated_at` | TIMESTAMP | NULL, on update | — | **[TAMBAHAN]** |
| *(unique)* | `(id_user, id_song)` | UNIQUE | — | **[TAMBAHAN]** satu rating per user per lagu |

### 2.4 `genres` **[TAMBAHAN]**
`id_genre` PK · `nama_genre` VARCHAR(100) UNIQUE.

### 2.5 `search_logs` **[TAMBAHAN]**
`id_log` PK · `id_user` FK · `query_lirik` TEXT · `jumlah_hasil` SMALLINT · `id_song_teratas` FK null · `skor_teratas` DECIMAL(5,4) · `created_at`.

### 2.6 `sync_logs` **[TAMBAHAN]**
`id_sync` PK · `id_admin` FK null · `sumber` ENUM(kaggle, spotify, embedding) · `status` ENUM(berjalan, sukses, gagal) · `total_baris` · `berhasil` · `gagal` · `pesan_error` TEXT null · `mulai_at` · `selesai_at` null.

## 3. Kontrak ChromaDB

| Properti | Nilai |
|---|---|
| Collection | `lirik_lagu` |
| `id` dokumen | `str(id_song)` |
| `document` | teks lirik (dibersihkan) |
| `embedding` | vektor dari model embedding (dimensi mengikuti model) |
| `metadata` | `{ "id_song": int, "genre": str, "judul": str, "artis": str }` |
| Metrik jarak | `cosine` (`score = 1 − distance`) |

Aturan konsistensi: `songs.embedded_at IS NOT NULL` ⇔ ada dokumen dengan id tersebut di ChromaDB. Menghapus lagu di MySQL harus memanggil `DELETE /embed/{id_song}`.

## 4. Kontrak API Laravel ⇄ ML Service

Semua request membawa header `Authorization: Bearer <ML_SERVICE_TOKEN>`, `Content-Type: application/json`. Timeout Laravel: 10 detik (pencarian/rekomendasi), sync berjalan asinkron.

### 4.1 `POST /search/lyric`
```json
// request
{ "query": "potongan lirik...", "top_k": 10 }
// response 200
{ "results": [ { "id_song": 12, "score": 0.8731 } ], "took_ms": 84 }
```
`score` 0–1, urut menurun. Validasi: `query` 1–500 karakter, `top_k` 1–50.

### 4.2 `POST /recommend`
```json
// request
{
  "id_user": 5,
  "genre_favorit": ["Pop", "Rock"],
  "jumlah_rating": 2,
  "exclude_song_ids": [3, 9],
  "last_query": "optional, teks pencarian terakhir",
  "top_n": 12
}
// response 200
{
  "mode": "user_baru",            // "user_baru" | "user_aktif" | "fallback_lirik"
  "items": [
    {
      "id_song": 21,
      "s_final": 86,              // integer 0–100
      "label": "hijau",           // "hijau" | "kuning" | "merah"
      "komponen": { "genre": 1.0, "lirik": 0.62, "svd": null }
    }
  ]
}
```
Laravel mengambil detail lagu (judul, cover, preview) dari MySQL berdasar `id_song`; ML service tidak mengirim ulang metadata.

### 4.3 `POST /recommend/retrain`
Respons: `{ "status": "ok", "jumlah_rating": 1423, "rmse": 0.94, "trained_at": "2026-11-02T10:00:00Z" }`.

### 4.4 `POST /sync/{sumber}` — `sumber` ∈ `kaggle | spotify | embedding`
```json
// request
{ "id_sync": 7 }
// response 202 (job diterima)
{ "accepted": true, "id_sync": 7 }
```
ML service memperbarui progres lewat callback `PATCH /internal/sync/{id_sync}` ke Laravel (atau menulis langsung ke tabel `sync_logs`). Pilih salah satu dan tetapkan di P1-14.

### 4.5 Format error
```json
{ "error": { "code": "VALIDATION_ERROR", "message": "query tidak boleh kosong" } }
```
Kode: `VALIDATION_ERROR` (422), `UNAUTHORIZED` (401), `NOT_READY` (503, mis. model belum dilatih / ChromaDB kosong), `UPSTREAM_ERROR` (502, Spotify gagal).

## 5. Kontrak Respons Halaman (untuk View)

Kartu rekomendasi/pencarian memakai struktur yang sama:
```json
{
  "id_song": 21, "judul_lagu": "…", "nama_artis": "…", "genre": "Pop",
  "album_cover_url": "https://…", "preview_url": null,
  "skor": 86, "label": "hijau",
  "rating_saya": 4
}
```
`rating_saya` null bila user belum menilai. Pencarian lirik mengisi `skor` dari cosine × 100; rekomendasi mengisi dari `s_final`.
