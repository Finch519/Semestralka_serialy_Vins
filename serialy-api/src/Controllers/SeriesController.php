<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Models\Series;
use App\Middleware\AuthMiddleware;

/**
 * Controller pro praci se serialy.
 * Cteni je verejne, zapisy vyzaduji autentizaci.
 */
class SeriesController extends Controller
{
    public function index(Request $request, array $params): void
    {
        $allSeries = Series::all();

        // Volitelne nacteni zanru pres ?with=genres
        // Toto pouzije welcome page pro vykresleni dlazdic.
        $includeGenres = $request->query('with') === 'genres';

        $data = [];
        foreach ($allSeries as $series) {
            $row = $series->toArray();
            if ($includeGenres) {
                $row['genres'] = $this->getGenresForSeries((int) $series->id);
            }
            $data[] = $row;
        }

        Response::json([
            'count' => count($data),
            'data'  => $data,
        ]);
    }

    /**
     * Pomocna metoda - vrati seznam zanru pro dany serial.
     * Pouziva join pres vazebni tabulku series_genres.
     *
     * @param int $seriesId ID serialu
     * @return string[] Pole nazvu zanru
     */
    private function getGenresForSeries(int $seriesId): array
    {
        $sql = "SELECT g.name
                FROM genres g
                JOIN series_genres sg ON sg.genre_id = g.id
                WHERE sg.series_id = ?
                ORDER BY g.name";

        $stmt = \App\Core\Database::getConnection()->prepare($sql);
        $stmt->execute([$seriesId]);

        $genres = [];
        foreach ($stmt->fetchAll() as $row) {
            $genres[] = $row['name'];
        }
        return $genres;
    }

    public function show(Request $request, array $params): void
    {
        $id = $this->validateId($params['id']);

        $series = Series::find($id);
        if ($series === null) {
            Response::error("Serial s ID $id neexistuje", 404);
        }

        Response::json(['data' => $series->toArray()]);
    }

    public function create(Request $request, array $params): void
    {
        AuthMiddleware::authenticate($request);

        $body = $request->body();
        $this->validateRequired($body, ['title', 'year_start']);

        $series = new Series();
        $series->title       = $body['title'];
        $series->description = $body['description'] ?? null;
        $series->year_start  = (int) $body['year_start'];
        $series->year_end    = isset($body['year_end']) ? (int) $body['year_end'] : null;
        $series->country     = $body['country'] ?? null;

        $series->save();

        Response::json([
            'message' => 'Serial vytvoren',
            'data'    => $series->toArray(),
        ], 201);
    }

    public function update(Request $request, array $params): void
    {
        AuthMiddleware::authenticate($request);

        $id = $this->validateId($params['id']);

        $series = Series::find($id);
        if ($series === null) {
            Response::error("Serial s ID $id neexistuje", 404);
        }

        $body = $request->body();

        if (isset($body['title']))       $series->title       = $body['title'];
        if (isset($body['description'])) $series->description = $body['description'];
        if (isset($body['year_start']))  $series->year_start  = (int) $body['year_start'];
        if (isset($body['year_end']))    $series->year_end    = (int) $body['year_end'];
        if (isset($body['country']))     $series->country     = $body['country'];

        $series->save();

        Response::json([
            'message' => 'Serial upraven',
            'data'    => $series->toArray(),
        ]);
    }

    public function delete(Request $request, array $params): void
    {
        AuthMiddleware::authenticate($request);

        $id = $this->validateId($params['id']);

        $series = Series::find($id);
        if ($series === null) {
            Response::error("Serial s ID $id neexistuje", 404);
        }

        $series->delete();

        Response::success("Serial s ID $id smazan");
    }
}
