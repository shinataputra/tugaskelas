<?php
declare(strict_types=1);

namespace App\Controllers\Guru;

use App\Core\Controller;
use App\Models\Kelas;
use App\Models\KelasMember;
use App\Models\Siswa;
use App\Models\User;

final class SiswaController extends Controller
{
  public function index(): void
  {
    $kelas = (new Kelas())->all();
    $rows = (new Siswa())->allWithKelas();
    $this->view('guru/siswa/index', ['rows' => $rows, 'kelas' => $kelas]);
  }

  public function store(): void
  {
    $this->requirePost();
    $nisn = trim((string)($_POST['nisn'] ?? ''));
    $nama = trim((string)($_POST['nama'] ?? ''));
    $kelasId = (int)($_POST['kelas_id'] ?? 0);

    if ($nisn === '' || $nama === '') {
      $this->flash('error', 'NISN dan Nama wajib diisi.');
      $this->redirect('/guru/siswa');
    }
    if (!preg_match('/^[0-9]{5,}$/', $nisn)) {
      $this->flash('error', 'NISN harus angka (minimal 5 digit).');
      $this->redirect('/guru/siswa');
    }

    $siswaModel = new Siswa();
    if ($siswaModel->findByNisn($nisn)) {
      $this->flash('error', 'NISN sudah terdaftar.');
      $this->redirect('/guru/siswa');
    }

    $studentId = $siswaModel->create($nisn, $nama);
    (new User())->createSiswaAccount($studentId, $nisn);

    if ($kelasId > 0) {
      (new KelasMember())->add($kelasId, $studentId);
    }

    $this->flash('success', 'Siswa berhasil ditambahkan. Password default: siswa123');
    $this->redirect('/guru/siswa');
  }

  public function update(): void
  {
    $this->requirePost();
    $id = (int)($_POST['id'] ?? 0);
    $nisn = trim((string)($_POST['nisn'] ?? ''));
    $nama = trim((string)($_POST['nama'] ?? ''));

    if ($id <= 0 || $nisn === '' || $nama === '') {
      $this->flash('error', 'Data siswa tidak valid.');
      $this->redirect('/guru/siswa');
    }

    $siswaModel = new Siswa();
    $current = $siswaModel->find($id);
    if (!$current) {
      $this->flash('error', 'Siswa tidak ditemukan.');
      $this->redirect('/guru/siswa');
    }

    $exists = $siswaModel->findByNisn($nisn);
    if ($exists && (int)$exists['id'] !== $id) {
      $this->flash('error', 'NISN sudah dipakai siswa lain.');
      $this->redirect('/guru/siswa');
    }

    $siswaModel->update($id, $nisn, $nama);
    if ($current['nisn'] !== $nisn) {
      (new User())->updateSiswaUsername($id, $nisn);
    }

    $this->flash('success', 'Data siswa berhasil diupdate.');
    $this->redirect('/guru/siswa');
  }

  public function destroy(): void
  {
    $this->requirePost();
    $id = (int)($_POST['id'] ?? 0);
    if ($id <= 0) {
      $this->flash('error', 'Siswa tidak valid.');
      $this->redirect('/guru/siswa');
    }
    (new Siswa())->delete($id);
    $this->flash('success', 'Siswa berhasil dihapus.');
    $this->redirect('/guru/siswa');
  }
}

