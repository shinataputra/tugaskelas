<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Kelas
{
  public function all(): array
  {
    return Database::pdo()->query('SELECT * FROM kelas ORDER BY jenjang, rombel')->fetchAll();
  }

  public function find(int $id): ?array
  {
    $stmt = Database::pdo()->prepare('SELECT * FROM kelas WHERE id=?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
  }

  public function create(string $jenjang, string $rombel): void
  {
    $stmt = Database::pdo()->prepare('INSERT INTO kelas (jenjang, rombel) VALUES (?, ?)');
    $stmt->execute([$jenjang, $rombel]);
  }

  public function update(int $id, string $jenjang, string $rombel): void
  {
    $stmt = Database::pdo()->prepare('UPDATE kelas SET jenjang=?, rombel=? WHERE id=?');
    $stmt->execute([$jenjang, $rombel, $id]);
  }

  public function delete(int $id): void
  {
    $stmt = Database::pdo()->prepare('DELETE FROM kelas WHERE id=?');
    $stmt->execute([$id]);
  }
}

