<?php
require_once __DIR__.'/helpers.php';
require_login();
$admin=user()['role']==='admin';$uid=(int)user()['id'];
$stockSql="SELECT s.*,u.name creator FROM stock_reports s JOIN users u ON u.id=s.created_by".($admin?'':' WHERE s.created_by='.$uid)." ORDER BY s.report_date DESC,s.id DESC LIMIT 200";
$prodSql="SELECT p.*,u.name creator FROM production_reports p JOIN users u ON u.id=p.created_by".($admin?'':' WHERE p.created_by='.$uid)." ORDER BY p.report_date DESC,p.id DESC LIMIT 200";
$stocks=$pdo->query($stockSql)->fetchAll();$productions=$pdo->query($prodSql)->fetchAll();
?>
<div class="panel"><div class="panel-title"><div><h3>Laporan stok</h3><p class="muted"><?=count($stocks)?> laporan terbaru</p></div><a class="btn excel" href="export.php?type=stock">↓ Ekspor Excel</a></div>
<div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Shift</th><th>Petugas</th><th>Nilai pembelian</th><th>Dibuat</th></tr></thead><tbody>
<?php foreach($stocks as $r): ?><tr><td><?=e($r['report_date'])?></td><td><?=e($r['shift'])?></td><td><?=e($r['operator'])?></td><td><?=rupiah($pdo->query("SELECT COALESCE(SUM(purchase_value),0) FROM stock_report_items WHERE stock_report_id=".(int)$r['id'])->fetchColumn())?></td><td><?=e($r['creator'])?></td></tr><?php endforeach; ?>
<?php if(!$stocks): ?><tr><td colspan="5" class="empty">Belum ada laporan stok.</td></tr><?php endif; ?></tbody></table></div></div>
<div class="panel"><div class="panel-title"><div><h3>Laporan produksi</h3><p class="muted"><?=count($productions)?> laporan terbaru</p></div><a class="btn excel" href="export.php?type=production">↓ Ekspor Excel</a></div>
<div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Shift</th><th>Operator</th><th>Produksi (lembar)</th><th>Karton</th><th>Total meter</th><th>Dibuat</th></tr></thead><tbody>
<?php foreach($productions as $r): ?><tr><td><?=e($r['report_date'])?></td><td><?=e($r['shift'])?></td><td><?=e($r['operator'])?></td><td><?=number_format($r['production_sheets'])?></td><td><?=number_format($r['total_cartons'])?></td><td><?=number_format($r['total_meter'],2,',','.')?></td><td><?=e($r['creator'])?></td></tr><?php endforeach; ?>
<?php if(!$productions): ?><tr><td colspan="7" class="empty">Belum ada laporan produksi.</td></tr><?php endif; ?></tbody></table></div></div>
