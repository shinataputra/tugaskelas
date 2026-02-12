<?php
declare(strict_types=1);

namespace App\Core;

use App\Models\User;

final class Auth
{
  public function user(): ?array
  {
    return $_SESSION['user'] ?? null;
  }

  public function check(): bool
  {
    return $this->user() !== null;
  }

  public function attempt(string $username, string $password): bool
  {
    $user = (new User())->findByUsername($username);
    if (!$user) return false;
    if (!password_verify($password, $user['password_hash'])) return false;

    $_SESSION['user'] = [
      'id' => (int)$user['id'],
      'username' => $user['username'],
      'role' => $user['role'],
      'student_id' => $user['student_id'] ? (int)$user['student_id'] : null,
      'name' => $user['name'] ?? null,
    ];
    return true;
  }

  public function logout(): void
  {
    unset($_SESSION['user']);
  }

  public function requireRole(array $roles): void
  {
    $u = $this->user();
    if (!$u || !in_array($u['role'], $roles, true)) {
      http_response_code(403);
      echo "403 Forbidden";
      exit;
    }
  }
}

