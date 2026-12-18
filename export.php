<?php
require_once __DIR__.'/helpers.php';require_login();
$autoload=__DIR__.'/vendor/autoload.php';
if(!file_exists($autoload)){exit('PhpSpreadsheet belum terpasang. Jalankan composer install sesuai README.md.');}
require_once $autoload;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
$type=$_GET['type']??'stock';$admin=user()['role']==='admin';$uid=(int)user()['id'];
$book=new Spreadsheet();$sheet=$book->getActiveSheet();
$sheet->getStyle('A1:Z1')->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
$sheet->getStyle('A1:Z1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF173B35');
if($type==='production'){
 $sheet->setTitle('Laporan Produksi');$sheet->fromArray(['Tanggal','Shift','Operator','Produksi (Lembar)','Karton Produksi','Total Meter','Total BS','SF (Roll)','Lakban (pcs)','List (roll)','Karton/Dus Dipakai','Keterangan Ijin/Sakit','Catatan','Pembuat'],null,'A1');
 $sql="SELECT p.*,u.name creator FROM production_reports p JOIN users u ON u.id=p.created_by".($admin?'':' WHERE p.created_by='.$uid)." ORDER BY p.report_date,p.shift";
 foreach($pdo->query($sql) as $i=>$r)$sheet->fromArray([$r['report_date'],$r['shift'],$r['operator'],$r['production_sheets'],$r['total_cartons'],$r['total_meter'],$r['total_bs'],$r['sf_roll'],$r['tape_pcs'],$r['list_roll'],$r['carton_used'],$r['attendance_notes'],$r['notes'],$r['creator']],null,'A'.($i+2));
 // Sheet kedua mengikuti tabel tipe produk pada contoh laporan produksi.
 $detailSheet=$book->createSheet();$detailSheet->setTitle('Detail Tipe Produksi');
 $detailSheet->fromArray(['Tanggal','Shift','Tipe','Jumlah Karton','QTY per Karton','Total Meter','HPP Bahan Baku + (Rp/m)','Value (Rp)'],null,'A1');
 $detailSql="SELECT p.report_date,p.shift,d.* FROM production_details d JOIN production_reports p ON p.id=d.production_report_id".($admin?'':' WHERE p.created_by='.$uid)." ORDER BY p.report_date,p.shift,d.product_type";
 foreach($pdo->query($detailSql) as $i=>$r)$detailSheet->fromArray([$r['report_date'],$r['shift'],$r['product_type'],$r['carton_qty'],$r['qty_per_carton'],$r['total_meter'],$r['hpp_per_meter'],$r['value_total']],null,'A'.($i+2));
 $detailSheet->getStyle('A1:H1')->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
 $detailSheet->getStyle('A1:H1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB('FF173B35');
 foreach(range('A',$detailSheet->getHighestColumn()) as $col)$detailSheet->getColumnDimension($col)->setAutoSize(true);
 $detailSheet->freezePane('A2');$detailSheet->setAutoFilter($detailSheet->calculateWorksheetDimension());
}else{
 $sheet->setTitle('Laporan Stok');$sheet->fromArray(['Tanggal','Shift','Petugas','Bahan Baku','Satuan','Stok Awal','Pemakaian','Bahan Masuk','Stok Akhir','Harga Satuan (Rp)','Nilai Pembelian (Rp)','Catatan','Pembuat'],null,'A1');
 $sql="SELECT s.report_date,s.shift,s.operator,m.name material,m.unit,i.*,u.name creator FROM stock_report_items i JOIN stock_reports s ON s.id=i.stock_report_id JOIN materials m ON m.id=i.material_id JOIN users u ON u.id=s.created_by".($admin?'':' WHERE s.created_by='.$uid)." ORDER BY s.report_date,s.shift,m.sort_order";
 foreach($pdo->query($sql) as $i=>$r)$sheet->fromArray([$r['report_date'],$r['shift'],$r['operator'],$r['material'],$r['unit'],$r['opening_stock'],$r['usage_qty'],$r['incoming_qty'],$r['closing_stock'],$r['unit_price'],$r['purchase_value'],$r['notes'],$r['creator']],null,'A'.($i+2));
}
foreach(range('A',$sheet->getHighestColumn()) as $col)$sheet->getColumnDimension($col)->setAutoSize(true);
$sheet->freezePane('A2');$sheet->setAutoFilter($sheet->calculateWorksheetDimension());
$filename=($type==='production'?'Laporan_Produksi':'Laporan_Stok').'_'.date('Ymd_His').'.xlsx';
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');header('Content-Disposition: attachment; filename="'.$filename.'"');header('Cache-Control: max-age=0');
(new Xlsx($book))->save('php://output');exit;
