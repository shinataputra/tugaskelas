<?php
declare(strict_types=1);

use App\Core\Router;
use App\Core\Auth;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;
use App\Controllers\AuthController;
use App\Controllers\SiswaController;
use App\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Controllers\Guru\KelasController;
use App\Controllers\Guru\SiswaController as GuruSiswaController;
use App\Controllers\Guru\AnggotaKelasController;
use App\Controllers\Guru\TugasController;
use App\Controllers\Guru\RekapController;

require __DIR__ . '/config/config.php';

// Global container (sederhana)
$GLOBALS['router'] = new Router();
$GLOBALS['auth'] = new Auth();

$router = $GLOBALS['router'];

// Auth
$router->get('/', [AuthController::class, 'redirectHome']);
$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);

// Siswa
$router->group('/siswa', function (Router $r) {
  $r->get('/dashboard', [SiswaController::class, 'dashboard']);
  $r->get('/tugas', [SiswaController::class, 'tugasIndex']);
  $r->post('/tugas/simpan', [SiswaController::class, 'tugasSimpanLink']);
  $r->post('/tugas/hapus', [SiswaController::class, 'tugasHapusLink']);
}, [
  new AuthMiddleware(),
  new RoleMiddleware(['siswa']),
]);

// Guru
$router->group('/guru', function (Router $r) {
  $r->get('/dashboard', [GuruDashboardController::class, 'index']);

  // Kelas
  $r->get('/kelas', [KelasController::class, 'index']);
  $r->post('/kelas/tambah', [KelasController::class, 'store']);
  $r->post('/kelas/edit', [KelasController::class, 'update']);
  $r->post('/kelas/hapus', [KelasController::class, 'destroy']);

  // Siswa
  $r->get('/siswa', [GuruSiswaController::class, 'index']);
  $r->post('/siswa/tambah', [GuruSiswaController::class, 'store']);
  $r->post('/siswa/edit', [GuruSiswaController::class, 'update']);
  $r->post('/siswa/hapus', [GuruSiswaController::class, 'destroy']);

  // Anggota kelas
  $r->get('/anggota-kelas', [AnggotaKelasController::class, 'kelasList']);
  $r->get('/anggota-kelas/view', [AnggotaKelasController::class, 'view']);
  $r->post('/anggota-kelas/tambah', [AnggotaKelasController::class, 'addMember']);
  $r->post('/anggota-kelas/hapus', [AnggotaKelasController::class, 'removeMember']);

  // Tugas
  $r->get('/tugas', [TugasController::class, 'index']);
  $r->post('/tugas/tambah', [TugasController::class, 'store']);
  $r->post('/tugas/edit', [TugasController::class, 'update']);
  $r->post('/tugas/hapus', [TugasController::class, 'destroy']);
  $r->get('/tugas/view', [TugasController::class, 'viewPerKelas']);
  $r->post('/tugas/nilai', [TugasController::class, 'saveNilai']);

  // Rekap & export
  $r->get('/rekap', [RekapController::class, 'index']);
  $r->get('/rekap/export', [RekapController::class, 'export']);
}, [
  new AuthMiddleware(),
  new RoleMiddleware(['guru']),
]);

