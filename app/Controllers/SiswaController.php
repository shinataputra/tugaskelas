<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Submission;

final class SiswaController extends Controller
{
  public function dashboard(): void
  {
    $user = $_SESSION['user'];
    $siswaId = (int)($user['student_id'] ?? 0);
    if ($siswaId <= 0) {
      $this->flash('error', 'Akun siswa belum terhubung ke data siswa. Hubungi guru.');
      $this->redirect('/login');
    }

    $rows = (new Submission())->siswaDashboard($siswaId);

    $done = [];
    $todo = [];
    foreach ($rows as $r) {
      $tipe = $r['tipe_penilaian'];
      $isDone = false;
      if ($tipe === 'checklist') $isDone = ((int)($r['is_checked'] ?? 0) === 1);
      if ($tipe === 'nilai') $isDone = ($r['nilai'] !== null);

      if ($isDone) $done[] = $r;
      else $todo[] = $r;
    }

    $this->view('siswa/dashboard', [
      'done' => $done,
      'todo' => $todo,
    ]);
  }

  public function tugasIndex(): void
  {
    $user = $_SESSION['user'];
    $siswaId = (int)($user['student_id'] ?? 0);
    $rows = (new Submission())->siswaDashboard($siswaId);
    $this->view('siswa/tugas', ['rows' => $rows]);
  }

  public function tugasSimpanLink(): void
  {
    $this->requirePost();
    $user = $_SESSION['user'];
    $siswaId = (int)($user['student_id'] ?? 0);
    $tugasId = (int)($_POST['tugas_id'] ?? 0);
    $link = trim((string)($_POST['link_proyek'] ?? ''));
    if ($tugasId <= 0) {
      $this->flash('error', 'Tugas tidak valid.');
      $this->redirect('/siswa/tugas');
    }
    if ($link !== '' && !preg_match('~^https?://~i', $link)) {
      $this->flash('error', 'Link harus diawali http:// atau https://');
      $this->redirect('/siswa/tugas');
    }

    (new Submission())->upsertLink($tugasId, $siswaId, $link === '' ? null : $link);
    $this->flash('success', 'Link proyek berhasil disimpan.');
    $this->redirect('/siswa/tugas');
  }

  public function tugasHapusLink(): void
  {
    $this->requirePost();
    $user = $_SESSION['user'];
    $siswaId = (int)($user['student_id'] ?? 0);
    $tugasId = (int)($_POST['tugas_id'] ?? 0);
    if ($tugasId <= 0) {
      $this->flash('error', 'Tugas tidak valid.');
      $this->redirect('/siswa/tugas');
    }
    (new Submission())->clearLink($tugasId, $siswaId);
    $this->flash('success', 'Link proyek dihapus.');
    $this->redirect('/siswa/tugas');
  }
}

