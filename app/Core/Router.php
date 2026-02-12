<?php
declare(strict_types=1);

namespace App\Core;

use App\Middleware\MiddlewareInterface;

final class Router
{
  /** @var array<string, array<string, array{handler: array, middleware: MiddlewareInterface[]}>> */
  private array $routes = ['GET' => [], 'POST' => []];

  /** @var MiddlewareInterface[] */
  private array $groupMiddleware = [];

  public function get(string $path, array $handler): void
  {
    $this->routes['GET'][$this->normalize($path)] = [
      'handler' => $handler,
      'middleware' => $this->groupMiddleware,
    ];
  }

  public function post(string $path, array $handler): void
  {
    $this->routes['POST'][$this->normalize($path)] = [
      'handler' => $handler,
      'middleware' => $this->groupMiddleware,
    ];
  }

  /**
   * @param callable(self):void $callback
   * @param MiddlewareInterface[] $middleware
   */
  public function group(string $prefix, callable $callback, array $middleware = []): void
  {
    $prevMiddleware = $this->groupMiddleware;
    $this->groupMiddleware = array_merge($this->groupMiddleware, $middleware);

    $prevRoutes = $this->routes;
    $temp = new self();
    $temp->groupMiddleware = $this->groupMiddleware;
    $callback($temp);

    foreach (['GET', 'POST'] as $method) {
      foreach ($temp->routes[$method] as $path => $data) {
        $this->routes[$method][$this->normalize($prefix . $path)] = $data;
      }
    }

    $this->groupMiddleware = $prevMiddleware;
  }

  public function dispatch(string $method, string $path): void
  {
    $method = strtoupper($method);
    $path = $this->normalize($path);

    $route = $this->routes[$method][$path] ?? null;
    if (!$route) {
      http_response_code(404);
      echo "404 Not Found";
      return;
    }

    $pipeline = $route['middleware'];
    $handler = $route['handler'];

    $next = function () use ($handler) {
      [$class, $action] = $handler;
      $controller = new $class();
      $controller->$action();
    };

    while ($mw = array_pop($pipeline)) {
      $prevNext = $next;
      $next = function () use ($mw, $prevNext) {
        $mw->handle($prevNext);
      };
    }

    $next();
  }

  private function normalize(string $path): string
  {
    if ($path === '') return '/';
    if ($path[0] !== '/') $path = '/' . $path;
    $path = rtrim($path, '/');
    return $path === '' ? '/' : $path;
  }
}

