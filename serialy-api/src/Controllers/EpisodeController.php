<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Models\Episode;
use App\Models\Season;
use App\Middleware\AuthMiddleware;

class EpisodeController extends Controller
{
    public function index(Request $request, array $params): void
    {
        if ($seasonId = $request->query('season_id')) {
            $episodes = Episode::where('season_id', (int) $seasonId);
        } else {
            $episodes = Episode::all();
        }

        $data = [];
        foreach ($episodes as $e) {
            $data[] = $e->toArray();
        }

        Response::json(['count' => count($data), 'data' => $data]);
    }

    public function show(Request $request, array $params): void
    {
        $id = $this->validateId($params['id']);
        $episode = Episode::find($id);

        if ($episode === null) {
            Response::error("Epizoda s ID $id neexistuje", 404);
        }

        Response::json(['data' => $episode->toArray()]);
    }

    public function create(Request $request, array $params): void
    {
        AuthMiddleware::authenticate($request);

        $body = $request->body();
        $this->validateRequired($body, ['season_id', 'episode_number', 'title']);

        if (Season::find((int) $body['season_id']) === null) {
            Response::error('Serie s timto season_id neexistuje', 400);
        }

        $episode = new Episode();
        $episode->season_id        = (int) $body['season_id'];
        $episode->episode_number   = (int) $body['episode_number'];
        $episode->title            = $body['title'];
        $episode->air_date         = $body['air_date'] ?? null;
        $episode->duration_minutes = isset($body['duration_minutes']) ? (int) $body['duration_minutes'] : null;

        $episode->save();

        Response::json([
            'message' => 'Epizoda vytvorena',
            'data'    => $episode->toArray(),
        ], 201);
    }

    public function update(Request $request, array $params): void
    {
        AuthMiddleware::authenticate($request);

        $id = $this->validateId($params['id']);
        $episode = Episode::find($id);
        if ($episode === null) {
            Response::error("Epizoda s ID $id neexistuje", 404);
        }

        $body = $request->body();
        if (isset($body['episode_number']))   $episode->episode_number   = (int) $body['episode_number'];
        if (isset($body['title']))            $episode->title            = $body['title'];
        if (isset($body['air_date']))         $episode->air_date         = $body['air_date'];
        if (isset($body['duration_minutes'])) $episode->duration_minutes = (int) $body['duration_minutes'];

        $episode->save();

        Response::json(['message' => 'Epizoda upravena', 'data' => $episode->toArray()]);
    }

    public function delete(Request $request, array $params): void
    {
        AuthMiddleware::authenticate($request);

        $id = $this->validateId($params['id']);
        $episode = Episode::find($id);
        if ($episode === null) {
            Response::error("Epizoda s ID $id neexistuje", 404);
        }
        $episode->delete();
        Response::success("Epizoda s ID $id smazana");
    }
}
