<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Models\Season;
use App\Models\Series;
use App\Middleware\AuthMiddleware;

class SeasonController extends Controller
{
    public function index(Request $request, array $params): void
    {
        if ($seriesId = $request->query('series_id')) {
            $seasons = Season::where('series_id', (int) $seriesId);
        } else {
            $seasons = Season::all();
        }

        $data = [];
        foreach ($seasons as $s) {
            $data[] = $s->toArray();
        }

        Response::json(['count' => count($data), 'data' => $data]);
    }

    public function show(Request $request, array $params): void
    {
        $id = $this->validateId($params['id']);
        $season = Season::find($id);

        if ($season === null) {
            Response::error("Serie s ID $id neexistuje", 404);
        }

        Response::json(['data' => $season->toArray()]);
    }

    public function create(Request $request, array $params): void
    {
        AuthMiddleware::authenticate($request);

        $body = $request->body();
        $this->validateRequired($body, ['series_id', 'season_number']);

        if (Series::find((int) $body['series_id']) === null) {
            Response::error('Serial s timto series_id neexistuje', 400);
        }

        $season = new Season();
        $season->series_id     = (int) $body['series_id'];
        $season->season_number = (int) $body['season_number'];
        $season->year          = isset($body['year']) ? (int) $body['year'] : null;
        $season->episode_count = isset($body['episode_count']) ? (int) $body['episode_count'] : 0;

        $season->save();

        Response::json([
            'message' => 'Serie vytvorena',
            'data'    => $season->toArray(),
        ], 201);
    }

    public function update(Request $request, array $params): void
    {
        AuthMiddleware::authenticate($request);

        $id = $this->validateId($params['id']);
        $season = Season::find($id);
        if ($season === null) {
            Response::error("Serie s ID $id neexistuje", 404);
        }

        $body = $request->body();
        if (isset($body['season_number'])) $season->season_number = (int) $body['season_number'];
        if (isset($body['year']))          $season->year          = (int) $body['year'];
        if (isset($body['episode_count'])) $season->episode_count = (int) $body['episode_count'];

        $season->save();

        Response::json(['message' => 'Serie upravena', 'data' => $season->toArray()]);
    }

    public function delete(Request $request, array $params): void
    {
        AuthMiddleware::authenticate($request);

        $id = $this->validateId($params['id']);
        $season = Season::find($id);
        if ($season === null) {
            Response::error("Serie s ID $id neexistuje", 404);
        }
        $season->delete();
        Response::success("Serie s ID $id smazana");
    }
}
