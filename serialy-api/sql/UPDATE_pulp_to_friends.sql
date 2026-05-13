-- =====================================================================
-- ZMENA: Pulp Fiction Show -> Pratele
-- Spustit JEDNOU v phpMyAdmin na hostingu
-- =====================================================================

-- Aktualizace serialu
UPDATE series 
SET title = 'Přátelé',
    description = 'Šestice přátel v New Yorku prožívá radosti a strasti života ve dvacátých a třicátých letech.',
    year_start = 1994,
    year_end = 2004,
    country = 'USA'
WHERE title = 'Pulp Fiction Show';

-- Pridani serie pro Pratele
INSERT INTO seasons (series_id, season_number, year, episode_count)
SELECT id, 1, 1994, 24 FROM series WHERE title = 'Přátelé';

-- Pridani 2 ukazkovych epizod
INSERT INTO episodes (season_id, episode_number, title, air_date, duration_minutes)
SELECT s.id, 1, 'The One Where Monica Gets a Roommate', '1994-09-22', 22
FROM seasons s 
JOIN series sr ON sr.id = s.series_id 
WHERE sr.title = 'Přátelé' AND s.season_number = 1;

INSERT INTO episodes (season_id, episode_number, title, air_date, duration_minutes)
SELECT s.id, 2, 'The One with the Sonogram at the End', '1994-09-29', 22
FROM seasons s 
JOIN series sr ON sr.id = s.series_id 
WHERE sr.title = 'Přátelé' AND s.season_number = 1;
