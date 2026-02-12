<?php
declare(strict_types=1);

namespace App\Controllers\Guru;

use App\Core\Controller;
use App\Models\Kelas;
use App\Models\KelasMember;
use App\Models\Submission;
use App\Models\Tugas;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

final class RekapController extends Controller
{
  public function index(): void
  {
    $kelas = (new Kelas())->all();
    $kelasId = (int)($_GET['kelas_id'] ?? 0);
    $selected = $kelasId > 0 ? (new Kelas())->find($kelasId) : null;
    $tasks = $kelasId > 0 ? (new Tugas())->byKelas($kelasId) : [];
    $members = $kelasId > 0 ? (new KelasMember())->members($kelasId) : [];
    $subMap = $kelasId > 0 ? (new Submission())->mapByTugasAndSiswa($kelasId) : [];

    $this->view('guru/rekap/index', [
      'kelas' => $kelas,
      'kelasId' => $kelasId,
      'selected' => $selected,
      'tasks' => $tasks,
      'members' => $members,
      'subMap' => $subMap,
    ]);
  }

  public function export(): void
  {
    $kelasId = (int)($_GET['kelas_id'] ?? 0);
    if ($kelasId <= 0) {
      $this->flash('error', 'Pilih kelas untuk export.');
      $this->redirect('/guru/rekap');
    }

    $kelas = (new Kelas())->find($kelasId);
    if (!$kelas) {
      $this->flash('error', 'Kelas tidak ditemukan.');
      $this->redirect('/guru/rekap');
    }

    $tasks = (new Tugas())->byKelas($kelasId);
    $members = (new KelasMember())->members($kelasId);
    $subMap = (new Submission())->mapByTugasAndSiswa($kelasId);

    $sheet = (new Spreadsheet())->getActiveSheet();
    $sheet->setTitle('Rekap');

    $col = 1;
    $sheet->setCellValueByColumnAndRow($col++, 1, 'NISN');
    $sheet->setCellValueByColumnAndRow($col++, 1, 'Nama');
    foreach ($tasks as $t) {
      $sheet->setCellValueByColumnAndRow($col++, 1, $t['nama']);
    }

    $rowNum = 2;
    foreach ($members as $m) {
      $col = 1;
      $sheet->setCellValueByColumnAndRow($col++, $rowNum, $m['nisn']);
      $sheet->setCellValueByColumnAndRow($col++, $rowNum, $m['nama']);
      foreach ($tasks as $t) {
        $sub = $subMap[(int)$m['id']][(int)$t['id']] ?? null;
        if ($t['tipe_penilaian'] === 'checklist') {
          $val = ((int)($sub['is_checked'] ?? 0) === 1) ? 1 : 0;
        } else {
          $val = $sub['nilai'] ?? '';
        }
        $sheet->setCellValueByColumnAndRow($col++, $rowNum, $val);
      }
      $rowNum++;
    }

    $filename = sprintf('rekap_%s_%s.xlsx', $kelas['jenjang'], preg_replace('/\s+/', '_', $kelas['rombel']));

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Cache-Control: max-age=0');

    $writer = new Xlsx($sheet->getParent());
    $writer->save('php://output');
    exit;
  }
}

