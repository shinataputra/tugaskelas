<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Siswa
{
  public function allWithKelas(): array
  {
    $sql = "SELECT s.*,
      GROUP_CONCAT(CONCAT(k.jenjang,' ',k.rombel) ORDER BY k.jenjang,k.rombel SEPARATOR ', ') AS kelas_list
      FROM siswa s
      LEFT JOIN kelas_members km ON km.siswa_id = s.id
      LEFT JOIN kelas k ON k.id = km.kelas_id
      GROUP BY s.id
      ORDER BY s.nama";
    return Database::pdo()->query($sql)->fetchAll();
  }

  public function all(): array
  {
    return Database::pdo()->query('SELECT * FROM siswa ORDER BY nama')->fetchAll();
  }

  public function find(int $id): ?array
  {
    $stmt = Database::pdo()->prepare('SELECT * FROM siswa WHERE id=?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
  }

  public function findByNisn(string $nisn): ?array
  {
    $stmt = Database::pdo()->prepare('SELECT * FROM siswa WHERE nisn=? LIMIT 1');
    $stmt->execute([$nisn]);
    $row = $stmt->fetch();
    return $row ?: null;
  }

  public function create(string $nisn, string $nama): int
  {
    $stmt = Database::pdo()->prepare('INSERT INTO siswa (nisn, nama) VALUES (?, ?)');
    $stmt->execute([$nisn, $nama]);
    return (int)Database::pdo()->lastInsertId();
  }

  public function update(int $id, string $nisn, string $nama): void
  {
    $stmt = Database::pdo()->prepare('UPDATE siswa SET nisn=?, nama=? WHERE id=?');
    $stmt->execute([$nisn, $nama, $id]);
  }

  public function delete(int $id): void
  {
    $stmt = Database::pdo()->prepare('DELETE FROM siswa WHERE id=?');
    $stmt->execute([$id]);
  }
}

