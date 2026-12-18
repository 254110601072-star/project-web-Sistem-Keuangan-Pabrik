<?php
require_once __DIR__.'/helpers.php';
require_login();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    $date=$_POST['report_date'] ?? ''; $shift=$_POST['shift'] ?? ''; $operator=trim($_POST['operator'] ?? '');
    if (!$date || !in_array($shift,['Pagi','Malam','00-08','08-20','20-08'],true)) { flash('Tanggal dan shift wajib diisi.','error'); header('Location: index.php?page=stock'); exit; }
    $pdo->beginTransaction();
    try {
        $s=$pdo->prepare("INSERT INTO stock_reports(report_date,shift,operator,notes,created_by) VALUES(?,?,?,?,?)");
        $s->execute([$date,$shift,$operator,trim($_POST['notes']??''),user()['id']]); $rid=(int)$pdo->lastInsertId();
        $ins=$pdo->prepare("INSERT INTO stock_report_items(stock_report_id,material_id,opening_stock,usage_qty,incoming_qty,unit_price,closing_stock,purchase_value,notes) VALUES(?,?,?,?,?,?,?,?,?)");
        foreach($_POST['material_id'] ?? [] as $i=>$mid) {
            $opening=(float)($_POST['opening'][$i]??0); $usage=(float)($_POST['usage'][$i]??0); $incoming=(float)($_POST['incoming'][$i]??0); $price=(float)($_POST['price'][$i]??0);
            if($opening<0||$usage<0||$incoming<0||$price<0) throw new Exception('Nilai stok dan harga tidak boleh negatif.');
            $closing=$opening-$usage+$incoming;
            $ins->execute([$rid,(int)$mid,$opening,$usage,$incoming,$price,$closing,$incoming*$price,trim($_POST['item_notes'][$i]??'')]);
        }
        $pdo->commit(); flash('Laporan stok berhasil disimpan.'); header('Location: index.php?page=reports'); exit;
    } catch(Throwable $e) { $pdo->rollBack(); flash('Gagal menyimpan: '.$e->getMessage(),'error'); }
}
$materials=$pdo->query("SELECT id,name,unit FROM materials WHERE is_active=1 ORDER BY sort_order,name")->fetchAll();
?>
<div class="panel"><div class="panel-title"><div><h3>Form laporan stok bahan baku</h3><p class="muted">Stok akhir dihitung otomatis: stok awal − pemakaian + bahan masuk.</p></div><span class="pill">STOK</span></div>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<div class="form-grid three"><label>Tanggal laporan<input type="date" name="report_date" value="<?=date('Y-m-d')?>" required></label><label>Shift<select name="shift" required><option value="Pagi">Pagi</option><option value="Malam">Malam</option><option value="00-08">00:00–08:00</option><option value="08-20">08:00–20:00</option><option value="20-08">20:00–08:00</option></select></label><label>Nama petugas/operator<input name="operator" value="<?=e(user()['name'])?>" required></label></div>
<div class="table-wrap"><table class="input-table"><thead><tr><th>Bahan baku</th><th>Satuan</th><th>Stok awal</th><th>Pemakaian</th><th>Bahan masuk</th><th>Harga satuan (Rp)</th><th>Stok akhir</th></tr></thead><tbody>
<?php foreach($materials as $m): ?><tr><td><b><?=e($m['name'])?></b><input type="hidden" name="material_id[]" value="<?=$m['id']?>"></td><td><?=e($m['unit'])?></td>
<?php foreach(['opening','usage','incoming','price'] as $field): ?><td><input class="num" type="number" min="0" step="0.001" name="<?=$field?>[]" value="0" data-calc></td><?php endforeach; ?>
<td class="closing">0</td></tr><?php endforeach; ?>
</tbody></table></div>
<label class="block-label">Catatan laporan<textarea name="notes" rows="2" placeholder="Catatan tambahan..."></textarea></label>
<div class="actions"><button class="btn primary">Simpan laporan stok</button><a class="btn light" href="index.php?page=reports">Batal</a></div>
</form></div>
<script>
document.querySelectorAll('.input-table tbody tr').forEach(row=>{
 const nums=row.querySelectorAll('input[data-calc]');
 const update=()=>{const a=+(nums[0].value||0),b=+(nums[1].value||0),c=+(nums[2].value||0);row.querySelector('.closing').textContent=(a-b+c).toLocaleString('id-ID',{maximumFractionDigits:3});};
 nums.forEach(x=>x.addEventListener('input',update));
});
</script>
