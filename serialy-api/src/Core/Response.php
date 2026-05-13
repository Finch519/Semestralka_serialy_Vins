<?php

namespace App\Core;

/**
 * Pomocna trida pro odesilani HTTP odpovedi.
 * Vsechny odpovedi z naseho API jsou ve formatu JSON.
 */
class Response
{
    /**
     * Odesle data jako JSON odpoved a ukonci skript.
     *
     * @param mixed $data Data k odeslani (pole, objekt, string...)
     * @param int $statusCode HTTP status kod (200, 201, 404, 500...)
     */
    public static function json($data, int $statusCode = 200): void
    {
        // Nastav HTTP status (200 OK, 404 Not Found, atd.)
        http_response_code($statusCode);

        // Rekni prohlizeci/klientovi, ze posilame JSON
        header('Content-Type: application/json; charset=utf-8');

        // CORS - povolit volani z jinych domen (frontend, Postman z prohlizece)
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, X-API-Key');

        // Prevedeme data na JSON.
        // JSON_UNESCAPED_UNICODE = nech ceske znaky jako "č", ne "\u010d"
        // JSON_PRETTY_PRINT = hezke odsazeni (snadnejsi cteni pri debugu)
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

        // Skript okamzite ukoncime - po odpovedi uz nic neposilame
        exit;
    }

    /**
     * Zkratka pro chybovou odpoved.
     *
     * @param string $message Popis chyby
     * @param int $statusCode HTTP status (vychozi 400 Bad Request)
     */
    public static function error(string $message, int $statusCode = 400): void
    {
        self::json([
            'error' => true,
            'message' => $message,
        ], $statusCode);
    }

    /**
     * Zkratka pro uspesnou odpoved s jednoduchou zpravou.
     */
    public static function success(string $message, int $statusCode = 200): void
    {
        self::json([
            'success' => true,
            'message' => $message,
        ], $statusCode);
    }
}
