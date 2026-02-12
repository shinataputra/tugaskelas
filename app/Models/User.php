<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class User
{
  public function findByUsername(string $username): ?array
  {
    $pdo = Database::pdo();
    $stmt = $pdo->prepare('SELECT u.*, s.nama AS name FROM users u LEFT JOIN siswa s ON s.id = u.student_id WHERE u.username = ? LIMIT 1');
    $stmt->execute([$username]);
    $row = $stmt->fetch();
    return $row ?: null;
  }

  public function createGuruIfNotExists(): void
  {
    $pdo = Database::pdo();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
    $stmt->execute(['guru']);
    if ($stmt->fetch()) return;

    $hash = password_hash('guru123', PASSWORD_BCRYPT);
    $ins = $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES ('guru', ?, 'guru')");
    $ins->execute([$hash]);
  }

  public function createSiswaAccount(int $studentId, string $nisn): void
  {
    $pdo = Database::pdo();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE username=? LIMIT 1');
    $stmt->execute([$nisn]);
    if ($stmt->fetch()) return;

    $hash = password_hash('siswa123', PASSWORD_BCRYPT);
    $ins = $pdo->prepare("INSERT INTO users (username, password_hash, role, student_id) VALUES (?,?, 'siswa', ?)");
    $ins->execute([$nisn, $hash, $studentId]);
  }

  public function updateSiswaUsername(int $studentId, string $newNisn): void
  {
    $pdo = Database::pdo();
    $stmt = $pdo->prepare("UPDATE users SET username=? WHERE role='siswa' AND student_id=?");
    $stmt->execute([$newNisn, $studentId]);
  }
}

