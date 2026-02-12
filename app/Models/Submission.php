<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;

final class Submission
{
  public function upsertLink(int $tugasId, int $siswaId, ?string $link): void
  {
    $sql = "INSERT INTO submissions (tugas_id, siswa_id, link_proyek)
      VALUES (?,?,?)
      ON DUPLICATE KEY UPDATE link_proyek=VALUES(link_proyek)";
    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute([$tugasId, $siswaId, $link]);
  }

  public function clearLink(int $tugasId, int $siswaId): void
  {
    $stmt = Database::pdo()->prepare('UPDATE submissions SET link_proyek=NULL WHERE tugas_id=? AND siswa_id=?');
    $stmt->execute([$tugasId, $siswaId]);
  }

  public function setChecklist(int $tugasId, int $siswaId, bool $checked): void
  {
    $sql = "INSERT INTO submissions (tugas_id, siswa_id, is_checked)
      VALUES (?,?,?)
      ON DUPLICATE KEY UPDATE is_checked=VALUES(is_checked)";
    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute([$tugasId, $siswaId, $checked ? 1 : 0]);
  }

  public function setNilai(int $tugasId, int $siswaId, ?float $nilai): void
  {
    $sql = "INSERT INTO submissions (tugas_id, siswa_id, nilai)
      VALUES (?,?,?)
      ON DUPLICATE KEY UPDATE nilai=VALUES(nilai)";
    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute([$tugasId, $siswaId, $nilai]);
  }

  public function mapByTugasAndSiswa(int $kelasId): array
  {
    $sql = "SELECT sub.*, t.id AS tugas_id, s.id AS siswa_id
      FROM submissions sub
      JOIN tugas t ON t.id = sub.tugas_id
      JOIN kelas_members km ON km.siswa_id = sub.siswa_id AND km.kelas_id = t.kelas_id
      JOIN siswa s ON s.id = sub.siswa_id
      WHERE t.kelas_id = ?";
    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute([$kelasId]);
    $rows = $stmt->fetchAll();

    $map = [];
    foreach ($rows as $r) {
      $map[(int)$r['siswa_id']][(int)$r['tugas_id']] = $r;
    }
    return $map;
  }

  public function siswaDashboard(int $siswaId): array
  {
    $sql = "SELECT t.*, k.jenjang, k.rombel,
      sub.is_checked, sub.nilai, sub.link_proyek
      FROM kelas_members km
      JOIN tugas t ON t.kelas_id = km.kelas_id
      JOIN kelas k ON k.id = km.kelas_id
      LEFT JOIN submissions sub ON sub.tugas_id = t.id AND sub.siswa_id = km.siswa_id
      WHERE km.siswa_id = ?
      ORDER BY k.jenjang, k.rombel, t.id";
    $stmt = Database::pdo()->prepare($sql);
    $stmt->execute([$siswaId]);
    return $stmt->fetchAll();
  }
}

