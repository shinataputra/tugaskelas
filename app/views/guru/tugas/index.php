<?php require __DIR__ . '/../../_helpers.php'; ?>

<div class="flex items-center justify-between mb-4">
  <div>
    <h1 class="text-xl font-semibold">Manajemen Tugas</h1>
    <p class="text-sm text-slate-600">Tambah/edit/hapus tugas per kelas.</p>
  </div>
  <a class="px-3 py-2 rounded-lg bg-white border hover:bg-slate-50 text-sm" href="<?= e(base_url('/guru/dashboard')) ?>">Kembali</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
  <div class="bg-white border rounded-xl p-4">
    <div class="font-semibold mb-3">Tambah Tugas</div>
    <form method="post" action="<?= e(base_url('/guru/tugas/tambah')) ?>" class="space-y-3">
      <div>
        <label class="block text-sm font-medium mb-1">Nama tugas</label>
        <input name="nama" class="w-full border rounded-lg px-3 py-2" />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea name="deskripsi" class="w-full border rounded-lg px-3 py-2" rows="3"></textarea>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Pilih kelas</label>
        <select name="kelas_id" class="w-full border rounded-lg px-3 py-2">
          <option value="">- pilih -</option>
          <?php foreach ($kelas as $k): ?>
            <option value="<?= (int)$k['id'] ?>"><?= e($k['jenjang']) ?> <?= e($k['rombel']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Tipe penilaian</label>
        <select name="tipe_penilaian" class="w-full border rounded-lg px-3 py-2">
          <option value="checklist">Checklist (centang selesai)</option>
          <option value="nilai">Input nilai (angka)</option>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Input link proyek</label>
        <select name="allow_link" class="w-full border rounded-lg px-3 py-2">
          <option value="0">Tidak</option>
          <option value="1">Ya</option>
        </select>
      </div>
      <button class="w-full px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800">Simpan</button>
    </form>
  </div>

  <div class="md:col-span-2 bg-white border rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-slate-100">
          <tr>
            <th class="text-left px-3 py-2">Kelas</th>
            <th class="text-left px-3 py-2">Nama</th>
            <th class="text-left px-3 py-2">Tipe</th>
            <th class="text-left px-3 py-2">Link?</th>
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
              <td class="px-3 py-2"><?= e($r['tipe_penilaian']) ?></td>
              <td class="px-3 py-2"><?= ((int)$r['allow_link'] === 1) ? 'Ya' : 'Tidak' ?></td>
              <td class="px-3 py-2">
                <div class="space-y-2">
                  <form method="post" action="<?= e(base_url('/guru/tugas/edit')) ?>" class="grid grid-cols-1 gap-2">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                    <select name="kelas_id" class="border rounded px-2 py-1">
                      <?php foreach ($kelas as $k): ?>
                        <option value="<?= (int)$k['id'] ?>" <?= ((int)$k['id'] === (int)$r['kelas_id']) ? 'selected' : '' ?>>
                          <?= e($k['jenjang']) ?> <?= e($k['rombel']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <input name="nama" value="<?= e($r['nama']) ?>" class="border rounded px-2 py-1" />
                    <textarea name="deskripsi" class="border rounded px-2 py-1" rows="2"><?= e($r['deskripsi']) ?></textarea>
                    <div class="flex gap-2">
                      <select name="tipe_penilaian" class="border rounded px-2 py-1">
                        <option value="checklist" <?= $r['tipe_penilaian'] === 'checklist' ? 'selected' : '' ?>>checklist</option>
                        <option value="nilai" <?= $r['tipe_penilaian'] === 'nilai' ? 'selected' : '' ?>>nilai</option>
                      </select>
                      <select name="allow_link" class="border rounded px-2 py-1">
                        <option value="0" <?= ((int)$r['allow_link'] === 0) ? 'selected' : '' ?>>link: tidak</option>
                        <option value="1" <?= ((int)$r['allow_link'] === 1) ? 'selected' : '' ?>>link: ya</option>
                      </select>
                    </div>
                    <button class="px-3 py-1.5 rounded bg-emerald-600 text-white hover:bg-emerald-700">Update</button>
                  </form>

                  <form method="post" action="<?= e(base_url('/guru/tugas/hapus')) ?>">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                    <button class="px-3 py-1.5 rounded bg-rose-600 text-white hover:bg-rose-700 w-full">Hapus</button>
                  </form>
                </div>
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
</div>

