<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Auth;

final class RoleMiddleware implements MiddlewareInterface
{
  /** @var string[] */
  private array $roles;

  /** @param string[] $roles */
  public function __construct(array $roles)
  {
    $this->roles = $roles;
  }

  public function handle(callable $next): void
  {
    /** @var Auth $auth */
    $auth = $GLOBALS['auth'];
    $auth->requireRole($this->roles);
    $next();
  }
}

