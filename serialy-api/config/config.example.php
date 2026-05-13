<?php
/**
 * Sablona konfiguracniho souboru.
 *
 * NAVOD: Zkopiruj tento soubor jako 'config.php' a vypln skutecne hodnoty.
 *        config.php neni v Gitu (gitignore), aby hesla neunikla na GitHub.
 */

return [
    // ----- Databaze -----
    'db' => [
        'host'     => 'localhost',
        'port'     => 3306,
        'database' => 'serialy',
        'username' => 'root',
        'password' => '',          // ve WAMP byva root bez hesla
        'charset'  => 'utf8mb4',
    ],

    // ----- Aplikace -----
    'app' => [
        'debug' => true,            // true = zobrazuj chyby (vypnout v produkci!)
    ],
];
