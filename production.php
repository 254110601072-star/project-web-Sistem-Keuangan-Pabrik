<?php
require_once __DIR__.'/helpers.php';
require_login();
$types=['3 M','4 M','5 M','6 M','7 M','7,1 M','7,5 M','AUTO 3 M','AUTO 4 M','AUTO 5 M','AUTO 6 M','LS','LSB','LP','LPB','LP 5M','LPG','LT','LTB','LH','LHB','LU','LUB','Laminet 3M','Laminet 4M','Laminet 6M'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();
 try{
  $pdo->beginTransaction();
  $stmt=$pdo->prepare("INSERT INTO production_reports(report_date,shift,operator,production_sheets,total_cartons,total_meter,total_bs,sf_roll,tape_pcs,list_roll,carton_used,attendance_notes,notes,created_by) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
  $stmt->execute([$_POST['report_date'],$_POST['shift'],trim($_POST['operator']), (int)$_POST['production_sheets'],(int)$_POST['total_cartons'],(float)$_POST['total_meter'],(float)$_POST['total_bs'],(float)$_POST['sf_roll'],(int)$_POST['tape_pcs'],(int)$_POST['list_roll'],(int)$_POST['carton_used'],trim($_POST['attendance_notes']),trim($_POST['notes']),user()['id']]);
  $rid=(int)$pdo->lastInsertId();
  $detail=$pdo->prepare("INSERT INTO production_details(production_report_id,product_type,carton_qty,qty_per_carton,total_meter,hpp_per_meter,value_total) VALUES(?,?,?,?,?,?,?)");
  foreach($_POST['type']??[] as $i=>$type){$cart=(int)($_POST['carton_qty'][$i]??0);$qty=(float)($_POST['qty_per_carton'][$i]??0);$meter=$cart*$qty;$hpp=(float)($_POST['hpp'][$i]??0);if($cart>0)$detail->execute([$rid,$type,$cart,$qty,$meter,$hpp,$meter*$hpp]);}
  $pdo->commit();flash('Laporan produksi berhasil disimpan.');header('Location: index.php?page=reports');exit;
 }catch(Throwable $e){$pdo->rollBack();flash('Gagal menyimpan: '.$e->getMessage(),'error');}
}
?>
<div class="panel"><div class="panel-title"><div><h3>Form laporan produksi</h3><p class="muted">Isi ringkasan produksi dan rincian tipe produk yang dihasilkan.</p></div><span class="pill">PRODUKSI</span></div>
<form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
<div class="form-grid three"><label>Tanggal<input type="date" name="report_date" value="<?=date('Y-m-d')?>" required></label><label>Shift<select name="shift"><option>B</option><option>A - Malam</option><option>Pagi</option><option>Malam</option></select></label><label>Operator<input name="operator" value="<?=e(user()['name'])?>" required></label></div>
<h4>Ringkasan hasil produksi</h4><div class="form-grid four">
<label>Produksi (lembar)<input type="number" name="production_sheets" min="0" value="0"></label><label>Total karton<input type="number" name="total_cartons" min="0" value="0"></label><label>Total meter<input type="number" name="total_meter" min="0" step=".01" value="0"></label><label>Total BS<input type="number" name="total_bs" min="0" step=".01" value="0"></label>
<label>SF (roll)<input type="number" name="sf_roll" min="0" step=".01" value="0"></label><label>Lakban (pcs)<input type="number" name="tape_pcs" min="0" value="0"></label><label>List (roll)<input type="number" name="list_roll" min="0" value="0"></label><label>Karton/dus dipakai<input type="number" name="carton_used" min="0" value="0"></label>
</div>
<h4>Rincian tipe produk</h4><p class="muted tiny">Isi jumlah karton, QTY per karton, dan HPP per meter. Total meter dan nilai dihitung otomatis saat disimpan.</p>
<div class="table-wrap"><table class="input-table"><thead><tr><th>Tipe</th><th>Jumlah karton</th><th>QTY</th><th>HPP bahan baku +</th></tr></thead><tbody>
<?php foreach($types as $t): ?><tr><td><b><?=e($t)?></b><input type="hidden" name="type[]" value="<?=e($t)?>"></td><td><input class="num" type="number" min="0" name="carton_qty[]" value="0"></td><td><input class="num" type="number" min="0" step=".5" name="qty_per_carton[]" value="0"></td><td><input class="num" type="number" min="0" step=".01" name="hpp[]" value="0"></td></tr><?php endforeach; ?>
</tbody></table></div>
<div class="form-grid two"><label>Keterangan izin/sakit<textarea name="attendance_notes" rows="2"></textarea></label><label>Catatan produksi<textarea name="notes" rows="2"></textarea></label></div>
<div class="actions"><button class="btn primary">Simpan laporan produksi</button><a class="btn light" href="index.php?page=reports">Batal</a></div></form></div>
