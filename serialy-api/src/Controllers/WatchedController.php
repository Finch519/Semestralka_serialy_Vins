<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Models\Watched;
use App\Models\Episode;
use App\Middleware\AuthMiddleware;

class WatchedController extends Controller
{
    public function index(Request $request, array $params): void
    {
        $authUser = AuthMiddleware::authenticate($request);

        $records = Watched::where('user_id', $authUser->id);

        $data = [];
        foreach ($records as $w) {
            $data[] = $w->toArray();
        }

        Response::json(['count' => count($data), 'data' => $data]);
    }

    public function create(Request $request, array $params): void
    {
        $authUser = AuthMiddleware::authenticate($request);

        $body = $request->body();
        $this->validateRequired($body, ['episode_id']);

        $episodeId = (int) $body['episode_id'];

        if (Episode::find($episodeId) === null) {
            Response::error('Epizoda neexistuje', 400);
        }

        $watched = new Watched();
        $watched->user_id    = $authUser->id;
        $watched->episode_id = $episodeId;

        try {
            $watched->save();
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('Tuto epizodu uz uzivatel videl', 409);
            }
            throw $e;
        }

        Response::json([
            'message' => 'Zhlednuti zaznamenano',
            'data'    => $watched->toArray(),
        ], 201);
    }

    public function delete(Request $request, array $params): void
    {
        $authUser = AuthMiddleware::authenticate($request);

        $id = $this->validateId($params['id']);
        $watched = Watched::find($id);
        if ($watched === null) {
            Response::error("Zaznam s ID $id neexistuje", 404);
        }

        if ((int) $watched->user_id !== (int) $authUser->id) {
            Response::error('Nemuzete mazat cizi zaznamy', 403);
        }

        $watched->delete();
        Response::success("Zaznam s ID $id smazan");
    }
}
