<?php
declare(strict_types=1);

namespace App\Middleware;

interface MiddlewareInterface
{
  /** @param callable():void $next */
  public function handle(callable $next): void;
}

