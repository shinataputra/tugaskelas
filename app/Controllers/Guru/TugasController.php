<?php
declare(strict_types=1);

namespace App\Controllers\Guru;

use App\Core\Controller;
use App\Models\Kelas;
use App\Models\KelasMember;
use App\Models\Submission;
use App\Models\Tugas;

final class TugasController extends Controller
{
  public function index(): void
  {
    $kelas = (new Kelas())->all();
    $rows = (new Tugas())->allWithKelas();
    $this->view('guru/tugas/index', ['rows' => $rows, 'kelas' => $kelas]);
  }

  public function store(): void
  {
    $this->requirePost();
    $kelasId = (int)($_POST['kelas_id'] ?? 0);
    $nama = trim((string)($_POST['nama'] ?? ''));
    $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
    $tipe = (string)($_POST['tipe_penilaian'] ?? '');
    $allowLink = ((string)($_POST['allow_link'] ?? '0') === '1');

    if ($kelasId <= 0 || $nama === '' || $deskripsi === '' || !in_array($tipe, ['checklist','nilai'], true)) {
      $this->flash('error', 'Data tugas tidak valid.');
      $this->redirect('/guru/tugas');
    }

    (new Tugas())->create($kelasId, $nama, $deskripsi, $tipe, $allowLink);
    $this->flash('success', 'Tugas berhasil ditambahkan.');
    $this->redirect('/guru/tugas');
  }

  public function update(): void
  {
    $this->requirePost();
    $id = (int)($_POST['id'] ?? 0);
    $kelasId = (int)($_POST['kelas_id'] ?? 0);
    $nama = trim((string)($_POST['nama'] ?? ''));
    $deskripsi = trim((string)($_POST['deskripsi'] ?? ''));
    $tipe = (string)($_POST['tipe_penilaian'] ?? '');
    $allowLink = ((string)($_POST['allow_link'] ?? '0') === '1');

    if ($id <= 0 || $kelasId <= 0 || $nama === '' || $deskripsi === '' || !in_array($tipe, ['checklist','nilai'], true)) {
      $this->flash('error', 'Data edit tugas tidak valid.');
      $this->redirect('/guru/tugas');
    }

    (new Tugas())->update($id, $kelasId, $nama, $deskripsi, $tipe, $allowLink);
    $this->flash('success', 'Tugas berhasil diupdate.');
    $this->redirect('/guru/tugas');
  }

  public function destroy(): void
  {
    $this->requirePost();
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
      $this->flash('error', 'Tugas tidak valid.');
      $this->redirect('/guru/tugas');
    }
    (new Tugas())->delete($id);
    $this->flash('success', 'Tugas berhasil dihapus.');
    $this->redirect('/guru/tugas');
  }

  public function viewPerKelas(): void
  {
    $kelas = (new Kelas())->all();
    $kelasId = (int)($_GET['kelas_id'] ?? 0);

    $selected = $kelasId > 0 ? (new Kelas())->find($kelasId) : null;
    $tasks = $kelasId > 0 ? (new Tugas())->byKelas($kelasId) : [];
    $members = $kelasId > 0 ? (new KelasMember())->members($kelasId) : [];
    $subMap = $kelasId > 0 ? (new Submission())->mapByTugasAndSiswa($kelasId) : [];

    $this->view('guru/tugas/view', [
      'kelas' => $kelas,
      'kelasId' => $kelasId,
      'selected' => $selected,
      'tasks' => $tasks,
      'members' => $members,
      'subMap' => $subMap,
    ]);
  }

  public function saveNilai(): void
  {
    $this->requirePost();
    $tugasId = (int)($_POST['tugas_id'] ?? 0);
    $siswaId = (int)($_POST['siswa_id'] ?? 0);
    $kelasId = (int)($_POST['kelas_id'] ?? 0);

    if ($tugasId <= 0 || $siswaId <= 0) {
      $this->flash('error', 'Data tidak valid.');
      $this->redirect('/guru/tugas/view?kelas_id=' . $kelasId);
    }

    $tugas = (new Tugas())->find($tugasId);
    if (!$tugas) {
      $this->flash('error', 'Tugas tidak ditemukan.');
      $this->redirect('/guru/tugas/view?kelas_id=' . $kelasId);
    }

    $sub = new Submission();
    if ($tugas['tipe_penilaian'] === 'checklist') {
      $checked = ((string)($_POST['checked'] ?? '0') === '1');
      $sub->setChecklist($tugasId, $siswaId, $checked);
    } else {
      $nilaiRaw = trim((string)($_POST['nilai'] ?? ''));
      $nilai = ($nilaiRaw === '') ? null : (float)$nilaiRaw;
      if ($nilai !== null && ($nilai < 0 || $nilai > 100)) {
        $this->flash('error', 'Nilai harus 0-100.');
        $this->redirect('/guru/tugas/view?kelas_id=' . $kelasId);
      }
      $sub->setNilai($tugasId, $siswaId, $nilai);
    }

    $this->flash('success', 'Penilaian tersimpan.');
    $this->redirect('/guru/tugas/view?kelas_id=' . $kelasId);
  }
}

