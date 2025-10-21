<?php

namespace DentalClinic\Core;

/**
 * Simple Router with Role-based Access Control
 */
class Router
{
    private array $routes = [];
    private array $middlewares = [];

    /**
     * Add a GET route
     */
    public function get(string $path, $handler, array $middleware = []): void
    {
        $this->addRoute('GET', $path, $handler, $middleware);
    }

    /**
     * Add a POST route
     */
    public function post(string $path, $handler, array $middleware = []): void
    {
        $this->addRoute('POST', $path, $handler, $middleware);
    }

    /**
     * Add a PUT route
     */
    public function put(string $path, $handler, array $middleware = []): void
    {
        $this->addRoute('PUT', $path, $handler, $middleware);
    }

    /**
     * Add a DELETE route
     */
    public function delete(string $path, $handler, array $middleware = []): void
    {
        $this->addRoute('DELETE', $path, $handler, $middleware);
    }

    /**
     * Add a route
     */
    private function addRoute(string $method, string $path, $handler, array $middleware): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'middleware' => $middleware,
        ];
    }

    /**
     * Register middleware
     */
    public function middleware(string $name, callable $middleware): void
    {
        $this->middlewares[$name] = $middleware;
    }

    /**
     * Dispatch the request
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        foreach ($this->routes as $route) {
            if ($this->matchRoute($route, $method, $path)) {
                $this->executeRoute($route, $path);
                return;
            }
        }

        // No route found
        http_response_code(404);
        include __DIR__ . '/../../views/errors/404.php';
    }

    /**
     * Check if route matches
     */
    private function matchRoute(array $route, string $method, string $path): bool
    {
        if ($route['method'] !== $method) {
            return false;
        }

        $routePath = $route['path'];
        
        // Convert route parameters to regex
        $routePath = preg_replace('/\{([^}]+)\}/', '([^/]+)', $routePath);
        $routePath = str_replace('/', '\/', $routePath);
        
        return preg_match('/^' . $routePath . '$/', $path);
    }

    /**
     * Execute the matched route
     */
    private function executeRoute(array $route, string $path): void
    {
        // Execute middleware
        foreach ($route['middleware'] as $middlewareName) {
            if (isset($this->middlewares[$middlewareName])) {
                $result = call_user_func($this->middlewares[$middlewareName]);
                if ($result === false) {
                    return; // Middleware blocked the request
                }
            }
        }

        // Extract parameters
        $params = $this->extractParams($route['path'], $path);

        // Execute handler
        if (is_callable($route['handler'])) {
            call_user_func_array($route['handler'], $params);
        } elseif (is_string($route['handler'])) {
            // Handle Controller@method format
            if (strpos($route['handler'], '@') !== false) {
                [$controllerClass, $method] = explode('@', $route['handler']);
                $controller = new $controllerClass();
                call_user_func_array([$controller, $method], $params);
            } else {
                // Include view file
                include $route['handler'];
            }
        }
    }

    /**
     * Extract parameters from path
     */
    private function extractParams(string $routePath, string $actualPath): array
    {
        $routeParts = explode('/', trim($routePath, '/'));
        $actualParts = explode('/', trim($actualPath, '/'));
        
        $params = [];
        
        foreach ($routeParts as $index => $part) {
            if (strpos($part, '{') === 0 && strpos($part, '}') === strlen($part) - 1) {
                $paramName = trim($part, '{}');
                $params[$paramName] = $actualParts[$index] ?? null;
            }
        }
        
        return array_values($params);
    }

    /**
     * Create auth middleware
     */
    public static function authMiddleware(): callable
    {
        return function() {
            if (!Auth::check()) {
                header('Location: /login');
                exit;
            }
            return true;
        };
    }

    /**
     * Create role middleware
     */
    public static function roleMiddleware(string $role): callable
    {
        return function() use ($role) {
            if (!Auth::check()) {
                header('Location: /login');
                exit;
            }
            
            if (!Auth::hasRole($role)) {
                http_response_code(403);
                include __DIR__ . '/../../views/errors/403.php';
                exit;
            }
            
            return true;
        };
    }

    /**
     * Create permission middleware
     */
    public static function permissionMiddleware(string $permission): callable
    {
        return function() use ($permission) {
            if (!Auth::check()) {
                header('Location: /login');
                exit;
            }
            
            if (!Auth::can($permission)) {
                http_response_code(403);
                include __DIR__ . '/../../views/errors/403.php';
                exit;
            }
            
            return true;
        };
    }
}