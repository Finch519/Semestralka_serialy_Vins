<?php

namespace App\Controllers;

use App\Core\Request;

/**
 * Controller pro welcome stranku API.
 * Misto JSONu vraci HTML stranku s prehledem API a moznosti testu.
 */
class HomeController extends Controller
{
    /**
     * GET /
     * Vrati HTML welcome stranku s prehledem endpointu.
     */
    public function index(Request $request, array $params): void
    {
        // Posli HTML hlavicky a obsah z welcome.html
        header('Content-Type: text/html; charset=utf-8');
        readfile(__DIR__ . '/../../welcome.html');
        exit;
    }
}
