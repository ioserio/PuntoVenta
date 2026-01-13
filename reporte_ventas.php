<?php
// reporte_ventas.php
// Requiere: conexion.php y PhpSpreadsheet

ini_set('display_errors', '0');
ini_set('zlib.output_compression', '0');
if (ob_get_level() === 0) { ob_start(); }

// Incluir dependencias
require 'vendor/autoload.php';
require 'conexion.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

// Obtener fechas desde GET
$fecha_inicio = isset($_GET['inicio']) ? $_GET['inicio'] : '';
$fecha_fin    = isset($_GET['fin']) ? $_GET['fin'] : '';

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Encabezados
$headers = ['Fecha', 'Código Cliente', 'Nombre Cliente', 'Tipo', 'Número Comprobante', 'Total'];
foreach ($headers as $col => $header) {
    $colLetter = Coordinate::stringFromColumnIndex($col + 1);
    $sheet->setCellValue($colLetter . '1', $header);
}

// Solo ejecutar si se reciben fechas válidas
if (!empty($fecha_inicio) && !empty($fecha_fin)) {
    $sql = "
        SELECT 
            v.fecha, 
            cli.codigo AS codigo_cliente, 
            cli.nombres AS nombre_cliente, 
            v.tipo, 
            CONCAT(v.serie, '-', LPAD(v.numero, 8, '0')) AS numero_comprobante, 
            v.total
        FROM comprobantes v
        JOIN clientes cli ON v.cliente_id = cli.id
        WHERE DATE(v.fecha) BETWEEN ? AND ?
        ORDER BY v.fecha DESC, v.id DESC
    ";

    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param('ss', $fecha_inicio, $fecha_fin);
        $stmt->execute();
        $res = $stmt->get_result();

        $rowNum = 2;
        while ($row = $res->fetch_assoc()) {
            // Formatear tipo de comprobante
            $tipo = match ($row['tipo']) {
                'boleta'  => 'BV',
                'factura' => 'FV',
                default   => strtoupper($row['tipo'])
            };

            $sheet->setCellValue('A' . $rowNum, $row['fecha']);
            $sheet->setCellValue('B' . $rowNum, $row['codigo_cliente']);
            $sheet->setCellValue('C' . $rowNum, $row['nombre_cliente']);
            $sheet->setCellValue('D' . $rowNum, $tipo);
            $sheet->setCellValue('E' . $rowNum, $row['numero_comprobante']);
            $sheet->setCellValue('F' . $rowNum, (float)$row['total']);
            $rowNum++;
        }
        $stmt->close();
    } else {
        die("Error al preparar la consulta.");
    }
} else {
    die("Debe especificar parámetros 'inicio' y 'fin' en el enlace.");
}

// Enviar el archivo al navegador con buffering en memoria
$writer = new Xlsx($spreadsheet);
$tmp = fopen('php://temp', 'r+');
$writer->save($tmp);
rewind($tmp);
$contents = stream_get_contents($tmp);
fclose($tmp);
while (ob_get_level() > 0) { @ob_end_clean(); }
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="reporte_ventas.xlsx"');
header('Content-Length: ' . strlen($contents));
header('Cache-Control: max-age=0');
echo $contents;
exit;

