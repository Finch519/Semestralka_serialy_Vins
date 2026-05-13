-- =====================================================================
-- Schema databaze - VERZE PRO INFINITYFREE / SDILENE HOSTINGY
--
-- POZOR: Na InfinityFree NESPOUSTET pres SQL prikaz CREATE DATABASE.
--        Databazi vytvor pres Control Panel a tam si tento skript
--        importuj v sekci phpMyAdmin -> Import.
--
-- POZOR 2: Pokud importujes na lokalu (XAMPP/WAMP), pouzij verzi
--          database_schema.sql (ne tuto), ktera obsahuje CREATE DATABASE.
-- =====================================================================

-- ---------------------------------------------------------------------
-- Tabulka: series  (serialy)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS series (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title           VARCHAR(255) NOT NULL,
    description     TEXT,
    year_start      SMALLINT UNSIGNED NOT NULL,
    year_end        SMALLINT UNSIGNED,
    country         VARCHAR(80),
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_series_title (title)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------------------
-- Tabulka: seasons  (serie)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS seasons (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    series_id       INT UNSIGNED NOT NULL,
    season_number   TINYINT UNSIGNED NOT NULL,
    year            SMALLINT UNSIGNED,
    episode_count   TINYINT UNSIGNED DEFAULT 0,

    FOREIGN KEY (series_id) REFERENCES series(id) ON DELETE CASCADE,
    UNIQUE KEY uq_series_season (series_id, season_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------------------
-- Tabulka: episodes  (epizody)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS episodes (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    season_id         INT UNSIGNED NOT NULL,
    episode_number    TINYINT UNSIGNED NOT NULL,
    title             VARCHAR(255) NOT NULL,
    air_date          DATE,
    duration_minutes  SMALLINT UNSIGNED,

    FOREIGN KEY (season_id) REFERENCES seasons(id) ON DELETE CASCADE,
    UNIQUE KEY uq_season_episode (season_id, episode_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------------------
-- Tabulka: users  (uzivatele)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(60)  NOT NULL UNIQUE,
    email           VARCHAR(120) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    api_key         VARCHAR(64)  NOT NULL UNIQUE,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------------------
-- Tabulka: watched  (vazba uzivatel x epizoda)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS watched (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED NOT NULL,
    episode_id    INT UNSIGNED NOT NULL,
    watched_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (episode_id) REFERENCES episodes(id) ON DELETE CASCADE,
    UNIQUE KEY uq_user_episode (user_id, episode_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------------------
-- Tabulka: genres  (zanry)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS genres (
    id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------------------------------------------------------------------
-- Tabulka: series_genres  (vazebni M:N)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS series_genres (
    series_id  INT UNSIGNED NOT NULL,
    genre_id   INT UNSIGNED NOT NULL,

    PRIMARY KEY (series_id, genre_id),
    FOREIGN KEY (series_id) REFERENCES series(id) ON DELETE CASCADE,
    FOREIGN KEY (genre_id)  REFERENCES genres(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
