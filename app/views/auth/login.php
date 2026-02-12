<?php require __DIR__ . '/../_helpers.php'; ?>
<div class="max-w-md mx-auto">
  <div class="bg-white border rounded-xl p-6 shadow-sm">
    <h1 class="text-xl font-semibold mb-1">Login</h1>
    <p class="text-sm text-slate-600 mb-5">Masuk sebagai guru atau siswa.</p>

    <form method="post" action="<?= e(base_url('/login')) ?>" class="space-y-4">
      <div>
        <label class="block text-sm font-medium mb-1">Username</label>
        <input name="username" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-slate-200" placeholder="guru atau NISN" />
      </div>
      <div>
        <label class="block text-sm font-medium mb-1">Password</label>
        <input type="password" name="password" class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring focus:ring-slate-200" placeholder="guru123 / siswa123" />
      </div>
      <button class="w-full px-4 py-2 rounded-lg bg-slate-900 text-white hover:bg-slate-800">Masuk</button>
    </form>

    <div class="mt-5 text-xs text-slate-500">
      <div class="font-medium text-slate-700 mb-1">Akun default</div>
      <ul class="list-disc pl-4 space-y-1">
        <li>Guru: <span class="font-mono">guru</span> / <span class="font-mono">guru123</span></li>
        <li>Siswa: <span class="font-mono">NISN</span> / <span class="font-mono">siswa123</span></li>
      </ul>
    </div>
  </div>
</div>

