<?php

namespace App\Core;

use PDO;
use PDOException;

/**
 * Trida pro pripojeni k databazi.
 *
 * Pouziva navrhovy vzor Singleton - v cele aplikaci existuje
 * jen jedno pripojeni k databazi, ktere se sdili.
 *
 * Pouziti:
 *   $pdo = Database::getConnection();
 *   $stmt = $pdo->prepare("SELECT * FROM series WHERE id = ?");
 *   $stmt->execute([5]);
 */
class Database
{
    /**
     * Ulozena PDO instance (jediny zaznam pripojeni).
     * Statickou promennou sdili vsechny volani teto tridy.
     */
    private static ?PDO $instance = null;

    /**
     * Konstruktor je privatni - nikdo zvenku nemuze volat new Database().
     * Pristup je jen pres staticke metody.
     */
    private function __construct()
    {
    }

    /**
     * Vrati PDO pripojeni k databazi.
     * Pri prvnim volani vytvori nove pripojeni.
     * Pri dalsich volanich vraci uz vytvorene.
     *
     * @return PDO Aktivni pripojeni k databazi
     * @throws PDOException Pokud se pripojeni nepodari
     */
    public static function getConnection(): PDO
    {
        // Pokud jeste nemame pripojeni, vytvorime ho
        if (self::$instance === null) {
            self::$instance = self::createConnection();
        }

        return self::$instance;
    }

    /**
     * Vytvori nove PDO pripojeni podle config souboru.
     */
    private static function createConnection(): PDO
    {
        // Nacti konfiguraci
        $config = require __DIR__ . '/../../config/config.php';
        $db = $config['db'];

        // Sestav DSN string (Data Source Name)
        // Format: mysql:host=localhost;dbname=serialy;charset=utf8mb4
        $dsn = sprintf(
            'mysql:host=%s;port=%d;dbname=%s;charset=%s',
            $db['host'],
            $db['port'],
            $db['database'],
            $db['charset']
        );

        // Nastaveni chovani PDO
        $options = [
            // Pri chybach hazet vyjimky (jinak by je PDO tise polklo)
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,

            // Vracet data jako asociativni pole (klic = nazev sloupce)
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            // Pouzit nativni prepared statements (rychlejsi a bezpecnejsi)
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            return new PDO($dsn, $db['username'], $db['password'], $options);
        } catch (PDOException $e) {
            // Reload throw - chybu zaznameni a hod ji vys
            throw new PDOException(
                'Nepodarilo se pripojit k databazi: ' . $e->getMessage(),
                (int) $e->getCode()
            );
        }
    }
}
