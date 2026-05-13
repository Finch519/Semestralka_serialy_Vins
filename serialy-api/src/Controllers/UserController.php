<?php

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Models\User;
use App\Middleware\AuthMiddleware;

class UserController extends Controller
{
    public function index(Request $request, array $params): void
    {
        AuthMiddleware::authenticate($request);

        $users = User::all();

        $data = [];
        foreach ($users as $u) {
            $data[] = $this->safeUserData($u);
        }

        Response::json(['count' => count($data), 'data' => $data]);
    }

    public function show(Request $request, array $params): void
    {
        AuthMiddleware::authenticate($request);

        $id = $this->validateId($params['id']);
        $user = User::find($id);

        if ($user === null) {
            Response::error("Uzivatel s ID $id neexistuje", 404);
        }

        Response::json(['data' => $this->safeUserData($user)]);
    }

    public function create(Request $request, array $params): void
    {
        $body = $request->body();
        $this->validateRequired($body, ['username', 'email', 'password']);

        $passwordHash = password_hash($body['password'], PASSWORD_BCRYPT);
        $apiKey = bin2hex(random_bytes(32));

        $user = new User();
        $user->username      = $body['username'];
        $user->email         = $body['email'];
        $user->password_hash = $passwordHash;
        $user->api_key       = $apiKey;

        try {
            $user->save();
        } catch (\PDOException $e) {
            if ($e->getCode() === '23000') {
                Response::error('Username nebo email uz existuje', 409);
            }
            throw $e;
        }

        $data = $this->safeUserData($user);
        $data['api_key'] = $apiKey;

        Response::json([
            'message' => 'Uzivatel vytvoren. Ulozte si api_key, uz ho neuvidite.',
            'data'    => $data,
        ], 201);
    }

    public function delete(Request $request, array $params): void
    {
        AuthMiddleware::authenticate($request);

        $id = $this->validateId($params['id']);
        $user = User::find($id);
        if ($user === null) {
            Response::error("Uzivatel s ID $id neexistuje", 404);
        }
        $user->delete();
        Response::success("Uzivatel s ID $id smazan");
    }

    private function safeUserData(User $user): array
    {
        $data = $user->toArray();
        unset($data['password_hash'], $data['api_key']);
        return $data;
    }
}
