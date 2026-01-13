<?php
// reporte_resumen_camiones_pdf.php
require 'vendor/autoload.php';
require 'conexion.php';
use Dompdf\Dompdf;
use Dompdf\Options;

// Obtener fecha (hoy por defecto)
$fecha = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');
$html = '<style>table{border-collapse:collapse;width:100%;font-size:13px;} th,td{padding:3px 6px;text-align:center;} th{background:none;color:#111;font-size:15px;font-weight:bold;} h3{margin:10px 0 5px;background:#e3e3e3;padding:6px 12px;border-radius:6px;} h4{margin:8px 0 3px;} .totales{font-weight:bold;background:#f5f5f5;} tr:nth-child(even){background:#f9f9f9;} tr.totales{background:#ffe;}';
$html .= '</style><div><b>Fecha: '.date('d/m/Y', strtotime($fecha)).'</b></div>';

// Obtener camiones
$camiones = $conn->query("SELECT id, codigo_camion FROM camiones ORDER BY codigo_camion");
while($camion = $camiones->fetch_assoc()){
    $html .= '<h3>Camion '.$camion['codigo_camion'].'</h3>';
    $html .= '<table><tr><th>Vendedor</th><th>Ruta</th><th>Clientes</th><th>Documentos</th><th>Soles</th></tr>';
    $sqlV = "SELECT v.codigo as vendedor_codigo, r.ruta, r.id as ruta_id FROM vendedor_ruta vr JOIN vendedores v ON vr.vendedor_id=v.id JOIN rutas r ON vr.ruta_id=r.id WHERE vr.ruta_id IN (SELECT ruta_id FROM camion_ruta WHERE camion_id={$camion['id']}) GROUP BY v.id, r.id ORDER BY v.codigo, r.ruta";
    $vendedores = $conn->query($sqlV);
    $totClientes = $totDocs = $totSoles = 0;
    while($vd = $vendedores->fetch_assoc()){
        // Clientes con comprobantes en ese camión y ruta en la fecha
        $clientes = $conn->query(
          "SELECT COUNT(DISTINCT c.cliente_id) as total FROM comprobantes c JOIN consolidados co ON c.consolidado_id=co.id WHERE c.ruta_id={$vd['ruta_id']} AND co.camion_id={$camion['id']} AND DATE(c.fecha)='$fecha'"
        )->fetch_assoc()['total'];
        // Documentos y monto (filtrando por camión y ruta usando JOIN)
        $sqlC = "SELECT COUNT(*) as docs, SUM(c.total) as soles FROM comprobantes c JOIN consolidados co ON c.consolidado_id=co.id WHERE c.ruta_id={$vd['ruta_id']} AND co.camion_id={$camion['id']} AND DATE(c.fecha)='$fecha'";
        $rowC = $conn->query($sqlC)->fetch_assoc();
        $docs = $rowC['docs'] ?? 0;
        $soles = $rowC['soles'] ?? 0;
        $html .= '<tr><td>'.$vd['vendedor_codigo'].'</td><td>'.$vd['ruta'].'</td><td>'.$clientes.'</td><td>'.$docs.'</td><td>S/ '.number_format($soles,2).'</td></tr>';
        $totClientes += $clientes;
        $totDocs += $docs;
        $totSoles += $soles;
    }
    $html .= '<tr class="totales"><td colspan="2">Totales</td><td>'.$totClientes.'</td><td>'.$totDocs.'</td><td>'.number_format($totSoles,2).'</td></tr>';
    $html .= '</table><br>';
}

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('resumen_camiones.pdf', ['Attachment' => 0]);
exit;
