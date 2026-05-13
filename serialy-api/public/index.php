<?php
/**
 * Vstupni bod aplikace.
 * Vsechny HTTP requesty smeruje sem .htaccess.
 */

use App\Core\Router;
use App\Core\Request;
use App\Core\Response;

// 1) Composer autoloader - automaticky nacita tridy ze slozky src/
require __DIR__ . '/../vendor/autoload.php';

// 2) Konfigurace (mj. zda zobrazovat chyby)
$config = require __DIR__ . '/../config/config.php';

// 3) Debug rezim - zobrazovat chyby
if (!empty($config['app']['debug'])) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// 4) Globalni try/catch - zachytit kazdou nezpracovanou chybu
//    a vratit ji jako JSON misto HTML chyboveho hlaseni od PHP
try {

    $router  = new Router();
    $request = new Request();

    // Nacti definice route ze samostatneho souboru
    require __DIR__ . '/../routes.php';

    // Spust router - najde a zavola spravny controller
    $router->dispatch($request);

} catch (\Throwable $e) {
    // V debug rezimu vrat detailni chybu
    if (!empty($config['app']['debug'])) {
        Response::json([
            'error'   => true,
            'message' => $e->getMessage(),
            'file'    => $e->getFile(),
            'line'    => $e->getLine(),
        ], 500);
    } else {
        // V produkci jen obecna zprava (nechcem unikat detaily)
        Response::error('Vnitrni chyba serveru', 500);
    }
}
