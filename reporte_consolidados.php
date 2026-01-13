<?php
// reporte_consolidados.php
// Requiere: conexion.php y PhpSpreadsheet

ini_set('display_errors', '0');
ini_set('zlib.output_compression', '0');
if (ob_get_level() === 0) { ob_start(); }

require 'vendor/autoload.php';
require 'conexion.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();


// Obtener fechas desde GET
$fecha_inicio = isset($_GET['inicio']) ? $_GET['inicio'] : '';
$fecha_fin    = isset($_GET['fin']) ? $_GET['fin'] : '';

// Obtener todos los camiones
$sql_camiones = "SELECT id, codigo_camion FROM camiones ORDER BY codigo_camion";
$res_camiones = $conn->query($sql_camiones);
$rowNum = 1;

while ($camion = $res_camiones->fetch_assoc()) {
    $sheet->setCellValue('A' . $rowNum, 'Camión: ' . $camion['codigo_camion']);
    $rowNum++;
    // Buscar consolidados de este camión
    $sql_consolidados = "SELECT id, fecha FROM consolidados WHERE camion_id = ? ORDER BY fecha DESC";
    $stmt_consolidados = $conn->prepare($sql_consolidados);
    $stmt_consolidados->bind_param('i', $camion['id']);
    $stmt_consolidados->execute();
    $res_consolidados = $stmt_consolidados->get_result();
    $hayDatos = false;
    while ($consolidado = $res_consolidados->fetch_assoc()) {
        $sheet->setCellValue('A' . $rowNum, 'Consolidado ID: ' . $consolidado['id'] . ' | Fecha: ' . $consolidado['fecha']);
        $rowNum++;
        // Encabezados
        $headers = ['Código Cliente', 'Nombre Cliente', 'Dirección Cliente', 'N° Comprobante', 'Monto Comprobante'];
        foreach ($headers as $col => $header) {
            $colLetter = Coordinate::stringFromColumnIndex($col + 1);
            $sheet->setCellValue($colLetter . $rowNum, $header);
        }
        $rowNum++;
        // Obtener comprobantes de este consolidado
        $sql = "SELECT cli.codigo, cli.nombres, cli.direccion, CONCAT(c.serie, '-', LPAD(c.numero, 8, '0')) AS numero_comprobante, c.total
                FROM comprobantes c
                JOIN clientes cli ON c.cliente_id = cli.id
                WHERE c.consolidado_id = ?";
        $params = [$consolidado['id']];
        $types = 'i';
        if (!empty($fecha_inicio) && !empty($fecha_fin)) {
            $sql .= " AND DATE(c.fecha) BETWEEN ? AND ?";
            $params[] = $fecha_inicio;
            $params[] = $fecha_fin;
            $types .= 'ss';
        }
        $sql .= " ORDER BY cli.nombres, c.numero";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $res = $stmt->get_result();
        $hayComprobantes = false;
        while ($row = $res->fetch_assoc()) {
            $sheet->setCellValue('A' . $rowNum, $row['codigo']);
            $sheet->setCellValue('B' . $rowNum, $row['nombres']);
            $sheet->setCellValue('C' . $rowNum, $row['direccion']);
            $sheet->setCellValue('D' . $rowNum, $row['numero_comprobante']);
            $sheet->setCellValue('E' . $rowNum, (float)$row['total']);
            $rowNum++;
            $hayComprobantes = true;
        }
        if (!$hayComprobantes) {
            $sheet->setCellValue('A' . $rowNum, 'Sin comprobantes para este consolidado.');
            $rowNum++;
        }
        $rowNum++; // Espacio entre consolidados
        $stmt->close();
        $hayDatos = true;
    }
    $stmt_consolidados->close();
    if (!$hayDatos) {
        $sheet->setCellValue('A' . $rowNum, 'Sin consolidados para este camión.');
        $rowNum++;
    }
    $rowNum++; // Espacio entre camiones
}

$writer = new Xlsx($spreadsheet);
$tmp = fopen('php://temp', 'r+');
$writer->save($tmp);
rewind($tmp);
$contents = stream_get_contents($tmp);
fclose($tmp);
while (ob_get_level() > 0) { @ob_end_clean(); }
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="reporte_consolidados.xlsx"');
header('Content-Length: ' . strlen($contents));
header('Cache-Control: max-age=0');
echo $contents;
exit;
