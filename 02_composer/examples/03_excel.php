<?php

/**
 * Пункт 3 ТЗ: Формирование XLS/XLSX-отчетов на основе данных
 * Пакет: phpoffice/phpspreadsheet
 */

require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Отчет по продажам');

// Заголовки таблицы
$sheet->setCellValue('A1', 'ID Заказа');
$sheet->setCellValue('B1', 'Клиент');
$sheet->setCellValue('C1', 'Сумма (руб.)');
$sheet->setCellValue('D1', 'Дата');

// Стилизация шапки таблицы
$headerStyle = [
    'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
    'fill' => [
        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
        'startColor' => ['rgb' => '2B579A']
    ],
];
$sheet->getStyle('A1:D1')->applyFromArray($headerStyle);

// Наполнение строками данных
$rows = [
    [1001, 'Иван Иванов', 12500.00, '2026-10-10'],
    [1002, 'Анна Смирнова', 4300.50, '2026-10-11'],
    [1003, 'Петр Васильев', 8900.00, '2026-10-12'],
];

$rowNumber = 2;
foreach ($rows as $data) {
    $sheet->setCellValue("A{$rowNumber}", $data[0]);
    $sheet->setCellValue("B{$rowNumber}", $data[1]);
    $sheet->setCellValue("C{$rowNumber}", $data[2]);
    $sheet->setCellValue("D{$rowNumber}", $data[3]);
    $rowNumber++;
}

// Формула итоговой суммы
$sheet->setCellValue("B{$rowNumber}", 'ИТОГО:');
$sheet->setCellValue("C{$rowNumber}", "=SUM(C2:C" . ($rowNumber - 1) . ")");
$sheet->getStyle("B{$rowNumber}:C{$rowNumber}")->getFont()->setBold(true);

// Автоматическая ширина колонок
foreach (range('A', 'D') as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

$writer = new Xlsx($spreadsheet);
// $writer->save(__DIR__ . '/sales_report.xlsx');
echo "Генератор отчета PhpSpreadsheet успешно настроен.\n";
