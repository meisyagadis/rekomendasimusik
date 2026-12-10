-- Migration Script for MusicRec (db_musik)
-- Follows strict contract in intructions/04-kontrak-data-model.md

SET FOREIGN_KEY_CHECKS = 0;

-- 1. Tabel users
CREATE TABLE IF NOT EXISTS `users` (
    `id_user` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    `genre_favorit` TEXT NULL,
    `onboarding_selesai` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_user`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Tabel genres
CREATE TABLE IF NOT EXISTS `genres` (
    `id_genre` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `nama_genre` VARCHAR(100) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_genre`),
    UNIQUE KEY `genres_nama_genre_unique` (`nama_genre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Tabel songs
CREATE TABLE IF NOT EXISTS `songs` (
    `id_song` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `spotify_track_id` VARCHAR(100) NOT NULL,
    `judul_lagu` VARCHAR(150) NOT NULL,
    `nama_artis` VARCHAR(150) NOT NULL,
    `genre` VARCHAR(100) NULL,
    `emotion` VARCHAR(50) NULL,
    `lirik` LONGTEXT NULL,
    `reff` LONGTEXT NULL,
    `album_cover_url` VARCHAR(255) NULL,
    `preview_url` VARCHAR(255) NULL,
    `embedded_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_song`),
    UNIQUE KEY `songs_spotify_track_id_unique` (`spotify_track_id`),
    INDEX `idx_genre` (`genre`),
    INDEX `idx_emotion` (`emotion`),
    INDEX `idx_judul_artis` (`judul_lagu`, `nama_artis`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Tabel ratings (CHECK constraint 1..5, UNIQUE id_user + id_song)
CREATE TABLE IF NOT EXISTS `ratings` (
    `id_rating` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_user` BIGINT UNSIGNED NOT NULL,
    `id_song` BIGINT UNSIGNED NOT NULL,
    `rating_val` TINYINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_rating`),
    UNIQUE KEY `ratings_user_song_unique` (`id_user`, `id_song`),
    CONSTRAINT `chk_rating_val` CHECK (`rating_val` BETWEEN 1 AND 5),
    CONSTRAINT `fk_ratings_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
    CONSTRAINT `fk_ratings_song` FOREIGN KEY (`id_song`) REFERENCES `songs` (`id_song`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Tabel search_logs
CREATE TABLE IF NOT EXISTS `search_logs` (
    `id_log` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_user` BIGINT UNSIGNED NOT NULL,
    `query_lirik` TEXT NOT NULL,
    `jumlah_hasil` SMALLINT NOT NULL DEFAULT 0,
    `id_song_teratas` BIGINT UNSIGNED NULL DEFAULT NULL,
    `skor_teratas` DECIMAL(5,4) NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_log`),
    CONSTRAINT `fk_search_logs_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
    CONSTRAINT `fk_search_logs_song` FOREIGN KEY (`id_song_teratas`) REFERENCES `songs` (`id_song`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Tabel sync_logs
CREATE TABLE IF NOT EXISTS `sync_logs` (
    `id_sync` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `id_admin` BIGINT UNSIGNED NULL DEFAULT NULL,
    `sumber` ENUM('kaggle', 'spotify', 'embedding') NOT NULL,
    `status` ENUM('berjalan', 'sukses', 'gagal') NOT NULL DEFAULT 'berjalan',
    `total_baris` INT NOT NULL DEFAULT 0,
    `berhasil` INT NOT NULL DEFAULT 0,
    `gagal` INT NOT NULL DEFAULT 0,
    `pesan_error` TEXT NULL DEFAULT NULL,
    `mulai_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `selesai_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id_sync`),
    CONSTRAINT `fk_sync_logs_admin` FOREIGN KEY (`id_admin`) REFERENCES `users` (`id_user`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
