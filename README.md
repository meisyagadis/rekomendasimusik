# Evaluasi pencarian lirik (TF-IDF + Cosine Similarity)

1. Letakkan `indonesian_song_lyric_emotion.csv` di folder ini.
2. `pip install -r requirements.txt` (hasil naskah diperoleh dengan Python 3.13.18).
3. Jalankan semua sel `evaluasi_lirik.ipynb`.

`hasil_query.csv` berisi 1.083 query (seed 42): indeks lagu (`id`), judul, kategori panjang,
teks query, dan peringkat dokumen relevan pertama (`rank`, kosong jika tidak ditemukan).
