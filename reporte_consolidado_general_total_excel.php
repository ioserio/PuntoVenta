<?php
// reporte_consolidado_general_total_excel.php
// Exporta a Excel el consolidado total (suma de todos los camiones seleccionados por fecha)

ini_set('display_errors', '0');
ini_set('zlib.output_compression', '0');
if (ob_get_level() === 0) { ob_start(); }

require 'vendor/autoload.php';
require 'conexion.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
// No Border styling needed

$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
$camiones = isset($_GET['camiones']) ? $_GET['camiones'] : '';
if (empty($fecha) || empty($camiones)) {
    die('Debe seleccionar una fecha y al menos un camión.');
}
$camion_ids = array_filter(array_map('intval', explode(',', $camiones)));
if (empty($camion_ids)) {
    die('No se seleccionaron camiones válidos.');
}

// Construir placeholders dinámicos para IN (...)
$placeholders = implode(',', array_fill(0, count($camion_ids), '?'));
$types = str_repeat('i', count($camion_ids));

$sql = "
    SELECT p.id AS codigo_producto, p.nombre AS descripcion, SUM(dp.cantidad) AS cantidad_total
    FROM consolidados cons
    JOIN comprobantes c ON c.consolidado_id = cons.id
    JOIN detalle_pedidos dp ON dp.pedido_id = c.pedido_id
    JOIN productos p ON p.id = dp.producto_id
    WHERE cons.fecha = ? AND cons.camion_id IN ($placeholders)
    GROUP BY p.id, p.nombre
    ORDER BY p.nombre ASC";

$stmt = $conn->prepare($sql);
$params = array_merge([$fecha], $camion_ids);
$stmt->bind_param('s' . $types, ...$params);
$stmt->execute();
$res = $stmt->get_result();

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Consolidado Total');

// Encabezados
$sheet->setCellValue('A1', 'Fecha');
$sheet->setCellValue('B1', 'Código Producto');
$sheet->setCellValue('C1', 'Descripción');
$sheet->setCellValue('D1', 'Cantidad Total');
$sheet->getStyle('A1:D1')->getFont()->setBold(true);
$sheet->getStyle('A1:D1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// Sin bordes en los encabezados

$row = 2;
while ($r = $res->fetch_assoc()) {
    $sheet->setCellValue('A' . $row, $fecha);
    $sheet->setCellValue('B' . $row, (int)$r['codigo_producto']);
    $sheet->setCellValue('C' . $row, $r['descripcion']);
    $sheet->setCellValue('D' . $row, (float)$r['cantidad_total']);
    $row++;
}

// Sin fila de TOTAL

// Ajustes de columnas
$sheet->getColumnDimension('A')->setWidth(14);
$sheet->getColumnDimension('B')->setWidth(16);
$sheet->getColumnDimension('C')->setWidth(60);
$sheet->getColumnDimension('D')->setWidth(16);
$sheet->getStyle('D2:D' . ($row-1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="consolidado_general_total.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$tmp = fopen('php://temp', 'r+');
$writer->save($tmp);
rewind($tmp);
$contents = stream_get_contents($tmp);
fclose($tmp);
while (ob_get_level() > 0) { @ob_end_clean(); }
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="consolidado_general_total.xlsx"');
header('Content-Length: ' . strlen($contents));
header('Cache-Control: max-age=0');
echo $contents;
exit;
