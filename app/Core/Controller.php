<?php
declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
  protected function view(string $view, array $data = []): void
  {
    extract($data);
    $contentView = __DIR__ . '/../views/' . $view . '.php';
    require __DIR__ . '/../views/layouts/app.php';
  }

  protected function redirect(string $path): void
  {
    $base = defined('BASE_PATH') ? rtrim(BASE_PATH, '/') : '';
    if ($base === '') $base = '';
    header('Location: ' . $base . $path);
    exit;
  }

  protected function flash(string $type, string $message): void
  {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
  }

  protected function getFlash(): ?array
  {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
  }

  protected function requirePost(): void
  {
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
      http_response_code(405);
      echo "Method Not Allowed";
      exit;
    }
  }
}

