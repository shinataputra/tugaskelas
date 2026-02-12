<?php require __DIR__ . '/../../_helpers.php'; ?>

<div class="flex items-center justify-between mb-4">
  <div>
    <h1 class="text-xl font-semibold">View Tugas per Kelas</h1>
    <p class="text-sm text-slate-600">Tampilan tabel penilaian & link proyek.</p>
  </div>
  <a class="px-3 py-2 rounded-lg bg-white border hover:bg-slate-50 text-sm" href="<?= e(base_url('/guru/dashboard')) ?>">Kembali</a>
</div>

<form method="get" action="<?= e(base_url('/guru/tugas/view')) ?>" class="bg-white border rounded-xl p-4 mb-4 flex flex-wrap items-end gap-3">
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
</form>

<?php if ($kelasId <= 0): ?>
  <div class="text-sm text-slate-600">Silakan pilih kelas terlebih dahulu.</div>
<?php else: ?>
  <div class="bg-white border rounded-xl overflow-hidden">
    <div class="px-4 py-3 border-b font-semibold">
      Kelas: <?= e($selected['jenjang']) ?> <?= e($selected['rombel']) ?>
    </div>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-slate-100">
          <tr>
            <th class="text-left px-3 py-2 sticky left-0 bg-slate-100">NISN</th>
            <th class="text-left px-3 py-2 sticky left-[120px] bg-slate-100">Nama</th>
            <?php foreach ($tasks as $t): ?>
              <th class="text-left px-3 py-2 whitespace-nowrap"><?= e($t['nama']) ?></th>
              <?php if ((int)$t['allow_link'] === 1): ?>
                <th class="text-left px-3 py-2 whitespace-nowrap">Link <?= e($t['nama']) ?></th>
              <?php endif; ?>
            <?php endforeach; ?>
          </tr>
        </thead>
        <tbody class="divide-y">
          <?php foreach ($members as $m): ?>
            <tr>
              <td class="px-3 py-2 font-mono sticky left-0 bg-white w-[120px]"><?= e($m['nisn']) ?></td>
              <td class="px-3 py-2 sticky left-[120px] bg-white w-[220px]"><?= e($m['nama']) ?></td>

              <?php foreach ($tasks as $t): ?>
                <?php $sub = $subMap[(int)$m['id']][(int)$t['id']] ?? null; ?>
                <td class="px-3 py-2 align-top">
                  <form method="post" action="<?= e(base_url('/guru/tugas/nilai')) ?>" class="flex items-center gap-2">
                    <input type="hidden" name="kelas_id" value="<?= (int)$kelasId ?>" />
                    <input type="hidden" name="tugas_id" value="<?= (int)$t['id'] ?>" />
                    <input type="hidden" name="siswa_id" value="<?= (int)$m['id'] ?>" />

                    <?php if ($t['tipe_penilaian'] === 'checklist'): ?>
                      <input type="hidden" name="checked" value="0" />
                      <input type="checkbox" name="checked" value="1" <?= ((int)($sub['is_checked'] ?? 0) === 1) ? 'checked' : '' ?> class="h-4 w-4" />
                      <button class="px-2 py-1 rounded bg-slate-900 text-white hover:bg-slate-800 text-xs">Simpan</button>
                    <?php else: ?>
                      <input name="nilai" value="<?= e($sub['nilai'] ?? '') ?>" class="border rounded px-2 py-1 w-20" placeholder="0-100" />
                      <button class="px-2 py-1 rounded bg-slate-900 text-white hover:bg-slate-800 text-xs">Simpan</button>
                    <?php endif; ?>
                  </form>
                </td>

                <?php if ((int)$t['allow_link'] === 1): ?>
                  <td class="px-3 py-2 align-top">
                    <?php $link = $sub['link_proyek'] ?? null; ?>
                    <?php if ($link): ?>
                      <a class="text-blue-600 hover:underline break-all" href="<?= e($link) ?>" target="_blank" rel="noopener">Buka</a>
                    <?php else: ?>
                      <span class="text-xs text-slate-500">-</span>
                    <?php endif; ?>
                  </td>
                <?php endif; ?>
              <?php endforeach; ?>
            </tr>
          <?php endforeach; ?>

          <?php if (!$members): ?>
            <tr><td colspan="<?= 2 + count($tasks) * 2 ?>" class="px-3 py-6 text-center text-slate-600">Belum ada anggota kelas.</td></tr>
          <?php endif; ?>
          <?php if (!$tasks): ?>
            <tr><td colspan="3" class="px-3 py-6 text-center text-slate-600">Belum ada tugas untuk kelas ini.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

