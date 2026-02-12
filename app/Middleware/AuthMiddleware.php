<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;

final class AuthMiddleware implements MiddlewareInterface
{
  public function handle(callable $next): void
  {
    /** @var Auth $auth */
    $auth = $GLOBALS['auth'];
    if (!$auth->check()) {
      header('Location: ' . (defined('BASE_PATH') ? rtrim(BASE_PATH, '/') : '') . '/login');
      exit;
    }
    $next();
  }
}

