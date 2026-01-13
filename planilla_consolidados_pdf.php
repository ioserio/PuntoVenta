<?php
// planilla_consolidados_pdf.php
// Requiere: conexion.php y TCPDF

require_once('vendor/autoload.php');
require_once('conexion.php');

// Hosting gratuito suele inyectar salida; evitar romper TCPDF
ini_set('display_errors', '0');
ini_set('zlib.output_compression', '0');
if (ob_get_level() === 0) { ob_start(); }

// Obtener parámetros
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
$camiones = isset($_GET['camiones']) ? $_GET['camiones'] : '';
if (empty($fecha) || empty($camiones)) {
    die('Debe seleccionar una fecha y al menos un camión.');
}
$camion_ids = array_filter(array_map('intval', explode(',', $camiones)));
if (empty($camion_ids)) {
    die('No se seleccionaron camiones válidos.');
}


// Verificar que la clase TCPDF exista
if (!class_exists('TCPDF')) {
    die('TCPDF no está instalado o no se encuentra en vendor. Instale con composer require tecnickcom/tcpdf');
}

class MyTCPDF extends \TCPDF {
    public $footer_totales = '';
    public function Footer() {
        if ($this->footer_totales) {
            $this->SetY(-20);
            $this->SetFont('helvetica', 'B', 10);
            $this->Cell(0, 8, $this->footer_totales, 0, 0, 'R');
        }
    }
}

$pdf = new MyTCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
$pdf->SetCreator('Sistema');
$pdf->SetAuthor('Sistema');
$pdf->SetTitle('Planilla Consolidado PDF');
$pdf->SetMargins(10, 15, 10);
$pdf->AddPage();

foreach ($camion_ids as $idx => $camion_id) {
    // Obtener datos del camión
    $sql_camion = "SELECT codigo_camion, placa FROM camiones WHERE id=?";
    $stmt_camion = $conn->prepare($sql_camion);
    $stmt_camion->bind_param('i', $camion_id);
    $stmt_camion->execute();
    $res_camion = $stmt_camion->get_result();
    $camion = $res_camion->fetch_assoc();
    if (!$camion) continue;

    // Encabezado de camión
    $pdf->SetFont('helvetica', 'B', 13);
    $pdf->Cell(0, 10, 'Camión N° ' . $camion['codigo_camion'] . ' | Placa: ' . $camion['placa'], 0, 1, 'L');
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Cell(0, 8, 'Fecha: ' . $fecha, 0, 1, 'L');
    $pdf->Ln(1);

    // Buscar consolidados de ese camión en la fecha
    $sql_consolidados = "SELECT id FROM consolidados WHERE camion_id=? AND fecha=?";
    $stmt_consolidados = $conn->prepare($sql_consolidados);
    $stmt_consolidados->bind_param('is', $camion_id, $fecha);
    $stmt_consolidados->execute();
    $res_consolidados = $stmt_consolidados->get_result();
    $consolidado_ids = [];
    while ($row = $res_consolidados->fetch_assoc()) {
        $consolidado_ids[] = $row['id'];
    }
    if (empty($consolidado_ids)) {
        $pdf->SetFont('helvetica', 'I', 10);
        $pdf->Cell(0, 8, 'Sin consolidados para este camión en la fecha seleccionada.', 0, 1, 'L');
        $pdf->Ln(2);
        continue;
    }
    // Buscar comprobantes de esos consolidados
    $placeholders = implode(',', array_fill(0, count($consolidado_ids), '?'));
    $types = str_repeat('i', count($consolidado_ids));
    $sql_comprobantes = "SELECT cli.codigo, cli.nombres, cli.direccion, c.serie, c.numero, c.total FROM comprobantes c JOIN clientes cli ON c.cliente_id=cli.id WHERE c.consolidado_id IN ($placeholders) ORDER BY cli.nombres, c.numero";
    $stmt_comprobantes = $conn->prepare($sql_comprobantes);
    $stmt_comprobantes->bind_param($types, ...$consolidado_ids);
    $stmt_comprobantes->execute();
    $res_comprobantes = $stmt_comprobantes->get_result();

    // Tabla con estilo personalizado
    $html = '<style>
    .tabla-pdf {
        border-collapse: collapse;
        width: 100%;
        font-size: 10pt;
    }
    .tabla-pdf th, .tabla-pdf td {
        border: none;
        padding: 0 2px 0 2px;
    }
    .tabla-pdf th {
        border-bottom: 1.5px solid #000;
        font-weight: bold;
        text-align: center;
        text-transform: uppercase;
        padding-bottom: 0;
    }
    .tabla-pdf .totales {
        font-weight: bold;
        text-align: center;
        border-top: 1.5px solid #000;
    }
    .tabla-pdf .totales-txt {
        text-align: left;
        font-weight: bold;
        border-top: 1.5px solid #000;
    }
    .tabla-pdf .center {
        text-align: center;
    }
    .tabla-pdf .right {
        text-align: right;
    }
    </style>';
    $html .= '<table class="tabla-pdf">';
    $html .= '<tr>';
    $html .= '<th width="60">CODIGO</th>';
    $html .= '<th width="150">CLIENTE</th>';
    $html .= '<th width="120">DIRECCION</th>';
    $html .= '<th width="110">COMPROBANTE</th>';
    $html .= '<th width="60">TOTAL</th>';
    $html .= '</tr>';
    $hayDatos = false;
    $totalDocumentos = 0;
    $totalSoles = 0;
    while ($row = $res_comprobantes->fetch_assoc()) {
        $comprobante = $row['serie'] . '-' . str_pad($row['numero'], 8, '0', STR_PAD_LEFT);
        $html .= '<tr>';
        $html .= '<td>' . htmlspecialchars($row['codigo']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['nombres']) . '</td>';
        $html .= '<td>' . htmlspecialchars($row['direccion']) . '</td>';
        $html .= '<td class="center" style="white-space:nowrap;">' . $comprobante . '</td>';
        $html .= '<td class="right">' . number_format($row['total'], 2) . '</td>';
        $html .= '</tr>';
        $hayDatos = true;
        $totalDocumentos++;
        $totalSoles += $row['total'];
    }
    if ($hayDatos) {
        // Guardar totales para el pie de página
        $pdf->footer_totales = 'TOTALES: Documentos: ' . $totalDocumentos . '   |   S/. ' . number_format($totalSoles, 2);
    } else {
        $pdf->footer_totales = '';
    }
    $html .= '</table>';
    if (!$hayDatos) {
        $pdf->SetFont('helvetica', 'I', 10);
        $pdf->Cell(0, 8, 'Sin comprobantes para este consolidado.', 0, 1, 'L');
    } else {
        $pdf->writeHTML($html, true, false, true, false, '');
    }
    $pdf->Ln(4);
    // Agregar salto de página si no es el último camión
    if ($idx < count($camion_ids) - 1) {
        $pdf->AddPage();
        $pdf->footer_totales = '';
    }
}

$filename = 'planilla_consolidados.pdf';
$bytes = $pdf->Output($filename, 'S');
while (ob_get_level() > 0) { @ob_end_clean(); }
header('Content-Type: application/pdf');
header('Content-Disposition: inline; filename="' . $filename . '"');
header('Content-Length: ' . strlen($bytes));
echo $bytes;
exit;
