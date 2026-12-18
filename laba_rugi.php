<?php
require_once __DIR__.'/helpers.php';
require_admin();

$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $from) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $to) || $from > $to) {
    $from = date('Y-m-01'); $to = date('Y-m-d');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $date = $_POST['transaction_date'] ?? '';
    $type = $_POST['transaction_type'] ?? '';
    $category = $_POST['category'] ?? '';
    $description = trim($_POST['description'] ?? '');
    $amount = filter_var($_POST['amount'] ?? null, FILTER_VALIDATE_FLOAT);
    $allowed = [
        'income' => ['Penjualan','Pendapatan Lain'],
        'expense' => ['Biaya Produksi','Biaya Operasional']
    ];
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) || !isset($allowed[$type]) || !in_array($category, $allowed[$type], true) || $description === '' || $amount === false || $amount <= 0) {
        flash('Periksa kembali tanggal, jenis, kategori, keterangan, dan nominal transaksi.','error');
    } else {
        $stmt = $pdo->prepare("INSERT INTO financial_transactions(transaction_date,transaction_type,category,description,amount,created_by) VALUES(?,?,?,?,?,?)");
        $stmt->execute([$date,$type,$category,$description,$amount,user()['id']]);
        flash('Transaksi keuangan berhasil disimpan.');
    }
    header('Location: index.php?page=laba_rugi&from='.urlencode($from).'&to='.urlencode($to)); exit;
}
$sum = $pdo->prepare("SELECT
 COALESCE(SUM(CASE WHEN transaction_type='income' THEN amount ELSE 0 END),0) income,
 COALESCE(SUM(CASE WHEN category='Biaya Produksi' THEN amount ELSE 0 END),0) production_cost,
 COALESCE(SUM(CASE WHEN category='Biaya Operasional' THEN amount ELSE 0 END),0) operational_cost
 FROM financial_transactions WHERE transaction_date BETWEEN ? AND ?");
$sum->execute([$from,$to]); $totals=$sum->fetch();
$gross=(float)$totals['income']-(float)$totals['production_cost'];
$net=$gross-(float)$totals['operational_cost'];
$list=$pdo->prepare("SELECT t.*,u.name creator FROM financial_transactions t JOIN users u ON u.id=t.created_by WHERE t.transaction_date BETWEEN ? AND ? ORDER BY t.transaction_date DESC,t.id DESC");
$list->execute([$from,$to]); $rows=$list->fetchAll();
?>
<div class="panel">
 <div class="panel-title"><div><h3>Filter periode laporan</h3><p class="muted">Pilih rentang tanggal untuk melihat ringkasan keuangan.</p></div><span class="pill">ADMIN</span></div>
 <form method="get" class="form-grid three"><input type="hidden" name="page" value="laba_rugi"><label>Dari tanggal<input type="date" name="from" value="<?=e($from)?>" required></label><label>Sampai tanggal<input type="date" name="to" value="<?=e($to)?>" required></label><div style="display:flex;align-items:end;gap:8px"><button class="btn primary">Tampilkan</button><a class="btn excel" href="export.php?type=profit_loss&amp;from=<?=e($from)?>&amp;to=<?=e($to)?>">Ekspor Excel</a></div></form>
</div>
<div class="stats">
 <div class="stat"><span>Total pendapatan</span><strong><?=rupiah($totals['income'])?></strong><small>Penjualan + pendapatan lain</small></div>
 <div class="stat"><span>Biaya produksi</span><strong><?=rupiah($totals['production_cost'])?></strong><small>Biaya yang terkait produksi</small></div>
 <div class="stat"><span>Laba kotor</span><strong><?=rupiah($gross)?></strong><small>Pendapatan dikurangi biaya produksi</small></div>
 <div class="stat"><span>Laba / rugi bersih</span><strong style="color:<?=$net>=0?'#176b54':'#b33b32'?>"><?=rupiah($net)?></strong><small>Setelah biaya operasional</small></div>
</div>
<div class="panel">
 <div class="panel-title"><div><h3>Tambah transaksi keuangan</h3><p class="muted">Catat penjualan atau pengeluaran agar laporan dapat dihitung.</p></div></div>
 <form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>">
  <div class="form-grid three">
   <label>Tanggal transaksi<input type="date" name="transaction_date" value="<?=date('Y-m-d')?>" required></label>
   <label>Jenis transaksi<select name="transaction_type" id="transaction_type"><option value="income">Pendapatan</option><option value="expense">Pengeluaran</option></select></label>
   <label>Kategori<select name="category" id="category"><option value="Penjualan">Penjualan</option><option value="Pendapatan Lain">Pendapatan Lain</option></select></label>
  </div>
  <div class="form-grid two"><label>Keterangan<input name="description" maxlength="255" placeholder="Contoh: Penjualan produk PVC" required></label><label>Nominal (Rp)<input type="number" name="amount" min="1" step="0.01" placeholder="Masukkan nominal" required></label></div>
  <div class="actions"><button class="btn primary">Simpan transaksi</button></div>
 </form>
</div>
<div class="panel">
 <div class="panel-title"><div><h3>Rincian transaksi</h3><p class="muted"><?=count($rows)?> transaksi pada periode <?=e($from)?> sampai <?=e($to)?></p></div></div>
 <div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Jenis</th><th>Kategori</th><th>Keterangan</th><th>Nominal</th><th>Dicatat oleh</th></tr></thead><tbody>
 <?php foreach($rows as $r): ?><tr><td><?=e($r['transaction_date'])?></td><td><?= $r['transaction_type']==='income'?'Pendapatan':'Pengeluaran' ?></td><td><?=e($r['category'])?></td><td><?=e($r['description'])?></td><td><?=rupiah($r['amount'])?></td><td><?=e($r['creator'])?></td></tr><?php endforeach; ?>
 <?php if(!$rows): ?><tr><td colspan="6" class="empty">Belum ada transaksi pada periode ini. Tambahkan transaksi untuk mulai menghitung laba rugi.</td></tr><?php endif; ?>
 </tbody></table></div>
 <p class="muted tiny" style="margin-top:12px">Catatan: laporan dihitung dari transaksi yang dimasukkan pada modul ini. Data stok dan produksi yang sudah ada tidak otomatis dianggap sebagai penjualan atau biaya aktual.</p>
</div>
<script>
const typeSelect=document.getElementById('transaction_type'), categorySelect=document.getElementById('category');
function syncCategories(){const income=typeSelect.value==='income';categorySelect.innerHTML=income?'<option value="Penjualan">Penjualan</option><option value="Pendapatan Lain">Pendapatan Lain</option>':'<option value="Biaya Produksi">Biaya Produksi</option><option value="Biaya Operasional">Biaya Operasional</option>';}
typeSelect.addEventListener('change',syncCategories);
</script>
