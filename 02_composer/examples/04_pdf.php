<?php

/**
 * Пункт 4 ТЗ: Формирование PDF-документов на основе данных
 * Пакет: mpdf/mpdf
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Mpdf\Mpdf;

$mpdf = new Mpdf([
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font' => 'dejavusans', // Полная нативная поддержка кириллицы
]);

$html = '
<h1 style="color: #2b579a; text-align: center;">Счет на оплату № 2026-108</h1>
<p><strong>Покупатель:</strong> ООО "Инновационные решения"</p>
<p><strong>Дата выставления:</strong> 12 октября 2026 г.</p>
<table border="1" cellpadding="8" cellspacing="0" style="width: 100%; border-collapse: collapse;">
    <tr style="background-color: #f2f2f2;">
        <th>№</th>
        <th>Наименование товара / услуги</th>
        <th>Кол-во</th>
        <th>Цена (руб.)</th>
        <th>Сумма (руб.)</th>
    </tr>
    <tr>
        <td>1</td>
        <td>Лицензия на программное обеспечение</td>
        <td>1</td>
        <td>45 000.00</td>
        <td>45 000.00</td>
    </tr>
    <tr>
        <td>2</td>
        <td>Техническая поддержка (1 мес.)</td>
        <td>1</td>
        <td>15 000.00</td>
        <td>15 000.00</td>
    </tr>
    <tr>
        <td colspan="4" align="right"><strong>Всего к оплате:</strong></td>
        <td><strong>60 000.00</strong></td>
    </tr>
</table>
<p style="margin-top: 30px; font-size: 11px; color: #777;">Внимание: оплата данного счета означает согласие с условиями поставки.</p>
';

$mpdf->WriteHTML($html);
// $mpdf->Output(__DIR__ . '/invoice.pdf', 'F');
echo "Генератор PDF-документов mPDF успешно настроен.\n";
