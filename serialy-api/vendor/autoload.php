<?php
/**
 * Manualni autoloader (nahrada za Composer vendor/autoload.php).
 *
 * Tento soubor delame rucne, protoze na InfinityFree neni Composer.
 * Funguje stejne jako Composer PSR-4 autoload pro nas projekt:
 *   - Trida App\Core\Database  ->  src/Core/Database.php
 *   - Trida App\Models\Series  ->  src/Models/Series.php
 *
 * POZN: Pokud delas lokalne se XAMPP/WAMP, doporucuji pouzit normalni Composer:
 *       1) v rootu projektu spust:  composer install
 *       2) nahradi tento soubor automaticky vygenerovanym ve vendor/
 */

spl_autoload_register(function (string $className): void {
    // Prefix nasich trid
    $prefix = 'App\\';

    // Jen tridy z naseho namespace nas zajimaji
    if (strpos($className, $prefix) !== 0) {
        return;
    }

    // Odstranime prefix, prevedeme zpetna lomitka na lomitka cesty
    // App\Core\Database -> Core\Database -> Core/Database
    $relativeClass = substr($className, strlen($prefix));
    $relativePath = str_replace('\\', '/', $relativeClass);

    // Slozka src/ je o uroven vyse
    $file = __DIR__ . '/../src/' . $relativePath . '.php';

    if (file_exists($file)) {
        require $file;
    }
});
