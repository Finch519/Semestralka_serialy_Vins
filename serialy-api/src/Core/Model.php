<?php

namespace App\Core;

use PDO;

/**
 * Bazova trida pro vsechny modely (mini-ORM).
 *
 * Pouziva navrhovy vzor Active Record:
 *   - jeden objekt = jeden radek v tabulce
 *   - vlastnosti objektu = sloupce v tabulce
 *
 * Konkretni modely (Series, Episode, ...) z teto tridy dedi
 * a nastavi si jen nazev tabulky.
 *
 * Pouziti:
 *   $series = Series::find(1);          // nacti radek s id=1
 *   $series->title = 'Novy nazev';
 *   $series->save();                    // ulozi zmeny (UPDATE)
 *
 *   $new = new Series();
 *   $new->title = 'Lost';
 *   $new->save();                       // vlozi novy radek (INSERT)
 *
 *   $series->delete();                  // smaze radek
 *   $all = Series::all();               // vsechny radky jako pole objektu
 */
abstract class Model
{
    /**
     * Nazev tabulky v databazi.
     * Kazdy konkretni model si ho prepise:
     *   protected static string $table = 'series';
     */
    protected static string $table = '';

    /**
     * Nazev sloupce s primarnim klicem (vetsinou 'id').
     */
    protected static string $primaryKey = 'id';

    /**
     * Data radku - pole klic=>hodnota (nazev sloupce => hodnota).
     * Naplni se pri nacteni z DB nebo kdyz uzivatel nastavuje vlastnosti.
     */
    protected array $attributes = [];

    // -----------------------------------------------------------------
    // MAGICKE METODY - umozni cist a zapisovat $obj->title
    // -----------------------------------------------------------------

    /**
     * Cteni vlastnosti: $obj->title vraci $this->attributes['title']
     */
    public function __get(string $name)
    {
        return $this->attributes[$name] ?? null;
    }

    /**
     * Zapis vlastnosti: $obj->title = 'X' ulozi do $this->attributes['title']
     */
    public function __set(string $name, $value): void
    {
        $this->attributes[$name] = $value;
    }

    /**
     * Kontrola existence: isset($obj->title)
     */
    public function __isset(string $name): bool
    {
        return isset($this->attributes[$name]);
    }

    // -----------------------------------------------------------------
    // STATICKE METODY - SELECT operace (cteni z DB)
    // -----------------------------------------------------------------

    /**
     * Najde radek podle primarniho klice.
     *
     * @param int|string $id Hodnota primarniho klice
     * @return static|null Objekt modelu nebo null pokud neexistuje
     */
    public static function find($id): ?static
    {
        $sql = "SELECT * FROM " . static::$table
             . " WHERE " . static::$primaryKey . " = ? LIMIT 1";

        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        // Pokud nic nenajdeme, vratime null
        if ($row === false) {
            return null;
        }

        return static::hydrate($row);
    }

    /**
     * Vrati vsechny radky tabulky jako pole objektu modelu.
     *
     * @return static[] Pole objektu
     */
    public static function all(): array
    {
        $sql = "SELECT * FROM " . static::$table;

        $stmt = Database::getConnection()->query($sql);
        $rows = $stmt->fetchAll();

        // Z kazdeho radku udelej objekt modelu
        $objects = [];
        foreach ($rows as $row) {
            $objects[] = static::hydrate($row);
        }
        return $objects;
    }

    /**
     * Najde radky podle hodnoty libovolneho sloupce.
     *
     * Priklad: Episode::where('season_id', 3) - vsechny epizody serie 3
     *
     * @param string $column Nazev sloupce
     * @param mixed $value Hodnota
     * @return static[] Pole objektu
     */
    public static function where(string $column, $value): array
    {
        // Pozor: nazev sloupce nelze parametrizovat (jen hodnoty),
        // takze ho aspon zkontrolujeme proti SQL injection.
        // Whitelist: jen pismena, cisla, podtrzitka.
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $column)) {
            throw new \InvalidArgumentException("Neplatny nazev sloupce: $column");
        }

        $sql = "SELECT * FROM " . static::$table . " WHERE $column = ?";
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute([$value]);
        $rows = $stmt->fetchAll();

        $objects = [];
        foreach ($rows as $row) {
            $objects[] = static::hydrate($row);
        }
        return $objects;
    }

    // -----------------------------------------------------------------
    // INSTANCNI METODY - INSERT, UPDATE, DELETE
    // -----------------------------------------------------------------

    /**
     * Ulozi objekt do databaze.
     * Pokud ma uz nastavene id, dela UPDATE.
     * Pokud nema id, dela INSERT a vyplni id.
     *
     * @return bool true pokud uspeselo
     */
    public function save(): bool
    {
        if (isset($this->attributes[static::$primaryKey])) {
            return $this->update();
        }
        return $this->insert();
    }

    /**
     * Vlozi novy radek do tabulky (INSERT).
     */
    protected function insert(): bool
    {
        $columns = array_keys($this->attributes);
        $placeholders = array_fill(0, count($columns), '?');

        $sql = "INSERT INTO " . static::$table
             . " (" . implode(', ', $columns) . ")"
             . " VALUES (" . implode(', ', $placeholders) . ")";

        $stmt = Database::getConnection()->prepare($sql);
        $success = $stmt->execute(array_values($this->attributes));

        // Po uspesnem INSERT si nactem nove vygenerovane id
        if ($success) {
            $this->attributes[static::$primaryKey] = (int) Database::getConnection()->lastInsertId();
        }
        return $success;
    }

    /**
     * Aktualizuje existujici radek (UPDATE podle primarniho klice).
     */
    protected function update(): bool
    {
        // Sestav SET cast: "title = ?, year = ?, ..."
        $columns = array_keys($this->attributes);
        $setParts = [];
        foreach ($columns as $col) {
            // Primarni klic neaktualizujeme - pouzijeme ho jen v WHERE
            if ($col === static::$primaryKey) {
                continue;
            }
            $setParts[] = "$col = ?";
        }

        $sql = "UPDATE " . static::$table
             . " SET " . implode(', ', $setParts)
             . " WHERE " . static::$primaryKey . " = ?";

        // Hodnoty: vsechny krome primarniho klice + na konec id pro WHERE
        $values = [];
        foreach ($this->attributes as $col => $val) {
            if ($col === static::$primaryKey) continue;
            $values[] = $val;
        }
        $values[] = $this->attributes[static::$primaryKey];

        $stmt = Database::getConnection()->prepare($sql);
        return $stmt->execute($values);
    }

    /**
     * Smaze tento radek z databaze.
     */
    public function delete(): bool
    {
        if (!isset($this->attributes[static::$primaryKey])) {
            return false;  // bez id nemuzeme nic smazat
        }

        $sql = "DELETE FROM " . static::$table
             . " WHERE " . static::$primaryKey . " = ?";

        $stmt = Database::getConnection()->prepare($sql);
        return $stmt->execute([$this->attributes[static::$primaryKey]]);
    }

    // -----------------------------------------------------------------
    // POMOCNE METODY
    // -----------------------------------------------------------------

    /**
     * Vrati objekt jako asociativni pole - hodi se pro JSON vystup.
     */
    public function toArray(): array
    {
        return $this->attributes;
    }

    /**
     * Naplni objekt daty z pole - hodi se pri prijmu dat z requestu.
     */
    public function fill(array $data): void
    {
        foreach ($data as $key => $value) {
            $this->attributes[$key] = $value;
        }
    }

    /**
     * Vytvori objekt modelu z pole dat (typicky z PDO::fetch).
     * "Hydratace" = napumpovat objekt daty.
     */
    protected static function hydrate(array $data): static
    {
        $object = new static();
        $object->attributes = $data;
        return $object;
    }
}
