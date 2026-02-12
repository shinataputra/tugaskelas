<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Tugas
{
  public function byKelas(int $kelasId): array
  {
    $stmt = Database::pdo()->prepare('SELECT * FROM tugas WHERE kelas_id=? ORDER BY id');
    $stmt->execute([$kelasId]);
    return $stmt->fetchAll();
  }

  public function allWithKelas(): array
  {
    $sql = "SELECT t.*, k.jenjang, k.rombel
      FROM tugas t
      JOIN kelas k ON k.id = t.kelas_id
      ORDER BY k.jenjang, k.rombel, t.id";
    return Database::pdo()->query($sql)->fetchAll();
  }

  public function find(int $id): ?array
  {
    $stmt = Database::pdo()->prepare('SELECT * FROM tugas WHERE id=?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
  }

  public function create(int $kelasId, string $nama, string $deskripsi, string $tipe, bool $allowLink): void
  {
    $stmt = Database::pdo()->prepare('INSERT INTO tugas (kelas_id, nama, deskripsi, tipe_penilaian, allow_link) VALUES (?,?,?,?,?)');
    $stmt->execute([$kelasId, $nama, $deskripsi, $tipe, $allowLink ? 1 : 0]);
  }

  public function update(int $id, int $kelasId, string $nama, string $deskripsi, string $tipe, bool $allowLink): void
  {
    $stmt = Database::pdo()->prepare('UPDATE tugas SET kelas_id=?, nama=?, deskripsi=?, tipe_penilaian=?, allow_link=? WHERE id=?');
    $stmt->execute([$kelasId, $nama, $deskripsi, $tipe, $allowLink ? 1 : 0, $id]);
  }

  public function delete(int $id): void
  {
    $stmt = Database::pdo()->prepare('DELETE FROM tugas WHERE id=?');
    $stmt->execute([$id]);
  }
}

