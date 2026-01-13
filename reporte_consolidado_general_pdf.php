<?php
// reporte_consolidado_general_pdf.php
// Genera un PDF por camión con el listado de productos y cantidades totales

require_once('vendor/autoload.php');
require_once('conexion.php');

// Evitar que cualquier salida previa rompa el PDF en algunos hostings
ini_set('display_errors', '0');
ini_set('zlib.output_compression', '0');
if (ob_get_level() === 0) { ob_start(); }

$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
$camiones = isset($_GET['camiones']) ? $_GET['camiones'] : '';
if (empty($fecha) || empty($camiones)) {
    die('Debe seleccionar una fecha y al menos un camión.');
}
$camion_ids = array_filter(array_map('intval', explode(',', $camiones)));
if (empty($camion_ids)) {
    die('No se seleccionaron camiones válidos.');
}

if (!class_exists('TCPDF')) {
    die('TCPDF no está instalado. Instale con composer require tecnickcom/tcpdf');
}

class CG_Tcpdf extends \TCPDF {
    public function Header() {
        // Se puede personalizar si es necesario
    }
}

$pdf = new CG_Tcpdf('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetCreator('Sistema');
$pdf->SetAuthor('Sistema');
$pdf->SetTitle('Consolidado de carga - Productos por camión');
$pdf->SetMargins(10, 15, 10);
$pdf->AddPage();

foreach ($camion_ids as $idx => $camion_id) {
    // Datos del camión
    $stmtCam = $conn->prepare("SELECT codigo_camion, placa FROM camiones WHERE id = ?");
    $stmtCam->bind_param('i', $camion_id);
    $stmtCam->execute();
    $resCam = $stmtCam->get_result();
    $camion = $resCam->fetch_assoc();
    if (!$camion) { continue; }

    // Título del camión
    $pdf->SetFont('helvetica', 'B', 13);
    $pdf->Cell(0, 8, 'Camión N° ' . $camion['codigo_camion'] . ' | Placa: ' . $camion['placa'], 0, 1, 'L');
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Cell(0, 6, 'Fecha: ' . $fecha, 0, 1, 'L');
    $pdf->Ln(1);

    // Consulta: productos y cantidades por camión y fecha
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

    $rows = [];
    while ($r = $res->fetch_assoc()) { $rows[] = $r; }

    if (empty($rows)) {
        $pdf->SetFont('helvetica', 'I', 10);
        $pdf->Cell(0, 6, 'Sin productos para este camión en la fecha seleccionada.', 0, 1, 'L');
    } else {
        // Tabla
        $html = '<style>
            .t { width:100%; border-collapse:collapse; font-size:10pt; table-layout:fixed; }
            .t th { text-transform:uppercase; border-top:1.5px solid #000; border-bottom:1.5px solid #000; padding:2px; text-align:center; }
            .t td { padding:2px 4px; text-align:left; }
            .t td.w-desc { padding-left:10px; }
            .right { text-align:right; }
            .center { text-align:center; }
            .w-code { width:20%; }
            .w-desc { width:70%; }
            .w-qty  { width:10%; }
        </style>';
        $html .= '<table class="t" width="100%" align="center">';
        // Columnas en porcentaje para ocupar todo el ancho útil
    $html .= '<tr><th align="center" class="w-code">Código</th><th align="center" class="w-desc">Descripción</th><th align="center" class="w-qty">Cantidad</th></tr>';
        $totalItems = 0;
        foreach ($rows as $row) {
            $html .= '<tr>';
            $html .= '<td class="w-code" style="text-align:center;">' . (int)$row['codigo_producto'] . '</td>';
            $html .= '<td class="w-desc" style="text-align:center-left;">' . htmlspecialchars($row['descripcion']) . '</td>';
            $html .= '<td class="right w-qty">' . (0 + $row['cantidad_total']) . '</td>';
            $html .= '</tr>';
            $totalItems += (int)$row['cantidad_total'];
        }
        $html .= '<tr><td colspan="2" style="border-top:1.5px solid #000; font-weight:bold;">TOTAL</td><td class="right" style="border-top:1.5px solid #000; font-weight:bold;">' . $totalItems . '</td></tr>';
        $html .= '</table>';
        $pdf->writeHTML($html, true, false, true, false, '');
    }

    if ($idx < count($camion_ids) - 1) {
        $pdf->AddPage();
    }
}

// Generar bytes y enviar manualmente para evitar problemas de cabeceras
$filename = 'consolidado_carga_general.pdf';
$bytes = $pdf->Output($filename, 'S');
// Limpiar cualquier salida previa antes de enviar el PDF
while (ob_get_level() > 0) { @ob_end_clean(); }
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $filename . '"');
header('Content-Length: ' . strlen($bytes));
echo $bytes;
exit;
