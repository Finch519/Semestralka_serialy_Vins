<?php

namespace App\Core;

/**
 * Obal pro prichozi HTTP request.
 * Skryva praci se superglobalnimi promennymi $_SERVER, $_GET atd.
 */
class Request
{
    /** HTTP metoda: GET, POST, PUT, PATCH, DELETE */
    private string $method;

    /** URI cast adresy (napr. /api/series/5) */
    private string $uri;

    /** Telo requestu - JSON dekodovany do pole */
    private array $body;

    /** Query parametry z URL (?page=2&limit=10) */
    private array $query;

    /** HTTP hlavicky (klic = nazev, hodnota = obsah) */
    private array $headers;

    public function __construct()
    {
        $this->method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        // URI bez query stringu: /api/series/5?page=2 => /api/series/5
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        $this->uri = parse_url($uri, PHP_URL_PATH) ?? '/';

        $this->query   = $_GET;
        $this->body    = $this->parseBody();
        $this->headers = $this->parseHeaders();
    }

    /**
     * Vrati HTTP metodu (GET/POST/...).
     */
    public function method(): string
    {
        return $this->method;
    }

    /**
     * Vrati URI (cestu) pozadavku.
     */
    public function uri(): string
    {
        return $this->uri;
    }

    /**
     * Vrati cely body jako pole, nebo konkretni klic.
     *
     * @param string|null $key Pokud null, vrati cele pole.
     * @param mixed $default Vychozi hodnota pokud klic neexistuje.
     */
    public function body(?string $key = null, $default = null)
    {
        if ($key === null) {
            return $this->body;
        }
        return $this->body[$key] ?? $default;
    }

    /**
     * Vrati query parametr z URL (?key=value).
     */
    public function query(?string $key = null, $default = null)
    {
        if ($key === null) {
            return $this->query;
        }
        return $this->query[$key] ?? $default;
    }

    /**
     * Vrati hodnotu HTTP hlavicky.
     * Nazev je case-insensitive (X-API-Key i x-api-key funguje).
     */
    public function header(string $name): ?string
    {
        $name = strtolower($name);
        return $this->headers[$name] ?? null;
    }

    // -----------------------------------------------------------------
    // PRIVATNI POMOCNE METODY
    // -----------------------------------------------------------------

    /**
     * Nacte raw body requestu a pokusi se ho dekodovat jako JSON.
     */
    private function parseBody(): array
    {
        $raw = file_get_contents('php://input');

        // Prazdne telo (typicke pro GET, DELETE)
        if (empty($raw)) {
            return [];
        }

        $decoded = json_decode($raw, true);

        // Pokud to neni validni JSON, vratime prazdne pole
        if (!is_array($decoded)) {
            return [];
        }

        return $decoded;
    }

    /**
     * Nacte HTTP hlavicky z $_SERVER.
     * Klice prevadime na lowercase pro snadne porovnavani.
     */
    private function parseHeaders(): array
    {
        $headers = [];

        // V $_SERVER jsou hlavicky pod prefixem HTTP_
        // napr. X-API-Key se objevi jako $_SERVER['HTTP_X_API_KEY']
        foreach ($_SERVER as $key => $value) {
            if (strpos($key, 'HTTP_') === 0) {
                // HTTP_X_API_KEY -> x-api-key
                $name = strtolower(str_replace('_', '-', substr($key, 5)));
                $headers[$name] = $value;
            }
        }

        return $headers;
    }
}
