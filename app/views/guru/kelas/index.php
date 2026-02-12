<?php require __DIR__ . '/../../_helpers.php'; ?>

<div class="flex items-center justify-between mb-4">
  <div>
    <h1 class="text-xl font-semibold">Manajemen Kelas</h1>
    <p class="text-sm text-slate-600">Tambah, edit, dan hapus kelas.</p>
  </div>
  <a class="px-3 py-2 rounded-lg bg-white border hover:bg-slate-50 text-sm" href="<?= e(base_url('/guru/dashboard')) ?>">Kembali</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
  <div class="bg-white border rounded-xl p-4">
    <div class="font-semibold mb-3">Tambah Kelas</div>
    <form method="post" action="<?= e(base_url('/guru/kelas/tambah')) ?>" class="space-y-3">
      <div>
        <label class="block text-sm font-medium mb-1">Jenjang</label>
        <input name="jenjang" class="w-full border rounded-lg px-3 py-2" placeholder="Contoh: X, XI, XII" />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Nama rombel</label>
        <input name="rombel" class="w-full border rounded-lg px-3 py-2" placeholder="Contoh: RPL 1" />
      </div>
      <button class="w-full px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800">Simpan</button>
    </form>
  </div>

  <div class="md:col-span-2 bg-white border rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-slate-100">
          <tr>
            <th class="text-left px-3 py-2">Jenjang</th>
            <th class="text-left px-3 py-2">Rombel</th>
            <th class="text-left px-3 py-2">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="px-3 py-2"><?= e($r['jenjang']) ?></td>
              <td class="px-3 py-2"><?= e($r['rombel']) ?></td>
              <td class="px-3 py-2">
                <div class="flex flex-wrap gap-2">
                  <form method="post" action="<?= e(base_url('/guru/kelas/edit')) ?>" class="flex items-center gap-2">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                    <input name="jenjang" value="<?= e($r['jenjang']) ?>" class="border rounded px-2 py-1 w-20" />
                    <input name="rombel" value="<?= e($r['rombel']) ?>" class="border rounded px-2 py-1 w-40" />
                    <button class="px-3 py-1.5 rounded bg-emerald-600 text-white hover:bg-emerald-700">Update</button>
                  </form>
                  <form method="post" action="<?= e(base_url('/guru/kelas/hapus')) ?>">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                    <button class="px-3 py-1.5 rounded bg-rose-600 text-white hover:bg-rose-700">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$rows): ?>
            <tr><td colspan="3" class="px-3 py-6 text-center text-slate-600">Belum ada kelas.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

