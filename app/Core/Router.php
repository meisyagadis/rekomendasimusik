<?php
// app/Core/Router.php

namespace App\Core;

class Router
{
    private array $routes = [];

    public function get(string $path, $handler, array $middlewares = []): void
    {
        $this->addRoute('GET', $path, $handler, $middlewares);
    }

    public function post(string $path, $handler, array $middlewares = []): void
    {
        $this->addRoute('POST', $path, $handler, $middlewares);
    }

    public function put(string $path, $handler, array $middlewares = []): void
    {
        $this->addRoute('PUT', $path, $handler, $middlewares);
    }

    public function delete(string $path, $handler, array $middlewares = []): void
    {
        $this->addRoute('DELETE', $path, $handler, $middlewares);
    }

    private function addRoute(string $method, string $path, $handler, array $middlewares): void
    {
        // Normalisasi path
        $path = '/' . trim($path, '/');
        if ($path === '//') $path = '/';

        // Konversi path pattern ke regex (mis. /ratings/{id_rating})
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $path);
        $pattern = '#^' . $pattern . '$#';

        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'pattern' => $pattern,
            'handler' => $handler,
            'middlewares' => $middlewares
        ];
    }

    public function dispatch(string $uri, string $method)
    {
        // Handle method spoofing (_method in POST for PUT/DELETE)
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        // Strip query string and base subfolder
        $parsedUri = parse_url($uri, PHP_URL_PATH);
        
        // Cek path relatif terhadap script name
        $scriptDir = dirname($_SERVER['SCRIPT_NAME']);
        if ($scriptDir !== '/' && strpos($parsedUri, $scriptDir) === 0) {
            $parsedUri = substr($parsedUri, strlen($scriptDir));
        }
        $parsedUri = '/' . trim($parsedUri, '/');
        if ($parsedUri === '//') $parsedUri = '/';

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && preg_match($route['pattern'], $parsedUri, $matches)) {
                // Jalankan middlewares
                foreach ($route['middlewares'] as $middlewareClass) {
                    $mw = new $middlewareClass();
                    $result = $mw->handle();
                    if ($result === false) {
                        return; // Dihentikan oleh middleware (misal redirect)
                    }
                }

                // Ambil params dari URL
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);

                // Eksekusi handler
                if (is_array($route['handler'])) {
                    [$class, $action] = $route['handler'];
                    $controller = new $class();
                    return call_user_func_array([$controller, $action], [$params]);
                } elseif (is_callable($route['handler'])) {
                    return call_user_func_array($route['handler'], [$params]);
                }
            }
        }

        // 404 Not Found
        http_response_code(404);
        echo "<div style='font-family:sans-serif; text-align:center; padding:50px;'>";
        echo "<h1>404 - Halaman Tidak Ditemukan</h1>";
        echo "<p>Halaman atau rute <code>" . htmlspecialchars($parsedUri) . "</code> tidak tersedia.</p>";
        echo "<a href='" . url('/') . "' style='color:#10b981; text-decoration:none;'>Kembali ke Beranda</a>";
        echo "</div>";
    }
}
