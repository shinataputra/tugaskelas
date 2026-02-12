<?php
declare(strict_types=1);

namespace App\Controllers\Guru;

use App\Core\Controller;
use App\Models\Kelas;

final class KelasController extends Controller
{
  public function index(): void
  {
    $rows = (new Kelas())->all();
    $this->view('guru/kelas/index', ['rows' => $rows]);
  }

  public function store(): void
  {
    $this->requirePost();
    $jenjang = trim((string)($_POST['jenjang'] ?? ''));
    $rombel = trim((string)($_POST['rombel'] ?? ''));
    if ($jenjang === '' || $rombel === '') {
      $this->flash('error', 'Jenjang dan nama rombel wajib diisi.');
      $this->redirect('/guru/kelas');
    }
    (new Kelas())->create($jenjang, $rombel);
    $this->flash('success', 'Kelas berhasil ditambahkan.');
    $this->redirect('/guru/kelas');
  }

  public function update(): void
  {
    $this->requirePost();
    $id = (int)($_POST['id'] ?? 0);
    $jenjang = trim((string)($_POST['jenjang'] ?? ''));
    $rombel = trim((string)($_POST['rombel'] ?? ''));
    if ($id <= 0 || $jenjang === '' || $rombel === '') {
      $this->flash('error', 'Data kelas tidak valid.');
      $this->redirect('/guru/kelas');
    }
    (new Kelas())->update($id, $jenjang, $rombel);
    $this->flash('success', 'Kelas berhasil diupdate.');
    $this->redirect('/guru/kelas');
  }

  public function destroy(): void
  {
    $this->requirePost();
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
      $this->flash('error', 'Kelas tidak valid.');
      $this->redirect('/guru/kelas');
    }
    (new Kelas())->delete($id);
    $this->flash('success', 'Kelas berhasil dihapus.');
    $this->redirect('/guru/kelas');
  }
}

