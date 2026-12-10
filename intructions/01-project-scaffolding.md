# 01 — Project Scaffolding: MusicRec

## Keputusan stack (asumsi — ubah bila perlu)

Scope kamu membolehkan Laravel atau Python. Karena kamu minta **migration** dan pola **MVC**, dokumen ini memakai:

| Lapisan | Pilihan | Alasan |
|---|---|---|
| Web (MVC) | **Laravel 11/12** (PHP 8.2+) | Migration, Eloquent, auth, validasi bawaan |
| Frontend | Blade + **Tailwind CSS** (Vite) | Sesuai scope |
| DB relasional | **MySQL 8.0.16+** | Butuh `CHECK` constraint untuk rating 1–5 |
| ML Microservice | **Python FastAPI** | Ekosistem NLP, `spotipy`, SVD, ChromaDB semuanya Python |
| Vector DB | **ChromaDB** (persistent) | Simpan embedding lirik |
| Embedding | `sentence-transformers` (mis. `paraphrase-multilingual-MiniLM-L12-v2`) | Lirik bisa campur bahasa Indonesia/Inggris |
| Matrix Factorization | `scikit-surprise` (SVD) atau `TruncatedSVD` scikit-learn | Rekomendasi CF |

Laravel **tidak** menghitung ML. Laravel = Controller/Model/View, lalu memanggil ML Service lewat HTTP.

## Arsitektur singkat

```
Browser ──> Laravel (MVC) ──> MySQL  (users, songs, ratings, logs)
                │
                └── HTTP/JSON ──> FastAPI ML Service ──> ChromaDB (vektor lirik)
                                        │
                                        ├── Spotify API (spotipy)
                                        └── Dataset Kaggle (CSV)
```

## Struktur folder

```
musicrec/                         # repo Laravel
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/             # RegisterController, LoginController
│   │   │   ├── OnboardingController.php
│   │   │   ├── User/             # DashboardController, LyricSearchController,
│   │   │   │                     # RatingController, RecommendationController
│   │   │   └── Admin/            # DashboardController, UserController,
│   │   │                         # DatasetSyncController, StatistikController
│   │   ├── Middleware/           # EnsureRole.php, EnsureOnboarded.php
│   │   └── Requests/             # StoreUserRequest, UpdateUserRequest,
│   │                             # OnboardingRequest, RatingRequest, LyricSearchRequest
│   ├── Models/                   # User, Song, Rating, Genre, SearchLog, SyncLog  (sudah dibuat)
│   └── Services/                 # LAYER TAMBAHAN supaya Controller tetap tipis
│       ├── MlServiceClient.php   # wrapper Http::baseUrl(ML_SERVICE_URL)
│       ├── RecommendationService.php
│       └── RatingService.php
├── database/
│   ├── migrations/               # (sudah dibuat)
│   └── seeders/                  # DatabaseSeeder (genre + admin)
├── resources/views/
│   ├── layouts/                  # app.blade.php, admin.blade.php
│   ├── auth/                     # register, login
│   ├── onboarding/genre.blade.php
│   ├── user/                     # dashboard, search, history
│   ├── admin/                    # dashboard, users/*, dataset, statistik
│   └── components/               # song-card, rating-stars, match-badge
├── routes/web.php
├── tests/Feature | tests/Unit
├── docs/                         # dokumen ini
└── ml-service/                   # repo/folder terpisah (Python)
    ├── app/
    │   ├── main.py               # FastAPI app
    │   ├── config.py             # env: SPOTIFY_*, CHROMA_PATH, MODEL_NAME
    │   ├── routers/              # search.py, recommend.py, sync.py, health.py
    │   ├── services/
    │   │   ├── embedder.py       # load model, encode lirik
    │   │   ├── vector_store.py   # wrapper ChromaDB
    │   │   ├── spotify_client.py # spotipy: cover, preview_url
    │   │   ├── svd_recommender.py
    │   │   └── hybrid.py         # hitung S_final + label warna
    │   └── schemas.py            # Pydantic = kontrak JSON
    ├── data/                     # CSV Kaggle (jangan di-commit)
    ├── chroma_db/                # persisten (gitignore)
    ├── requirements.txt
    └── .env
```

## Langkah setup

```bash
# 1. Laravel
composer create-project laravel/laravel musicrec
cd musicrec

# 2. Salin migration, model, seeder dari paket ini ke project
#    - HAPUS migration users bawaan, ganti dengan 0001_01_01_000000_create_users_table.php
#    - Timpa app/Models/User.php

# 3. Tailwind (sesuaikan dengan versi Laravel yang terpasang; v12 sudah menyertakannya)
npm install
npm install -D tailwindcss

# 4. .env
#    DB_CONNECTION=mysql
#    DB_DATABASE=musicrec
#    SESSION_DRIVER=database
#    ML_SERVICE_URL=http://127.0.0.1:8001
#    ML_SERVICE_TOKEN=ganti-dengan-secret

# 5. Buat database kosong 'musicrec' lalu:
php artisan migrate --seed

# 6. Jalankan
php artisan serve
npm run dev
```

```bash
# ML Service (folder ml-service/)
python -m venv .venv && source .venv/bin/activate     # Windows: .venv\Scripts\activate
pip install fastapi "uvicorn[standard]" chromadb sentence-transformers \
            spotipy pandas scikit-learn scikit-surprise python-dotenv pydantic
pip freeze > requirements.txt
uvicorn app.main:app --port 8001 --reload
```

`.env` ML service: `SPOTIFY_CLIENT_ID`, `SPOTIFY_CLIENT_SECRET`, `CHROMA_PATH=./chroma_db`, `MODEL_NAME=...`, `SERVICE_TOKEN` (harus sama dengan `ML_SERVICE_TOKEN` Laravel).

## Konvensi

- **Custom primary key**: semua model wajib set `$primaryKey` (`id_user`, `id_song`, dst.) — sudah di model yang disediakan.
- **Controller tipis**, logika di `Services/`; validasi di `FormRequest`.
- **Role guard**: route group `middleware(['auth','role:admin'])` dan `['auth','role:user','onboarded']`.
- **Penamaan**: tabel & kolom Bahasa Indonesia mengikuti kontrak; kode (class, method) bebas Inggris.
- **Git**: branch `main` / `dev` / `feat/<kode-task>` (kode dari `02-todo-task-breakdown.md`).

## Risiko teknis yang perlu dicek sejak awal

1. **Spotify `preview_url`**: sejak akhir 2024 Spotify membatasi sebagian endpoint/fitur (termasuk preview 30 detik) untuk aplikasi baru. Cek dulu dengan 1 request nyata. Kolom `preview_url` sudah `nullable`; cadangan: pakai **Spotify embed iframe** (`open.spotify.com/embed/track/{spotify_track_id}`).
2. **Dataset Kaggle**: pastikan dataset punya kolom lirik **dan** `spotify_track_id` (atau minimal judul+artis untuk dicocokkan via Spotify search). Tanpa itu, kolom `spotify_track_id` (unique, wajib) tidak bisa terisi.
3. **SVD butuh data rating cukup**. Di awal rating akan sedikit — itulah sebabnya ada jalur "user baru" (genre + lirik) dan fallback di `hybrid.py`.
4. **Ukuran embedding**: ribuan lagu × lirik panjang = proses embedding lama. Jalankan sebagai job batch (lihat `sync_logs`), jangan di request web.
