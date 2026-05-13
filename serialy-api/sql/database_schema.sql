-- =====================================================================
-- Databáze: serialy
-- Autor:    semestrální práce APR + DBS + WAP
-- Popis:    Evidence seriálů, sérií, epizod a uživatelských záznamů
--           o tom, co kdo viděl. Plus žánry (M:N).
-- =====================================================================

-- Pokud už databáze existuje, smažeme ji a vytvoříme znovu (čistý start).
-- Při prvním spuštění tu DROP řádku můžeš nechat, neuškodí.
DROP DATABASE IF EXISTS serialy;
CREATE DATABASE serialy
    CHARACTER SET utf8mb4          -- utf8mb4 = plná podpora UTF-8 (i emoji, čeština)
    COLLATE utf8mb4_czech_ci;      -- české řazení a porovnávání (á < b, ne á > z)
USE serialy;


-- ---------------------------------------------------------------------
-- Tabulka: series  (seriály)
-- ---------------------------------------------------------------------
CREATE TABLE series (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title           VARCHAR(255) NOT NULL,
    description     TEXT,                        -- TEXT = delší text, neomezený VARCHAR
    year_start      SMALLINT UNSIGNED NOT NULL,  -- SMALLINT stačí pro rok (0–65535)
    year_end        SMALLINT UNSIGNED,           -- NULL = seriál ještě běží
    country         VARCHAR(80),
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    -- Index pro rychlé vyhledávání podle názvu (pomáhá u SELECT WHERE title LIKE...)
    INDEX idx_series_title (title)
) ENGINE=InnoDB;
-- InnoDB = engine, který podporuje cizí klíče a transakce. MyISAM ne!


-- ---------------------------------------------------------------------
-- Tabulka: seasons  (série jednoho seriálu)
-- ---------------------------------------------------------------------
CREATE TABLE seasons (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    series_id       INT UNSIGNED NOT NULL,
    season_number   TINYINT UNSIGNED NOT NULL,   -- TINYINT = 0–255, na číslo série stačí
    year            SMALLINT UNSIGNED,
    episode_count   TINYINT UNSIGNED DEFAULT 0,

    -- Cizí klíč: každá série patří k existujícímu seriálu.
    -- ON DELETE CASCADE: když smažu seriál, smažou se i všechny jeho série.
    FOREIGN KEY (series_id) REFERENCES series(id) ON DELETE CASCADE,

    -- Unikátní kombinace: v jednom seriálu nemůžou existovat 2 série s číslem 1
    UNIQUE KEY uq_series_season (series_id, season_number)
) ENGINE=InnoDB;


-- ---------------------------------------------------------------------
-- Tabulka: episodes  (epizody)
-- ---------------------------------------------------------------------
CREATE TABLE episodes (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    season_id         INT UNSIGNED NOT NULL,
    episode_number    TINYINT UNSIGNED NOT NULL,
    title             VARCHAR(255) NOT NULL,
    air_date          DATE,                       -- DATE bez času (jen 2024-10-15)
    duration_minutes  SMALLINT UNSIGNED,

    FOREIGN KEY (season_id) REFERENCES seasons(id) ON DELETE CASCADE,
    UNIQUE KEY uq_season_episode (season_id, episode_number)
) ENGINE=InnoDB;


-- ---------------------------------------------------------------------
-- Tabulka: users  (uživatelé)
-- ---------------------------------------------------------------------
CREATE TABLE users (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username        VARCHAR(60)  NOT NULL UNIQUE,
    email           VARCHAR(120) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,         -- bcrypt hash je 60 znaků, ale rezerva
    api_key         VARCHAR(64)  NOT NULL UNIQUE,  -- pro autentizaci API požadavků
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


-- ---------------------------------------------------------------------
-- Tabulka: watched  (vazba uživatel × epizoda - co kdo viděl)
-- ---------------------------------------------------------------------
CREATE TABLE watched (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id       INT UNSIGNED NOT NULL,
    episode_id    INT UNSIGNED NOT NULL,
    watched_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (episode_id) REFERENCES episodes(id) ON DELETE CASCADE,

    -- Nemůžeš mít 2x stejnou epizodu jako "viděno" u jednoho uživatele
    UNIQUE KEY uq_user_episode (user_id, episode_id)
) ENGINE=InnoDB;


-- ---------------------------------------------------------------------
-- Tabulka: genres  (žánry)
-- ---------------------------------------------------------------------
CREATE TABLE genres (
    id    INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(60) NOT NULL UNIQUE
) ENGINE=InnoDB;


-- ---------------------------------------------------------------------
-- Tabulka: series_genres  (vazební M:N mezi seriály a žánry)
-- ---------------------------------------------------------------------
CREATE TABLE series_genres (
    series_id  INT UNSIGNED NOT NULL,
    genre_id   INT UNSIGNED NOT NULL,

    -- Složený primární klíč: oba sloupce dohromady jsou unikátní
    PRIMARY KEY (series_id, genre_id),

    FOREIGN KEY (series_id) REFERENCES series(id) ON DELETE CASCADE,
    FOREIGN KEY (genre_id)  REFERENCES genres(id) ON DELETE CASCADE
) ENGINE=InnoDB;
