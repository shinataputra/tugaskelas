<?php require __DIR__ . '/../../_helpers.php'; ?>

<div class="flex items-center justify-between mb-4">
  <div>
    <h1 class="text-xl font-semibold">Rekap & Export</h1>
    <p class="text-sm text-slate-600">Lihat rekap per kelas dan export ke Excel.</p>
  </div>
  <a class="px-3 py-2 rounded-lg bg-white border hover:bg-slate-50 text-sm" href="<?= e(base_url('/guru/dashboard')) ?>">Kembali</a>
</div>

<form method="get" action="<?= e(base_url('/guru/rekap')) ?>" class="bg-white border rounded-xl p-4 mb-4 flex flex-wrap items-end gap-3">
  <div>
    <label class="block text-sm font-medium mb-1">Pilih kelas</label>
    <select name="kelas_id" class="border rounded-lg px-3 py-2">
      <option value="0">- pilih -</option>
      <?php foreach ($kelas as $k): ?>
        <option value="<?= (int)$k['id'] ?>" <?= ((int)$k['id'] === (int)$kelasId) ? 'selected' : '' ?>>
          <?= e($k['jenjang']) ?> <?= e($k['rombel']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </div>
  <button class="px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800">Lihat</button>
  <?php if ($kelasId > 0): ?>
    <a class="px-4 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700" href="<?= e(base_url('/guru/rekap/export?kelas_id=' . (int)$kelasId)) ?>">Export .xlsx</a>
  <?php endif; ?>
</form>

<?php if ($kelasId <= 0): ?>
  <div class="text-sm text-slate-600">Silakan pilih kelas.</div>
<?php else: ?>
  <div class="bg-white border rounded-xl overflow-hidden">
    <div class="px-4 py-3 border-b font-semibold">
      Rekap: <?= e($selected['jenjang']) ?> <?= e($selected['rombel']) ?>
    </div>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-slate-100">
          <tr>
            <th class="text-left px-3 py-2">NISN</th>
            <th class="text-left px-3 py-2">Nama</th>
            <?php foreach ($tasks as $t): ?>
              <th class="text-left px-3 py-2 whitespace-nowrap"><?= e($t['nama']) ?></th>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody class="divide-y">
          <?php foreach ($members as $m): ?>
            <tr>
              <td class="px-3 py-2 font-mono"><?= e($m['nisn']) ?></td>
              <td class="px-3 py-2"><?= e($m['nama']) ?></td>
              <?php foreach ($tasks as $t): ?>
                <?php $sub = $subMap[(int)$m['id']][(int)$t['id']] ?? null; ?>
                <td class="px-3 py-2">
                  <?php if ($t['tipe_penilaian'] === 'checklist'): ?>
                    <?= ((int)($sub['is_checked'] ?? 0) === 1) ? '✓' : '-' ?>
                  <?php else: ?>
                    <?= e($sub['nilai'] ?? '-') ?>
                  <?php endif; ?>
                </td>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>
          <?php if (!$members): ?>
            <tr><td colspan="3" class="px-3 py-6 text-center text-slate-600">Belum ada anggota kelas.</td></tr>
          <?php endif; ?>
          <?php if (!$tasks): ?>
            <tr><td colspan="3" class="px-3 py-6 text-center text-slate-600">Belum ada tugas untuk kelas ini.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

