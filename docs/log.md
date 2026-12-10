# Log Pekerjaan Proyek MusicRec (PHP Native)

---

## [2026-11-18] Migrasi Total Dataset Lokal 361 Lagu Indonesia & Integrasi Spotify Web API
- **Kebutuhan**: 
  - Mengganti seluruh dataset lama (~2.043 lagu Kaggle 2023) dengan dataset lokal Indonesia 361 lagu dari penelitian akademik (Artikel_Rekomendasi_Musik_IT-Edu_revisi_12.docx).
  - Menyesuaikan struktur tabel database songs dengan kolom reff dan emotion.
  - Memperbarui master genres menjadi 6 genre: Pop, Pop Rock, Jazz/R&B, Folk/Indie, Pop Melayu/Dangdut, Lainnya.
  - Memperbarui model TF-IDF Vector Space Model (VSM) dengan unigram + bigram (24.544 term unik) dan Content-Based Filtering.
  - Menghubungkan metadata cover album dan pemutar lagu via Spotify Web API secara live tanpa mengotori tabel dataset lokal.
- **Implementasi**:
  - database/schema.sql & database/migrate_new_dataset.php: Menambahkan kolom reff (LONGTEXT) dan emotion (VARCHAR(50)), membersihkan tabel lagu lama, serta memperbarui 6 kategori genre master.
  - database/import_and_sync_spotify.php: Mengimpor 361 lagu dari file CSV database/dataset/indonesian_song_lyric_emotion.csv dan melakukan sinkronisasi dengan Spotify Web API (356/361 atau 98,6% berhasil mencocokkan track ID dan cover album resmi).
  - app/Services/TfIdfService.php: Membangun mesin VSM TF-IDF lengkap dengan pembersihan tanda baca, case folding, filter stopword 38 kata, tokenisasi kata tunggal dan bi-gram (menghasilkan tepat 4.241 unigram + 20.303 bigram = 24.544 istilah unik).
  - app/Controllers/User/LyricSearchController.php: Mengintegrasikan pencarian lirik lokal TF-IDF (badge Dataset) dan pencarian global Spotify API (badge Spotify API) secara in-memory murni tanpa menyimpan lagu Spotify ke tabel dataset lokal.
- **Hasil Verifikasi**:
  - Tabel songs di db_musik berisi tepat 361 lagu Indonesia (Sedih: 151, Bahagia: 130, Marah: 47, Takut: 33).
  - Lagu pertama: Surat Cinta oleh Vina Panduwinata (Pop, bahagia).
  - Lagu terakhir: Biadab oleh Ashanty (Pop, marah).
- Status: **100% Selesai & Terverifikasi**.
