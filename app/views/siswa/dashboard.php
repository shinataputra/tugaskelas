<?php require __DIR__ . '/../_helpers.php'; ?>

<div class="flex items-center justify-between mb-4">
  <div>
    <h1 class="text-xl font-semibold">Dashboard Siswa</h1>
    <p class="text-sm text-slate-600">Ringkasan progres tugas.</p>
  </div>
  <a class="px-3 py-2 rounded-lg bg-white border hover:bg-slate-50 text-sm" href="<?= e(base_url('/siswa/tugas')) ?>">Kelola Link Tugas</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div class="bg-white border rounded-xl p-4">
    <div class="font-semibold mb-2">Tugas Belum Dikerjakan (<?= count($todo) ?>)</div>
    <?php if (!$todo): ?>
      <div class="text-sm text-slate-600">Tidak ada.</div>
    <?php else: ?>
      <ul class="space-y-2">
        <?php foreach ($todo as $t): ?>
          <li class="border rounded-lg p-3">
            <div class="font-medium"><?= e($t['nama']) ?></div>
            <div class="text-xs text-slate-600"><?= e($t['jenjang']) ?> · <?= e($t['rombel']) ?> · <?= e($t['tipe_penilaian']) ?></div>
            <div class="text-sm text-slate-700 mt-2 whitespace-pre-line"><?= e($t['deskripsi']) ?></div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>

  <div class="bg-white border rounded-xl p-4">
    <div class="font-semibold mb-2">Tugas Sudah Dikerjakan (<?= count($done) ?>)</div>
    <?php if (!$done): ?>
      <div class="text-sm text-slate-600">Belum ada tugas yang selesai.</div>
    <?php else: ?>
      <ul class="space-y-2">
        <?php foreach ($done as $t): ?>
          <li class="border rounded-lg p-3">
            <div class="font-medium"><?= e($t['nama']) ?></div>
            <div class="text-xs text-slate-600"><?= e($t['jenjang']) ?> · <?= e($t['rombel']) ?> · <?= e($t['tipe_penilaian']) ?></div>
            <div class="mt-2 text-sm">
              <?php if ($t['tipe_penilaian'] === 'checklist'): ?>
                Status: <span class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 text-xs font-medium">Selesai</span>
              <?php else: ?>
                Nilai: <span class="font-semibold"><?= e((string)$t['nilai']) ?></span>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
</div>

