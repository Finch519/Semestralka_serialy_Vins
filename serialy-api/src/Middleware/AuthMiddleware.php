<?php

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;
use App\Models\User;

/**
 * Middleware pro overeni API klice.
 *
 * Klient musi v kazdem chranenem pozadavku poslat hlavicku:
 *   X-API-Key: <api_klic>
 */
class AuthMiddleware
{
    public static function authenticate(Request $request): User
    {
        $apiKey = $request->header('x-api-key');

        if (empty($apiKey)) {
            Response::error(
                'Chybi hlavicka X-API-Key. Pouzijte hlavicku X-API-Key s vasim API klicem.',
                401
            );
        }

        $user = User::findByApiKey($apiKey);

        if ($user === null) {
            Response::error('Neplatny API klic', 401);
        }

        return $user;
    }
}
