<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class KelasMember
{
  public function kelasList(): array
  {
    $sql = "SELECT k.*,
      (SELECT COUNT(*) FROM kelas_members km WHERE km.kelas_id = k.id) AS jumlah
      FROM kelas k ORDER BY k.jenjang, k.rombel";
    return Database::pdo()->query($sql)->fetchAll();
  }

  public function members(int $kelasId): array
  {
    $sql = "SELECT s.*
      FROM kelas_members km
      JOIN siswa s ON s.id = km.siswa_id
      WHERE km.kelas_id = ?
      ORDER BY s.nama";
    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute([$kelasId]);
    return $stmt->fetchAll();
  }

  public function nonMembers(int $kelasId): array
  {
    $sql = "SELECT s.*
      FROM siswa s
      WHERE s.id NOT IN (SELECT km.siswa_id FROM kelas_members km WHERE km.kelas_id = ?)
      ORDER BY s.nama";
    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute([$kelasId]);
    return $stmt->fetchAll();
  }

  public function add(int $kelasId, int $siswaId): void
  {
    $stmt = Database::pdo()->prepare('INSERT IGNORE INTO kelas_members (kelas_id, siswa_id) VALUES (?, ?)');
    $stmt->execute([$kelasId, $siswaId]);
  }

  public function remove(int $kelasId, int $siswaId): void
  {
    $stmt = Database::pdo()->prepare('DELETE FROM kelas_members WHERE kelas_id=? AND siswa_id=?');
    $stmt->execute([$kelasId, $siswaId]);
  }

  public function kelasIdsBySiswa(int $siswaId): array
  {
    $stmt = Database::pdo()->prepare('SELECT kelas_id FROM kelas_members WHERE siswa_id=?');
    $stmt->execute([$siswaId]);
    return array_map(fn($r) => (int)$r['kelas_id'], $stmt->fetchAll());
  }
}

