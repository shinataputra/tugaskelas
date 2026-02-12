<?php require __DIR__ . '/../_helpers.php'; ?>

<div class="flex items-center justify-between mb-4">
  <div>
    <h1 class="text-xl font-semibold">Manajemen Tugas (Link Proyek)</h1>
    <p class="text-sm text-slate-600">Isi link tugas/proyek untuk tugas yang mengaktifkan input link.</p>
  </div>
  <a class="px-3 py-2 rounded-lg bg-white border hover:bg-slate-50 text-sm" href="<?= e(base_url('/siswa/dashboard')) ?>">Kembali</a>
</div>

<div class="bg-white border rounded-xl overflow-hidden">
  <div class="overflow-x-auto">
    <table class="min-w-full text-sm">
      <thead class="bg-slate-100 text-slate-700">
        <tr>
          <th class="text-left px-3 py-2">Kelas</th>
          <th class="text-left px-3 py-2">Tugas</th>
          <th class="text-left px-3 py-2">Tipe</th>
          <th class="text-left px-3 py-2">Link Proyek</th>
          <th class="text-left px-3 py-2">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y">
        <?php foreach ($rows as $r): ?>
          <tr>
            <td class="px-3 py-2 whitespace-nowrap"><?= e($r['jenjang']) ?> <?= e($r['rombel']) ?></td>
            <td class="px-3 py-2">
              <div class="font-medium"><?= e($r['nama']) ?></div>
              <div class="text-xs text-slate-500 whitespace-pre-line"><?= e($r['deskripsi']) ?></div>
            </td>
            <td class="px-3 py-2 whitespace-nowrap"><?= e($r['tipe_penilaian']) ?></td>
            <td class="px-3 py-2">
              <?php if ((int)$r['allow_link'] === 1): ?>
                <form method="post" action="<?= e(base_url('/siswa/tugas/simpan')) ?>" class="flex gap-2">
                  <input type="hidden" name="tugas_id" value="<?= (int)$r['id'] ?>" />
                  <input name="link_proyek" value="<?= e($r['link_proyek'] ?? '') ?>" class="w-80 max-w-full border rounded-lg px-2 py-1.5" placeholder="https://..." />
                  <button class="px-3 py-1.5 rounded-lg bg-slate-900 text-white hover:bg-slate-800">Simpan</button>
                </form>
              <?php else: ?>
                <span class="text-slate-500 text-xs">Tidak tersedia</span>
              <?php endif; ?>
            </td>
            <td class="px-3 py-2">
              <?php if ((int)$r['allow_link'] === 1): ?>
                <form method="post" action="<?= e(base_url('/siswa/tugas/hapus')) ?>">
                  <input type="hidden" name="tugas_id" value="<?= (int)$r['id'] ?>" />
                  <button class="px-3 py-1.5 rounded-lg bg-rose-600 text-white hover:bg-rose-700">Hapus</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?>
          <tr><td colspan="5" class="px-3 py-6 text-center text-slate-600">Belum ada tugas.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

