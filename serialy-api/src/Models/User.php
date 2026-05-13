<?php

namespace App\Models;

use App\Core\Model;

/**
 * Model pro tabulku 'users'.
 */
class User extends Model
{
    protected static string $table = 'users';

    /**
     * Najde uzivatele podle API klice. Pouziva se pri autentizaci.
     *
     * @param string $apiKey API klic z hlavicky requestu
     * @return User|null
     */
    public static function findByApiKey(string $apiKey): ?User
    {
        $results = self::where('api_key', $apiKey);
        return $results[0] ?? null;
    }
}
