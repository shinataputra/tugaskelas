<?php require __DIR__ . '/../../_helpers.php'; ?>

<div class="flex items-center justify-between mb-4">
  <div>
    <h1 class="text-xl font-semibold">Manajemen Anggota Kelas</h1>
    <p class="text-sm text-slate-600">Pilih kelas untuk melihat/menambah/menghapus anggota.</p>
  </div>
  <a class="px-3 py-2 rounded-lg bg-white border hover:bg-slate-50 text-sm" href="<?= e(base_url('/guru/dashboard')) ?>">Kembali</a>
</div>

<div class="bg-white border rounded-xl overflow-hidden">
  <table class="min-w-full text-sm">
    <thead class="bg-slate-100">
      <tr>
        <th class="text-left px-3 py-2">Jenjang</th>
        <th class="text-left px-3 py-2">Rombel</th>
        <th class="text-left px-3 py-2">Jumlah anggota</th>
        <th class="text-left px-3 py-2">Aksi</th>
      </tr>
    </thead>
    <tbody class="divide-y">
      <?php foreach ($rows as $r): ?>
        <tr>
          <td class="px-3 py-2"><?= e($r['jenjang']) ?></td>
          <td class="px-3 py-2"><?= e($r['rombel']) ?></td>
          <td class="px-3 py-2"><?= (int)$r['jumlah'] ?></td>
          <td class="px-3 py-2">
            <a class="px-3 py-1.5 rounded bg-slate-900 text-white hover:bg-slate-800" href="<?= e(base_url('/guru/anggota-kelas/view?kelas_id=' . (int)$r['id'])) ?>">View</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="4" class="px-3 py-6 text-center text-slate-600">Belum ada kelas.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

