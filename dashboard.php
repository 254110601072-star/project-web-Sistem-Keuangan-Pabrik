<?php
require_once __DIR__.'/helpers.php';
require_login();
$uid = user()['id']; $admin = user()['role']==='admin';
$where = $admin ? '' : ' WHERE created_by='.(int)$uid;
$stockCount = (int)$pdo->query("SELECT COUNT(*) FROM stock_reports".$where)->fetchColumn();
$prodCount = (int)$pdo->query("SELECT COUNT(*) FROM production_reports".$where)->fetchColumn();
$materialsCount = (int)$pdo->query("SELECT COUNT(*) FROM materials WHERE is_active=1")->fetchColumn();
$usersCount = $admin ? (int)$pdo->query("SELECT COUNT(*) FROM users WHERE role='karyawan' AND is_active=1")->fetchColumn() : null;
?>
<div class="welcome"><div><p class="eyebrow">RINGKASAN OPERASIONAL</p><h1>Selamat datang, <?=e(user()['name'])?> 👋</h1><p class="muted">Pantau dan catat aktivitas stok bahan baku serta produksi pabrik.</p></div><div class="welcome-icon">🏭</div></div>
<div class="stats">
<div class="stat"><span>Laporan stok</span><strong><?=number_format($stockCount)?></strong><small>Total laporan tersimpan</small></div>
<div class="stat"><span>Laporan produksi</span><strong><?=number_format($prodCount)?></strong><small>Total laporan tersimpan</small></div>
<div class="stat"><span>Master bahan baku</span><strong><?=number_format($materialsCount)?></strong><small>Bahan aktif</small></div>
<?php if($admin): ?><div class="stat"><span>Karyawan aktif</span><strong><?=number_format($usersCount)?></strong><small>Akun terdaftar</small></div><?php endif; ?>
</div>
<div class="section-head"><div><h3>Akses cepat</h3><p class="muted">Pilih aktivitas yang ingin dibuat.</p></div></div>
<div class="quick-grid"><a class="quick-card" href="index.php?page=stock"><div class="quick-icon blue">▦</div><h3>Buat laporan stok</h3><p>Catat stok awal, pemakaian, dan bahan masuk.</p><b>Mulai input →</b></a>
<a class="quick-card" href="index.php?page=production"><div class="quick-icon orange">▤</div><h3>Buat laporan produksi</h3><p>Catat hasil produksi berdasarkan tanggal dan shift.</p><b>Mulai input →</b></a>
<a class="quick-card" href="index.php?page=reports"><div class="quick-icon green">▣</div><h3>Lihat data laporan</h3><p>Periksa riwayat dan unduh laporan Excel.</p><b>Buka laporan →</b></a></div>
