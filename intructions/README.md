# MusicRec — Paket Dokumen & Migration

| Berkas | Isi |
|---|---|
| `docs/01-project-scaffolding.md` | Stack, arsitektur, struktur folder, langkah setup, risiko teknis |
| `docs/02-todo-task-breakdown.md` | Task per fase (P0 setup, P1 prioritas 1, P2 prioritas 2) + DoD |
| `docs/03-alur-flow.md` | Alur user/admin, route, sequence diagram, logika rekomendasi |
| `docs/04-kontrak-data-model.md` | ERD, relasi, kontrak field, kontrak ChromaDB & API |
| `database/migrations/` | Migration: users, genres, songs, ratings, search_logs, sync_logs |
| `database/seeders/DatabaseSeeder.php` | Genre awal + akun admin |
| `app/Models/` | Model Eloquent dengan custom primary key & relasi |

Pakai: salin `app/` dan `database/` ke project Laravel, hapus migration users bawaan, lalu `php artisan migrate --seed`.
Diagram memakai Mermaid (tampil di GitHub, VS Code dengan ekstensi Mermaid, dan Obsidian).
