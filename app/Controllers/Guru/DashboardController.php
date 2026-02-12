<?php
declare(strict_types=1);

namespace App\Controllers\Guru;

use App\Core\Controller;

final class DashboardController extends Controller
{
  public function index(): void
  {
    $this->view('guru/dashboard', []);
  }
}

