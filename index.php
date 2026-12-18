<?php
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/auth.php';
$page = $_GET['page'] ?? (user() ? 'dashboard' : 'login');
$allowed = ['login','dashboard','stock','production','reports','users','laba_rugi'];
if (!in_array($page, $allowed, true)) $page = 'dashboard';
if ($page !== 'login') require_login();
if (in_array($page, ['users','laba_rugi'], true)) require_admin();

function navlink($p,$label,$icon=''): void {
    $active = (($_GET['page'] ?? 'dashboard') === $p) ? 'active' : '';
    echo '<a class="'.$active.'" href="index.php?page='.$p.'"><span>'.e($icon).'</span>'.e($label).'</a>';
}
?>
<!doctype html><html lang="id"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Original Plavon PVC</title><link rel="stylesheet" href="/original_plavon_pvc/assets/style.css?v=blue20261218">
</head><body>
<?php if ($page === 'login'): ?>
<div class="login-wrap"><div class="login-card">
<div class="brand-mark">OP</div><p class="eyebrow">SISTEM INFORMASI PABRIK</p>
<h1>Original Plavon PVC</h1><p class="muted">Silakan masuk untuk mengelola laporan pabrik.</p>
<?php show_flash(); ?>
<form method="post" action="auth.php" class="stack">
<input type="hidden" name="action" value="login"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<label>Username<input name="username" required autocomplete="username"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn primary full">Masuk ke Dashboard</button>
</form><p class="tiny muted">Akses awal tersedia pada README.md. Ganti password setelah login.</p>
</div></div>
<?php else: ?>
<div class="app">
<aside class="sidebar"><div class="brand"><div class="brand-mark small">OP</div><div><b>ORIGINAL</b><small>PLAVON PVC</small></div></div>
<div class="nav-label">MENU UTAMA</div>
<?php navlink('dashboard','Dashboard','⌂'); navlink('stock','Laporan Stok','▦'); navlink('production','Laporan Produksi','▤'); navlink('reports','Data Laporan','▣'); ?>
<?php if (user()['role']==='admin'): ?>
<div class="nav-label">KEUANGAN & ADMIN</div>
<?php
navlink('laba_rugi','Laporan Laba Rugi','▤');
navlink('users','Kelola Pengguna','♙');
endif;
?>
<div class="side-bottom"><div class="user-mini"><div class="avatar"><?=e(strtoupper(substr(user()['name'],0,1)))?></div><div><b><?=e(user()['name'])?></b><small><?=e(ucfirst(user()['role']))?></small></div></div><a href="auth.php?action=logout" class="logout">↪ Keluar</a></div>
</aside>
<main class="main"><header class="topbar"><div><span class="eyebrow">WORKSPACE / <?=e(strtoupper($page))?></span><h2><?=['dashboard'=>'Dashboard','stock'=>'Input Laporan Stok','production'=>'Input Laporan Produksi','reports'=>'Data Laporan','users'=>'Kelola Pengguna'][$page]?></h2></div><div class="top-user"><?=e(user()['name'])?> <span class="role"><?=e(user()['role'])?></span></div></header>
<?php show_flash(); ?>
<?php include __DIR__ . "/{$page}.php"; ?>
<footer>© <?=date('Y')?> Original Plavon PVC · Sistem Informasi Internal</footer>
</main></div>
<?php endif; ?>
</body></html>
