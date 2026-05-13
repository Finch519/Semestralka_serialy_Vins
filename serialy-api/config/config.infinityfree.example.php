<?php
/**
 * Sablona konfigurace pro PRODUKCNI nasazeni na InfinityFree.
 *
 * NAVOD:
 * 1. Tento soubor zkopiruj jako 'config.php' (taktez do slozky config/)
 * 2. Vypln skutecne hodnoty z InfinityFree Control Panelu
 *    (sekce MySQL Databases ti je vsechny ukaze)
 * 3. config.php neni v Gitu (.gitignore), takze hesla neuniknou na GitHub
 */

return [
    'db' => [
        // Najdes v Control Panelu -> MySQL Databases -> "Database Host"
        // Vypada to jako: sql200.infinityfree.com
        'host'     => 'sql200.infinityfree.com',
        'port'     => 3306,

        // Cely nazev databaze vcetne prefixu, vypada jako:
        // epiz_38123456_serialy
        'database' => 'epiz_XXXXXXXX_serialy',

        // Username, vypada jako: epiz_38123456 (bez _serialy na konci)
        'username' => 'epiz_XXXXXXXX',

        // Heslo zadane pri vytvareni databaze
        'password' => 'TVOJE_HESLO',

        'charset'  => 'utf8mb4',
    ],

    'app' => [
        // V produkci VZDY false! True by zobrazovalo cesty k souborum.
        'debug' => false,
    ],
];
