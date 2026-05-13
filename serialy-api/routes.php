<?php
/**
 * Definice vsech API endpointu.
 *
 * Format: $router->METODA('cesta', [Controller::class, 'metoda']);
 *
 * Konvence:
 *   GET    /api/zdroje           -> index (seznam)
 *   GET    /api/zdroje/{id}      -> show (detail)
 *   POST   /api/zdroje           -> create (vytvorit)
 *   PUT    /api/zdroje/{id}      -> update (upravit cely zaznam)
 *   PATCH  /api/zdroje/{id}      -> update (upravit jen nektere sloupce)
 *   DELETE /api/zdroje/{id}      -> delete (smazat)
 */

use App\Controllers\HomeController;
use App\Controllers\SeriesController;
use App\Controllers\SeasonController;
use App\Controllers\EpisodeController;
use App\Controllers\UserController;
use App\Controllers\WatchedController;

// ---------- WELCOME / HOMEPAGE ----------
$router->get(   '/',                    [HomeController::class, 'index']);

// ---------- SERIALY ----------
$router->get(   '/api/series',          [SeriesController::class, 'index']);
$router->get(   '/api/series/{id}',     [SeriesController::class, 'show']);
$router->post(  '/api/series',          [SeriesController::class, 'create']);
$router->put(   '/api/series/{id}',     [SeriesController::class, 'update']);
$router->patch( '/api/series/{id}',     [SeriesController::class, 'update']);
$router->delete('/api/series/{id}',     [SeriesController::class, 'delete']);

// ---------- SERIE ----------
$router->get(   '/api/seasons',         [SeasonController::class, 'index']);
$router->get(   '/api/seasons/{id}',    [SeasonController::class, 'show']);
$router->post(  '/api/seasons',         [SeasonController::class, 'create']);
$router->put(   '/api/seasons/{id}',    [SeasonController::class, 'update']);
$router->patch( '/api/seasons/{id}',    [SeasonController::class, 'update']);
$router->delete('/api/seasons/{id}',    [SeasonController::class, 'delete']);

// ---------- EPIZODY ----------
$router->get(   '/api/episodes',        [EpisodeController::class, 'index']);
$router->get(   '/api/episodes/{id}',   [EpisodeController::class, 'show']);
$router->post(  '/api/episodes',        [EpisodeController::class, 'create']);
$router->put(   '/api/episodes/{id}',   [EpisodeController::class, 'update']);
$router->patch( '/api/episodes/{id}',   [EpisodeController::class, 'update']);
$router->delete('/api/episodes/{id}',   [EpisodeController::class, 'delete']);

// ---------- UZIVATELE ----------
$router->get(   '/api/users',           [UserController::class, 'index']);
$router->get(   '/api/users/{id}',      [UserController::class, 'show']);
$router->post(  '/api/users',           [UserController::class, 'create']);
$router->delete('/api/users/{id}',      [UserController::class, 'delete']);

// ---------- ZHLEDNUTE EPIZODY ----------
$router->get(   '/api/watched',         [WatchedController::class, 'index']);
$router->post(  '/api/watched',         [WatchedController::class, 'create']);
$router->delete('/api/watched/{id}',    [WatchedController::class, 'delete']);
