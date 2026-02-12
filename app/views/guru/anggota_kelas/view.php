<?php require __DIR__ . '/../../_helpers.php'; ?>

<div class="flex items-center justify-between mb-4">
  <div>
    <h1 class="text-xl font-semibold">Anggota Kelas: <?= e($kelas['jenjang']) ?> <?= e($kelas['rombel']) ?></h1>
    <p class="text-sm text-slate-600">Tambah atau hapus anggota kelas.</p>
  </div>
  <a class="px-3 py-2 rounded-lg bg-white border hover:bg-slate-50 text-sm" href="<?= e(base_url('/guru/anggota-kelas')) ?>">Kembali</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
  <div class="bg-white border rounded-xl p-4">
    <div class="font-semibold mb-3">Tambah Anggota</div>
    <form method="post" action="<?= e(base_url('/guru/anggota-kelas/tambah')) ?>" class="flex gap-2">
      <input type="hidden" name="kelas_id" value="<?= (int)$kelas['id'] ?>" />
      <select name="siswa_id" class="flex-1 border rounded-lg px-3 py-2">
        <?php foreach ($nonMembers as $s): ?>
          <option value="<?= (int)$s['id'] ?>"><?= e($s['nama']) ?> (<?= e($s['nisn']) ?>)</option>
        <?php endforeach; ?>
        <?php if (!$nonMembers): ?>
          <option value="0">Semua siswa sudah menjadi anggota</option>
        <?php endif; ?>
      </select>
      <button class="px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800" <?= $nonMembers ? '' : 'disabled' ?>>Tambah</button>
    </form>
  </div>

  <div class="bg-white border rounded-xl overflow-hidden">
    <div class="px-4 py-3 border-b font-semibold">Daftar Anggota (<?= count($members) ?>)</div>
    <div class="overflow-x-auto">
      <table class="min-w-full text-sm">
        <thead class="bg-slate-100">
          <tr>
            <th class="text-left px-3 py-2">NISN</th>
            <th class="text-left px-3 py-2">Nama</th>
            <th class="text-left px-3 py-2">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          <?php foreach ($members as $m): ?>
            <tr>
              <td class="px-3 py-2 font-mono"><?= e($m['nisn']) ?></td>
              <td class="px-3 py-2"><?= e($m['nama']) ?></td>
              <td class="px-3 py-2">
                <form method="post" action="<?= e(base_url('/guru/anggota-kelas/hapus')) ?>">
                  <input type="hidden" name="kelas_id" value="<?= (int)$kelas['id'] ?>" />
                  <input type="hidden" name="siswa_id" value="<?= (int)$m['id'] ?>" />
                  <button class="px-3 py-1.5 rounded bg-rose-600 text-white hover:bg-rose-700">Hapus</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$members): ?>
            <tr><td colspan="3" class="px-3 py-6 text-center text-slate-600">Belum ada anggota.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

