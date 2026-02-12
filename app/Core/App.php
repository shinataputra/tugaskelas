<?php
declare(strict_types=1);

namespace App\Core;

final class App
{
  public function run(): void
  {
    /** @var Router $router */
    $router = $GLOBALS['router'];
    $router->dispatch($_SERVER['REQUEST_METHOD'] ?? 'GET', $this->currentPath());
  }

  private function currentPath(): string
  {
    $uri = $_SERVER['REQUEST_URI'] ?? '/';
    $path = parse_url($uri, PHP_URL_PATH) ?: '/';

    if (defined('BASE_PATH') && BASE_PATH !== '/' && str_starts_with($path, BASE_PATH)) {
      $path = substr($path, strlen(BASE_PATH));
      if ($path === '') $path = '/';
    }

    return $path;
  }
}

