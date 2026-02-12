<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;
use App\Models\User;

final class AuthController extends Controller
{
  public function redirectHome(): void
  {
    /** @var Auth $auth */
    $auth = $GLOBALS['auth'];
    $u = $auth->user();
    if (!$u) {
      $this->redirect('/login');
    }
    if ($u['role'] === 'guru') $this->redirect('/guru/dashboard');
    $this->redirect('/siswa/dashboard');
  }

  public function showLogin(): void
  {
    $this->view('auth/login', []);
  }

  public function login(): void
  {
    $this->requirePost();

    // ensure guru seeded (optional safety)
    try { (new User())->createGuruIfNotExists(); } catch (\Throwable $e) {}

    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');

    if ($username === '' || $password === '') {
      $this->flash('error', 'Username dan password wajib diisi.');
      $this->redirect('/login');
    }

    /** @var Auth $auth */
    $auth = $GLOBALS['auth'];
    if (!$auth->attempt($username, $password)) {
      $this->flash('error', 'Login gagal. Periksa username/password.');
      $this->redirect('/login');
    }

    $u = $auth->user();
    if ($u && $u['role'] === 'guru') $this->redirect('/guru/dashboard');
    $this->redirect('/siswa/dashboard');
  }

  public function logout(): void
  {
    $this->requirePost();
    /** @var Auth $auth */
    $auth = $GLOBALS['auth'];
    $auth->logout();
    $this->flash('success', 'Berhasil logout.');
    $this->redirect('/login');
  }
}

