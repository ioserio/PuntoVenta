<?php
// reporte_consolidado_general_excel.php
// Exporta a Excel: Código | Descripción | Cantidad, agrupado por camión y fecha

// Evitar salidas previas que rompan la descarga en hostings gratuitos
ini_set('display_errors', '0');
ini_set('zlib.output_compression', '0');
if (ob_get_level() === 0) { ob_start(); }

require 'vendor/autoload.php';
require 'conexion.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
$camiones = isset($_GET['camiones']) ? $_GET['camiones'] : '';
if (empty($fecha) || empty($camiones)) {
    die('Debe seleccionar una fecha y al menos un camión.');
}
$camion_ids = array_filter(array_map('intval', explode(',', $camiones)));
if (empty($camion_ids)) {
    die('No se seleccionaron camiones válidos.');
}

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Consolidado General');

// Encabezado único
$sheet->setCellValue('A1', 'Fecha');
$sheet->setCellValue('B1', 'Camión');
$sheet->setCellValue('C1', 'Código Producto');
$sheet->setCellValue('D1', 'Descripción');
$sheet->setCellValue('E1', 'Cantidad');
$sheet->getStyle('A1:E1')->getFont()->setBold(true);
$sheet->getStyle('A1:E1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
// Sin bordes en los encabezados

$row = 2;

foreach ($camion_ids as $camion_id) {
    // Info camión
    $stmtCam = $conn->prepare('SELECT codigo_camion FROM camiones WHERE id = ?');
    $stmtCam->bind_param('i', $camion_id);
    $stmtCam->execute();
    $cam = $stmtCam->get_result()->fetch_assoc();
    if (!$cam) { continue; }

    // Datos por producto
    $sql = "
        SELECT p.id AS codigo_producto, p.nombre AS descripcion, SUM(dp.cantidad) AS cantidad_total
        FROM consolidados cons
        JOIN comprobantes c ON c.consolidado_id = cons.id
        JOIN detalle_pedidos dp ON dp.pedido_id = c.pedido_id
        JOIN productos p ON p.id = dp.producto_id
        WHERE cons.camion_id = ? AND cons.fecha = ?
        GROUP BY p.id, p.nombre
        ORDER BY p.nombre ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('is', $camion_id, $fecha);
    $stmt->execute();
    $res = $stmt->get_result();

    while ($r = $res->fetch_assoc()) {
    $sheet->setCellValue('A' . $row, $fecha);
    $sheet->setCellValue('B' . $row, (string)$cam['codigo_camion']);
        $sheet->setCellValue('C' . $row, (int)$r['codigo_producto']);
        $sheet->setCellValue('D' . $row, $r['descripcion']);
        $sheet->setCellValue('E' . $row, (float)$r['cantidad_total']);
        $row++;
    }
}

// Ajustes de columnas
$sheet->getColumnDimension('A')->setAutoSize(true);
$sheet->getColumnDimension('B')->setAutoSize(true);
$sheet->getColumnDimension('C')->setWidth(14);
$sheet->getColumnDimension('D')->setWidth(60);
$sheet->getColumnDimension('E')->setWidth(12);
$sheet->getStyle('E2:E' . ($row-1))->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="consolidado_general_datos.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$tmp = fopen('php://temp', 'r+');
$writer->save($tmp);
rewind($tmp);
$contents = stream_get_contents($tmp);
fclose($tmp);
// Limpiar buffers y emitir headers + contenido
while (ob_get_level() > 0) { @ob_end_clean(); }
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="consolidado_general_datos.xlsx"');
header('Content-Length: ' . strlen($contents));
header('Cache-Control: max-age=0');
echo $contents;
exit;
