<?php

namespace App\Core;

/**
 * Smerovac HTTP pozadavku.
 *
 * Pouziti:
 *   $router = new Router();
 *   $router->get('/api/series',         [SeriesController::class, 'index']);
 *   $router->get('/api/series/{id}',    [SeriesController::class, 'show']);
 *   $router->post('/api/series',        [SeriesController::class, 'create']);
 *   $router->dispatch($request);
 */
class Router
{
    /**
     * Pole vsech registrovanych pravidel.
     * Kazde pravidlo ma: method, pattern, handler.
     */
    private array $routes = [];

    // -----------------------------------------------------------------
    // METODY PRO REGISTRACI ROUT
    // -----------------------------------------------------------------

    /**
     * @param string $pattern URI vzor, napr. '/api/series/{id}'
     * @param array $handler [TridaControlleru::class, 'metoda']
     */
    public function get(string $pattern, array $handler): void
    {
        $this->addRoute('GET', $pattern, $handler);
    }

    public function post(string $pattern, array $handler): void
    {
        $this->addRoute('POST', $pattern, $handler);
    }

    public function put(string $pattern, array $handler): void
    {
        $this->addRoute('PUT', $pattern, $handler);
    }

    public function patch(string $pattern, array $handler): void
    {
        $this->addRoute('PATCH', $pattern, $handler);
    }

    public function delete(string $pattern, array $handler): void
    {
        $this->addRoute('DELETE', $pattern, $handler);
    }

    private function addRoute(string $method, string $pattern, array $handler): void
    {
        $this->routes[] = [
            'method'  => $method,
            'pattern' => $pattern,
            'handler' => $handler,
        ];
    }

    // -----------------------------------------------------------------
    // SPUSTENI - najde route a zavola handler
    // -----------------------------------------------------------------

    /**
     * Najde odpovidajici route pro request a zavola jeji handler.
     * Pokud zadna nesedi, vrati 404.
     */
    public function dispatch(Request $request): void
    {
        $method = $request->method();
        $uri    = $request->uri();

        // OPTIONS request (CORS preflight) - jen vratit 200, prohlizec si overuje povoleni
        if ($method === 'OPTIONS') {
            Response::json(['ok' => true], 200);
            return;
        }

        foreach ($this->routes as $route) {
            // Metoda musi sedet
            if ($route['method'] !== $method) {
                continue;
            }

            // Zkusime, jestli URI sedi vzoru
            $params = $this->matchPattern($route['pattern'], $uri);
            if ($params === null) {
                continue;
            }

            // Sedi! Zavolame handler s parametry
            $this->callHandler($route['handler'], $request, $params);
            return;
        }

        // Zadna route nesedi
        Response::error('Endpoint nenalezen: ' . $method . ' ' . $uri, 404);
    }

    /**
     * Porovna vzor route s aktualni URI.
     * Vrati pole parametru (z {id} apod.) nebo null pokud nesedi.
     *
     * Priklad:
     *   pattern: /api/series/{id}
     *   uri:     /api/series/5
     *   vrati:   ['id' => '5']
     */
    private function matchPattern(string $pattern, string $uri): ?array
    {
        // Z {id} udelej regex skupinu (?P<id>[^/]+)
        // (?P<jmeno>...) je nazvana zachytova skupina v PCRE
        $regex = preg_replace('/\{([a-zA-Z_]+)\}/', '(?P<$1>[^/]+)', $pattern);

        // Zaobalime do plneho regexu, escapujeme lomitka
        $regex = '#^' . $regex . '$#';

        if (!preg_match($regex, $uri, $matches)) {
            return null;
        }

        // Vyfiltrujeme jen pojmenovane skupiny (parametry)
        $params = [];
        foreach ($matches as $key => $value) {
            if (is_string($key)) {
                $params[$key] = $value;
            }
        }
        return $params;
    }

    /**
     * Vytvori instanci controlleru a zavola jeho metodu.
     */
    private function callHandler(array $handler, Request $request, array $params): void
    {
        [$controllerClass, $methodName] = $handler;

        // Existuje trida controlleru?
        if (!class_exists($controllerClass)) {
            Response::error("Controller neexistuje: $controllerClass", 500);
            return;
        }

        $controller = new $controllerClass();

        // Existuje metoda?
        if (!method_exists($controller, $methodName)) {
            Response::error("Metoda neexistuje: $controllerClass::$methodName", 500);
            return;
        }

        // Zavolame metodu s requestem a parametry z URI
        $controller->$methodName($request, $params);
    }
}
