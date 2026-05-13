<?php

namespace App\Controllers;

use App\Core\Response;
use App\Core\Request;

/**
 * Bazova trida pro vsechny controllery.
 * Obsahuje sdilene pomocne metody, aby se neopakoval kod.
 */
abstract class Controller
{
    /**
     * Overi, ze v poli existuji vsechny pozadovane klice.
     * Pokud nektery chybi, posle 400 Bad Request a ukonci skript.
     *
     * Pouziti:
     *   $this->validateRequired($request->body(), ['title', 'year_start']);
     *
     * @param array $data Data k overeni (typicky z requestu)
     * @param array $required Seznam povinnych klicu
     */
    protected function validateRequired(array $data, array $required): void
    {
        $missing = [];
        foreach ($required as $field) {
            // Pole musi existovat a nesmi byt prazdne (krome 0 a '0')
            if (!isset($data[$field]) || $data[$field] === '' || $data[$field] === null) {
                $missing[] = $field;
            }
        }

        if (!empty($missing)) {
            Response::error(
                'Chybi povinna pole: ' . implode(', ', $missing),
                400
            );
        }
    }

    /**
     * Overi, ze hodnota je kladne cele cislo (typicky pro ID v URL).
     * Pokud ne, posle 400 a ukonci skript.
     */
    protected function validateId($id): int
    {
        if (!is_numeric($id) || (int) $id <= 0) {
            Response::error('Neplatne ID: ' . $id, 400);
        }
        return (int) $id;
    }
}
