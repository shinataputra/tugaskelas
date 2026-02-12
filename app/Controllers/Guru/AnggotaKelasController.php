<?php
declare(strict_types=1);

namespace App\Controllers\Guru;

use App\Core\Controller;
use App\Models\Kelas;
use App\Models\KelasMember;

final class AnggotaKelasController extends Controller
{
  public function kelasList(): void
  {
    $rows = (new KelasMember())->kelasList();
    $this->view('guru/anggota_kelas/kelas_list', ['rows' => $rows]);
  }

  public function view(): void
  {
    $kelasId = (int)($_GET['kelas_id'] ?? 0);
    $kelas = (new Kelas())->find($kelasId);
    if (!$kelas) {
      $this->flash('error', 'Kelas tidak ditemukan.');
      $this->redirect('/guru/anggota-kelas');
    }

    $km = new KelasMember();
    $members = $km->members($kelasId);
    $nonMembers = $km->nonMembers($kelasId);

    $this->view('guru/anggota_kelas/view', [
      'kelas' => $kelas,
      'members' => $members,
      'nonMembers' => $nonMembers,
    ]);
  }

  public function addMember(): void
  {
    $this->requirePost();
    $kelasId = (int)($_POST['kelas_id'] ?? 0);
    $siswaId = (int)($_POST['siswa_id'] ?? 0);
    if ($kelasId <= 0 || $siswaId <= 0) {
      $this->flash('error', 'Data tidak valid.');
      $this->redirect('/guru/anggota-kelas');
    }
    (new KelasMember())->add($kelasId, $siswaId);
    $this->flash('success', 'Anggota kelas berhasil ditambahkan.');
    $this->redirect('/guru/anggota-kelas/view?kelas_id=' . $kelasId);
  }

  public function removeMember(): void
  {
    $this->requirePost();
    $kelasId = (int)($_POST['kelas_id'] ?? 0);
    $siswaId = (int)($_POST['siswa_id'] ?? 0);
    if ($kelasId <= 0 || $siswaId <= 0) {
      $this->flash('error', 'Data tidak valid.');
      $this->redirect('/guru/anggota-kelas');
    }
    (new KelasMember())->remove($kelasId, $siswaId);
    $this->flash('success', 'Anggota kelas berhasil dihapus.');
    $this->redirect('/guru/anggota-kelas/view?kelas_id=' . $kelasId);
  }
}

