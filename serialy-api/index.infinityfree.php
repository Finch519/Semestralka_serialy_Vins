<?php
/**
 * Vstupni bod aplikace - VERZE PRO INFINITYFREE / SDILENE HOSTINGY.
 *
 * Pouziti:
 *   - Tento soubor nahraj do htdocs/index.php
 *   - Slozky src/, config/, vendor/ a soubor routes.php nahraj take do htdocs/
 *   - Slozka public/ se na produkci nepouziva (htdocs/ je uz webroot)
 *
 * Pokud delas lokalne (XAMPP/WAMP), pouzij index.php ze slozky public/.
 */

use App\Core\Router;
use App\Core\Request;
use App\Core\Response;

// Composer autoloader (cesta bez '../' - jsme v root htdocs)
require __DIR__ . '/vendor/autoload.php';

// Konfigurace
$config = require __DIR__ . '/config/config.php';

// Debug rezim
if (!empty($config['app']['debug'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

try {
    $router  = new Router();
    $request = new Request();

    // Definice route
    require __DIR__ . '/routes.php';

    $router->dispatch($request);

} catch (\Throwable $e) {
    if (!empty($config['app']['debug'])) {
        Response::json([
            'error'   => true,
            'message' => $e->getMessage(),
            'file'    => $e->getFile(),
            'line'    => $e->getLine(),
        ], 500);
    } else {
        Response::error('Vnitrni chyba serveru', 500);
    }
}
