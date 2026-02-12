<?php
require __DIR__ . '/../_helpers.php';
/** @var array|null $authUser */
$authUser = $_SESSION['user'] ?? null;
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?= e(APP_NAME ?? 'Aplikasi') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
  <nav class="bg-white border-b">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
      <div class="font-semibold"><?= e(APP_NAME ?? 'Aplikasi') ?></div>
      <div class="flex items-center gap-3">
        <?php if ($authUser): ?>
          <div class="text-sm text-slate-600">
            Login sebagai <span class="font-medium"><?= e($authUser['role']) ?></span>
            <?php if (!empty($authUser['name'])): ?>· <?= e($authUser['name']) ?><?php endif; ?>
          </div>
          <form method="post" action="<?= e(base_url('/logout')) ?>">
            <button class="text-sm px-3 py-1.5 rounded bg-slate-900 text-white hover:bg-slate-800">Logout</button>
          </form>
        <?php else: ?>
          <a class="text-sm px-3 py-1.5 rounded bg-slate-900 text-white hover:bg-slate-800" href="<?= e(base_url('/login')) ?>">Login</a>
        <?php endif; ?>
      </div>
    </div>
  </nav>

  <main class="max-w-6xl mx-auto px-4 py-6">
    <?php if ($flash): ?>
      <?php
        $cls = $flash['type'] === 'success'
          ? 'bg-emerald-50 border-emerald-200 text-emerald-900'
          : 'bg-rose-50 border-rose-200 text-rose-900';
      ?>
      <div class="mb-4 border rounded px-4 py-3 <?= e($cls) ?>">
        <?= e($flash['message'] ?? '') ?>
      </div>
    <?php endif; ?>

    <?php require $contentView; ?>
  </main>
</body>
</html>

