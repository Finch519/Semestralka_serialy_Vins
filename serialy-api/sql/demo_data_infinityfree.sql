-- =====================================================================
-- Demo data pro databázi serialy
-- Spustit AŽ PO database_schema.sql
-- =====================================================================

-- USE serialy; -- (NEPOUZIVA SE NA INFINITYFREE - databazi vybira phpMyAdmin sam)

-- ---------------------------------------------------------------------
-- Žánry (vkládáme první - na ně se odkazují seriály)
-- ---------------------------------------------------------------------
INSERT INTO genres (name) VALUES
    ('Drama'),
    ('Sci-Fi'),
    ('Komedie'),
    ('Krimi'),
    ('Thriller'),
    ('Fantasy');


-- ---------------------------------------------------------------------
-- Seriály
-- ---------------------------------------------------------------------
INSERT INTO series (title, description, year_start, year_end, country) VALUES
    ('Breaking Bad',
     'Učitel chemie zjistí, že má rakovinu, a začne vařit pervitin, aby zajistil rodinu.',
     2008, 2013, 'USA'),

    ('Game of Thrones',
     'Boj o Železný trůn ve fantasy světě Westerosu.',
     2011, 2019, 'USA'),

    ('Stranger Things',
     'Skupina dětí v 80. letech čelí nadpřirozeným silám a tajným experimentům.',
     2016, NULL, 'USA'),

    ('Přátelé',
     'Šestice přátel v New Yorku prožívá radosti a strasti života ve dvacátých a třicátých letech.',
     1994, 2004, 'USA');


-- ---------------------------------------------------------------------
-- Vazba seriály <-> žánry (M:N)
-- ID seriálů: 1=BB, 2=GoT, 3=ST, 4=Přátelé
-- ID žánrů:   1=Drama, 2=Sci-Fi, 3=Komedie, 4=Krimi, 5=Thriller, 6=Fantasy
-- ---------------------------------------------------------------------
INSERT INTO series_genres (series_id, genre_id) VALUES
    (1, 1), (1, 4), (1, 5),    -- Breaking Bad: Drama, Krimi, Thriller
    (2, 1), (2, 6),             -- Game of Thrones: Drama, Fantasy
    (3, 2), (3, 5),             -- Stranger Things: Sci-Fi, Thriller
    (4, 3);                     -- Přátelé: Komedie


-- ---------------------------------------------------------------------
-- Série (seasons) - jen pár pro ukázku, ne všech 5+ sérií u GoT
-- ---------------------------------------------------------------------
INSERT INTO seasons (series_id, season_number, year, episode_count) VALUES
    -- Breaking Bad (id=1)
    (1, 1, 2008, 7),
    (1, 2, 2009, 13),
    -- Game of Thrones (id=2)
    (2, 1, 2011, 10),
    -- Stranger Things (id=3)
    (3, 1, 2016, 8),
    (3, 2, 2017, 9),
    -- Přátelé (id=4)
    (4, 1, 1994, 24);


-- ---------------------------------------------------------------------
-- Epizody - jen pár ukázkových
-- ID sérií: 1=BB s1, 2=BB s2, 3=GoT s1, 4=ST s1, 5=ST s2, 6=Přátelé s1
-- ---------------------------------------------------------------------
INSERT INTO episodes (season_id, episode_number, title, air_date, duration_minutes) VALUES
    -- Breaking Bad S01
    (1, 1, 'Pilot',                    '2008-01-20', 58),
    (1, 2, 'Cat''s in the Bag...',     '2008-01-27', 48),
    (1, 3, '...And the Bag''s in the River', '2008-02-10', 48),
    -- Breaking Bad S02
    (2, 1, 'Seven Thirty-Seven',       '2009-03-08', 47),
    (2, 2, 'Grilled',                  '2009-03-15', 48),
    -- Game of Thrones S01
    (3, 1, 'Winter Is Coming',         '2011-04-17', 62),
    (3, 2, 'The Kingsroad',            '2011-04-24', 56),
    -- Stranger Things S01
    (4, 1, 'Chapter One: The Vanishing of Will Byers', '2016-07-15', 49),
    (4, 2, 'Chapter Two: The Weirdo on Maple Street',  '2016-07-15', 56),
    -- Stranger Things S02
    (5, 1, 'Chapter One: MADMAX',      '2017-10-27', 48),
    -- Přátelé S01
    (6, 1, 'The One Where Monica Gets a Roommate', '1994-09-22', 22),
    (6, 2, 'The One with the Sonogram at the End', '1994-09-29', 22);


-- ---------------------------------------------------------------------
-- Uživatelé
-- POZOR: password_hash i api_key tady jsou jen testovací řetězce.
-- V reálné aplikaci heslo zahashujeme přes password_hash() v PHP.
-- Tyto hashe odpovídají hesla "demo123" pro oba uživatele.
-- ---------------------------------------------------------------------
INSERT INTO users (username, email, password_hash, api_key) VALUES
    ('demo_user',
     'demo@example.com',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- "demo123"
     'demo_api_key_abc123xyz789'),

    ('admin',
     'admin@example.com',
     '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- "demo123"
     'admin_api_key_secret999');


-- ---------------------------------------------------------------------
-- Co kdo viděl
-- ID epizod: 1-3 = BB s1, 4-5 = BB s2, 6-7 = GoT s1, 8-9 = ST s1, 10 = ST s2
-- ---------------------------------------------------------------------
INSERT INTO watched (user_id, episode_id, watched_at) VALUES
    -- demo_user viděl celou BB s1 a první díl GoT
    (1, 1, '2024-01-10 20:30:00'),
    (1, 2, '2024-01-11 21:00:00'),
    (1, 3, '2024-01-12 21:15:00'),
    (1, 6, '2024-02-05 19:45:00'),
    -- admin sleduje Stranger Things
    (2, 8,  '2024-03-01 22:00:00'),
    (2, 9,  '2024-03-02 22:30:00'),
    (2, 10, '2024-03-15 21:00:00');


-- ---------------------------------------------------------------------
-- Kontrolní výpis - po spuštění by měl ukázat počty řádků
-- ---------------------------------------------------------------------
SELECT 'series'        AS tabulka, COUNT(*) AS pocet FROM series
UNION ALL SELECT 'seasons',        COUNT(*) FROM seasons
UNION ALL SELECT 'episodes',       COUNT(*) FROM episodes
UNION ALL SELECT 'users',          COUNT(*) FROM users
UNION ALL SELECT 'watched',        COUNT(*) FROM watched
UNION ALL SELECT 'genres',         COUNT(*) FROM genres
UNION ALL SELECT 'series_genres',  COUNT(*) FROM series_genres;
