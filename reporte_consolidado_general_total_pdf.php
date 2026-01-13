<?php
// reporte_consolidado_general_total_pdf.php
// Genera un PDF con el total consolidado de productos (suma de todos los camiones seleccionados en una fecha)

require_once('vendor/autoload.php');
require_once('conexion.php');

// Evitar salida previa que rompa TCPDF en algunos hostings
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

class CGT_Tcpdf extends \TCPDF { }

$pdf = new CGT_Tcpdf('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetCreator('Sistema');
$pdf->SetAuthor('Sistema');
$pdf->SetTitle('Consolidado de carga - Total de productos');
$pdf->SetMargins(10, 15, 10);
$pdf->AddPage();

// Título
$pdf->SetFont('helvetica', 'B', 13);
$pdf->Cell(0, 8, 'Consolidado General (Total)', 0, 1, 'L');
$pdf->SetFont('helvetica', '', 11);
$pdf->Cell(0, 6, 'Fecha: ' . $fecha, 0, 1, 'L');
$pdf->Ln(1);

// Construir placeholders para IN (...)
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

$rows = [];
while ($r = $res->fetch_assoc()) { $rows[] = $r; }

// Render
if (empty($rows)) {
    $pdf->SetFont('helvetica', 'I', 10);
    $pdf->Cell(0, 6, 'Sin productos para la selección indicada.', 0, 1, 'L');
} else {
    $html = '<style>
        .t { width:100%; border-collapse:collapse; font-size:10pt; table-layout:fixed; }
        .t th { text-transform:uppercase; border-top:1.5px solid #000; border-bottom:1.5px solid #000; padding:2px; text-align:center; }
        .t td { padding:2px 4px; text-align:left; }
        .t td.w-desc { padding-left:10px; }
        .right { text-align:right; }
        .w-code { width:10%; }
        .w-desc { width:80%; }
        .w-qty  { width:10%; }
    </style>';
    $html .= '<table class="t" width="100%" align="center">';
    $html .= '<tr><th class="w-code">Código</th><th class="w-desc">Descripción</th><th class="w-qty">Cantidad</th></tr>';
    $total = 0;
    foreach ($rows as $row) {
        $html .= '<tr>';
        $html .= '<td class="w-code" style="text-align:center;">' . (int)$row['codigo_producto'] . '</td>';
        $html .= '<td class="w-desc" style="text-align:center;">' . htmlspecialchars($row['descripcion']) . '</td>';
        $html .= '<td class="right w-qty" style="text-align:center;">' . (0 + $row['cantidad_total']) . '</td>';
        $html .= '</tr>';
        $total += (int)$row['cantidad_total'];
    }
    $html .= '<tr><td colspan="2" style="border-top:1.5px solid #000; font-weight:bold;">TOTAL</td><td class="right" style="border-top:1.5px solid #000; font-weight:bold;">' . $total . '</td></tr>';
    $html .= '</table>';
    $pdf->writeHTML($html, true, false, true, false, '');
}

$filename = 'consolidado_carga_general_total.pdf';
$bytes = $pdf->Output($filename, 'S');
while (ob_get_level() > 0) { @ob_end_clean(); }
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $filename . '"');
header('Content-Length: ' . strlen($bytes));
echo $bytes;
exit;
