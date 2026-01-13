<?php
// reporte_resumen_camiones_excel.php
// Exporta un resumen de camiones a Excel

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

// Encabezados
$headers = ['Fecha', 'Código Camión', 'Placa', 'Ruta', 'Total Consolidado', 'Total Comprobantes', 'Clientes', 'Total Monto'];
foreach ($headers as $col => $header) {
    $colLetter = Coordinate::stringFromColumnIndex($col + 1);
    $sheet->setCellValue($colLetter . '1', $header);
}

// Obtener fechas del GET
$inicio = isset($_GET['inicio']) ? $_GET['inicio'] : null;
$fin = isset($_GET['fin']) ? $_GET['fin'] : null;

$sqlCamiones = "SELECT cam.id, cam.codigo_camion, cam.placa FROM camiones cam ORDER BY cam.codigo_camion";
$resCamiones = $conn->query($sqlCamiones);
$rowNum = 2;
// Si hay rango de fechas, iterar por fecha
if ($inicio && $fin) {
    $period = new DatePeriod(
        new DateTime($inicio),
        new DateInterval('P1D'),
        (new DateTime($fin))->modify('+1 day')
    );
    while ($camion = $resCamiones->fetch_assoc()) {
        // Obtener rutas asignadas a ese camión
        $sqlRutas = "SELECT r.id, r.ruta FROM camion_ruta cr JOIN rutas r ON cr.ruta_id = r.id WHERE cr.camion_id = {$camion['id']} ORDER BY r.ruta";
        $resRutas = $conn->query($sqlRutas);
        while ($ruta = $resRutas->fetch_assoc()) {
            foreach ($period as $fechaObj) {
                $fecha = $fechaObj->format('Y-m-d');
                // Total de consolidados para ese camión (no depende de fecha ni ruta)
                $sqlCon = "SELECT COUNT(*) as total_consolidados FROM consolidados WHERE camion_id = {$camion['id']}";
                $totalCon = $conn->query($sqlCon)->fetch_assoc()['total_consolidados'];
                // Total de comprobantes, clientes y monto para ese camión, ruta y fecha
                $sqlComp = "SELECT COUNT(*) as total_comprobantes, SUM(c.total) as total_monto, COUNT(DISTINCT c.cliente_id) as total_clientes FROM comprobantes c JOIN consolidados con ON c.consolidado_id = con.id WHERE con.camion_id = {$camion['id']} AND c.ruta_id = {$ruta['id']} AND DATE(c.fecha) = '$fecha'";
                $rowComp = $conn->query($sqlComp)->fetch_assoc();
                $totalComp = $rowComp['total_comprobantes'] ?? 0;
                $totalMonto = $rowComp['total_monto'] ?? 0;
                $totalClientes = $rowComp['total_clientes'] ?? 0;
                $sheet->setCellValue('A' . $rowNum, $fecha);
                $sheet->setCellValue('B' . $rowNum, $camion['codigo_camion']);
                $sheet->setCellValue('C' . $rowNum, $camion['placa']);
                $sheet->setCellValue('D' . $rowNum, $ruta['ruta']);
                $sheet->setCellValue('E' . $rowNum, $totalCon);
                $sheet->setCellValue('F' . $rowNum, $totalComp);
                $sheet->setCellValue('G' . $rowNum, $totalClientes);
                $sheet->setCellValue('H' . $rowNum, (float)$totalMonto);
                $rowNum++;
            }
        }
    }
} else {
    while ($camion = $resCamiones->fetch_assoc()) {
        $sqlRutas = "SELECT r.id, r.ruta FROM camion_ruta cr JOIN rutas r ON cr.ruta_id = r.id WHERE cr.camion_id = {$camion['id']} ORDER BY r.ruta";
        $resRutas = $conn->query($sqlRutas);
        while ($ruta = $resRutas->fetch_assoc()) {
            // Total de consolidados
            $sqlCon = "SELECT COUNT(*) as total_consolidados FROM consolidados WHERE camion_id = {$camion['id']}";
            $totalCon = $conn->query($sqlCon)->fetch_assoc()['total_consolidados'];
            // Total de comprobantes, clientes y monto (sin filtro de fecha)
            $sqlComp = "SELECT COUNT(*) as total_comprobantes, SUM(c.total) as total_monto, COUNT(DISTINCT c.cliente_id) as total_clientes FROM comprobantes c JOIN consolidados con ON c.consolidado_id = con.id WHERE con.camion_id = {$camion['id']} AND c.ruta_id = {$ruta['id']}";
            $rowComp = $conn->query($sqlComp)->fetch_assoc();
            $totalComp = $rowComp['total_comprobantes'] ?? 0;
            $totalMonto = $rowComp['total_monto'] ?? 0;
            $totalClientes = $rowComp['total_clientes'] ?? 0;
            $sheet->setCellValue('A' . $rowNum, '');
            $sheet->setCellValue('B' . $rowNum, $camion['codigo_camion']);
            $sheet->setCellValue('C' . $rowNum, $camion['placa']);
            $sheet->setCellValue('D' . $rowNum, $ruta['ruta']);
            $sheet->setCellValue('E' . $rowNum, $totalCon);
            $sheet->setCellValue('F' . $rowNum, $totalComp);
            $sheet->setCellValue('G' . $rowNum, $totalClientes);
            $sheet->setCellValue('H' . $rowNum, (float)$totalMonto);
            $rowNum++;
        }
    }
}

$writer = new Xlsx($spreadsheet);
$tmp = fopen('php://temp', 'r+');
$writer->save($tmp);
rewind($tmp);
$contents = stream_get_contents($tmp);
fclose($tmp);
while (ob_get_level() > 0) { @ob_end_clean(); }
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="resumen_camiones.xlsx"');
header('Content-Length: ' . strlen($contents));
header('Cache-Control: max-age=0');
echo $contents;
exit;
