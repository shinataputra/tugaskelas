<?php require __DIR__ . '/../_helpers.php'; ?>

<h1 class="text-xl font-semibold mb-1">Dashboard Guru</h1>
<p class="text-sm text-slate-600 mb-4">Kelola kelas, siswa, tugas, rekap, dan penilaian.</p>

<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
  <a class="bg-white border rounded-xl p-4 hover:bg-slate-50" href="<?= e(base_url('/guru/kelas')) ?>">
    <div class="font-semibold">Manajemen Kelas</div>
    <div class="text-sm text-slate-600">Tambah/edit/hapus kelas.</div>
  </a>
  <a class="bg-white border rounded-xl p-4 hover:bg-slate-50" href="<?= e(base_url('/guru/siswa')) ?>">
    <div class="font-semibold">Manajemen Siswa</div>
    <div class="text-sm text-slate-600">Tambah/edit/hapus siswa + akun login.</div>
  </a>
  <a class="bg-white border rounded-xl p-4 hover:bg-slate-50" href="<?= e(base_url('/guru/anggota-kelas')) ?>">
    <div class="font-semibold">Anggota Kelas</div>
    <div class="text-sm text-slate-600">Atur anggota per kelas.</div>
  </a>
  <a class="bg-white border rounded-xl p-4 hover:bg-slate-50" href="<?= e(base_url('/guru/tugas')) ?>">
    <div class="font-semibold">Manajemen Tugas</div>
    <div class="text-sm text-slate-600">Buat tugas per kelas.</div>
  </a>
  <a class="bg-white border rounded-xl p-4 hover:bg-slate-50" href="<?= e(base_url('/guru/tugas/view')) ?>">
    <div class="font-semibold">View Tugas per Kelas</div>
    <div class="text-sm text-slate-600">Input checklist/nilai + lihat link proyek.</div>
  </a>
  <a class="bg-white border rounded-xl p-4 hover:bg-slate-50" href="<?= e(base_url('/guru/rekap')) ?>">
    <div class="font-semibold">Rekap & Export</div>
    <div class="text-sm text-slate-600">Rekap nilai dan export Excel.</div>
  </a>
</div>

