<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class Router
{
    private array $routes = [];

    public function get(string $uri, array $action): void
    {
        $this->routes['GET'][$this->normalize($uri)] = $action;
    }

    public function post(string $uri, array $action): void
    {
        $this->routes['POST'][$this->normalize($uri)] = $action;
    }

    public function dispatch(string $method, string $uri): void
    {
        $method = strtoupper($method);

        $uri = $this->normalize((string) parse_url($uri, PHP_URL_PATH));

        foreach ($this->routes[$method] ?? [] as $path => $action) {
            $pattern = str_replace(['\{', '\}'], ['{', '}'], preg_quote($path, '#'));
            $pattern = preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $pattern);

            if (preg_match('#^' . $pattern . '$#', $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                [$controller, $methodName] = $action;

                if (!class_exists($controller)) {
                    throw new RuntimeException("Controller {$controller} not found");
                }

                $controllerInstance = new $controller();

                if (!method_exists($controllerInstance, $methodName)) {
                    throw new RuntimeException("Method {$controller}::{$methodName} not found");
                }

                try {
                    call_user_func_array([$controllerInstance, $methodName], $params);
                } catch (NotFoundException) {
                    $this->notFound();
                }

                return;
            }
        }

        $this->notFound();
    }

    private function normalize(string $uri): string
    {
        return trim($uri, '/');
    }

    private function notFound(): void
    {
        http_response_code(404);
        View::render('404.tpl');
    }
}
