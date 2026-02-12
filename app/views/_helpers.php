<?php
declare(strict_types=1);

function e(?string $v): string {
  return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}

function base_url(string $path): string {
  $base = defined('BASE_PATH') ? rtrim(BASE_PATH, '/') : '';
  if ($base === '') $base = '';
  return $base . $path;
}

