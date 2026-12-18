
<?php
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

// Membuat spreadsheet baru
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

$sheet->setTitle('Laporan Stock');

// Judul laporan
$sheet->setCellValue('A1', 'ORIGINAL PLAVON PVC');
$sheet->setCellValue('A2', 'LAPORAN STOK BAHAN BAKU');

// Header tabel
$headers = [
    'No',
    'Nama Bahan',
    'Stok Awal',
    'Barang Masuk',
    'Penggunaan',
    'Sisa Stok',
    'Satuan',
    'Tanggal'
];

$sheet->fromArray($headers, NULL, 'A4');

// Contoh data sementara
$data = [
    [1, 'Resin PVC', 1000, 200, 150, 1050, 'Kg', date('Y-m-d')],
    [2, 'Kalsium', 500, 100, 50, 550, 'Kg', date('Y-m-d')],
    [3, 'Pewarna', 100, 50, 20, 130, 'Kg', date('Y-m-d')]
];

$sheet->fromArray($data, NULL, 'A5');

// Menghitung sisa stok otomatis
foreach (range(5, 7) as $row) {
    $sheet->setCellValue(
        'F' . $row,
        '=C' . $row . '+D' . $row . '-E' . $row
    );
}

// Format judul
$sheet->mergeCells('A1:H1');
$sheet->mergeCells('A2:H2');

$sheet->getStyle('A1:H2')->getAlignment()
    ->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->getStyle('A1:H2')->getFont()
    ->setBold(true);

// Format header
$sheet->getStyle('A4:H4')->getFont()->setBold(true);
$sheet->getStyle('A4:H4')->getFill()
    ->setFillType(Fill::FILL_SOLID)
    ->getStartColor()->setARGB('FF4472C4');

$sheet->getStyle('A4:H4')->getFont()
    ->getColor()->setARGB('FFFFFFFF');

// Lebar kolom otomatis
foreach (range('A', 'H') as $column) {
    $sheet->getColumnDimension($column)->setAutoSize(true);
}

// Download Excel
$filename = 'Laporan_Stock_Original_Plavon_PVC.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
