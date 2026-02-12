<?php require __DIR__ . '/../../_helpers.php'; ?>

<div class="flex items-center justify-between mb-4">
  <div>
    <h1 class="text-xl font-semibold">Manajemen Siswa</h1>
    <p class="text-sm text-slate-600">Tambah/edit/hapus siswa. Login siswa menggunakan NISN (password default: siswa123).</p>
  </div>
  <a class="px-3 py-2 rounded-lg bg-white border hover:bg-slate-50 text-sm" href="<?= e(base_url('/guru/dashboard')) ?>">Kembali</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
  <div class="bg-white border rounded-xl p-4">
    <div class="font-semibold mb-3">Tambah Siswa</div>
    <form method="post" action="<?= e(base_url('/guru/siswa/tambah')) ?>" class="space-y-3">
      <div>
        <label class="block text-sm font-medium mb-1">NISN</label>
        <input name="nisn" class="w-full border rounded-lg px-3 py-2" placeholder="contoh: 1234567890" />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Nama</label>
        <input name="nama" class="w-full border rounded-lg px-3 py-2" placeholder="Nama siswa" />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Kelas (opsional)</label>
        <select name="kelas_id" class="w-full border rounded-lg px-3 py-2">
          <option value="0">- pilih kelas -</option>
          <?php foreach ($kelas as $k): ?>
            <option value="<?= (int)$k['id'] ?>"><?= e($k['jenjang']) ?> <?= e($k['rombel']) ?></option>
          <?php endforeach; ?>
        </select>
        <div class="text-xs text-slate-500 mt-1">Keanggotaan kelas bisa diatur detail di menu Anggota Kelas.</div>
      </div>
      <button class="w-full px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800">Simpan</button>
    </form>
  </div>

  <div class="md:col-span-2 bg-white border rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-slate-100">
          <tr>
            <th class="text-left px-3 py-2">NISN</th>
            <th class="text-left px-3 py-2">Nama</th>
            <th class="text-left px-3 py-2">Kelas</th>
            <th class="text-left px-3 py-2">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          <?php foreach ($rows as $r): ?>
            <tr>
              <td class="px-3 py-2 font-mono"><?= e($r['nisn']) ?></td>
              <td class="px-3 py-2"><?= e($r['nama']) ?></td>
              <td class="px-3 py-2 text-slate-700"><?= e($r['kelas_list'] ?? '-') ?></td>
              <td class="px-3 py-2">
                <div class="flex flex-wrap gap-2">
                  <form method="post" action="<?= e(base_url('/guru/siswa/edit')) ?>" class="flex items-center gap-2">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                    <input name="nisn" value="<?= e($r['nisn']) ?>" class="border rounded px-2 py-1 w-32 font-mono" />
                    <input name="nama" value="<?= e($r['nama']) ?>" class="border rounded px-2 py-1 w-52" />
                    <button class="px-3 py-1.5 rounded bg-emerald-600 text-white hover:bg-emerald-700">Update</button>
                  </form>
                  <form method="post" action="<?= e(base_url('/guru/siswa/hapus')) ?>">
                    <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                    <button class="px-3 py-1.5 rounded bg-rose-600 text-white hover:bg-rose-700">Hapus</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$rows): ?>
            <tr><td colspan="4" class="px-3 py-6 text-center text-slate-600">Belum ada siswa.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

