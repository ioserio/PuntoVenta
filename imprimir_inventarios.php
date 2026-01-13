<?php
// imprimir_inventarios.php
// Requiere: ids separados por coma en la query string, ejemplo: imprimir_inventarios.php?ids=1,2,3

require_once 'vendor/autoload.php'; // Dompdf
require_once 'conexion.php';
use Dompdf\Dompdf;

$ids = isset($_GET['ids']) ? $_GET['ids'] : '';
if (!$ids) {
    echo 'No se recibieron inventarios para imprimir.';
    exit;
}
$idArray = array_filter(array_map('intval', explode(',', $ids)));
if (empty($idArray)) {
    echo 'IDs inválidos.';
    exit;
}


$html = '<h2>Inventarios</h2>';
$total = count($idArray);
$i = 0;
foreach ($idArray as $id) {
    $i++;
    $inv = $conn->query("SELECT * FROM inventarios WHERE id = $id")->fetch_assoc();
    if (!$inv) continue;
    $detalles = $conn->query("SELECT d.*, p.nombre FROM inventario_detalle d JOIN productos p ON d.producto_id = p.id WHERE d.inventario_id = $id ORDER BY p.nombre ASC");
    $html .= '<div style="margin-bottom:30px;">';
    $html .= '<strong>ID:</strong> ' . $id . ' &nbsp; <strong>Fecha:</strong> ' . htmlspecialchars($inv['fecha']) . '<br>';
    $html .= '<table border="1" cellpadding="4" cellspacing="0" width="100%">';
    $html .= '<tr style="background:#eee;"><th>Producto</th><th>Stock real</th><th>Cantidad física</th><th>Precio</th><th>Sobra/Falta</th></tr>';
    while ($row = $detalles->fetch_assoc()) {
        $dif = $row['cantidad_fisica'] - $row['stock_real'];
        $difTxt = $dif > 0 ? 'Sobra (' . $dif . ') | S/ ' . number_format($dif * $row['precio_unitario'], 2) : ($dif < 0 ? 'Falta (' . abs($dif) . ') | S/ ' . number_format(abs($dif) * $row['precio_unitario'], 2) : 'OK');
        $html .= '<tr>';
        $html .= '<td>' . htmlspecialchars($row['nombre']) . '</td>';
        $html .= '<td>' . $row['stock_real'] . '</td>';
        $html .= '<td>' . $row['cantidad_fisica'] . '</td>';
        $html .= '<td>' . number_format($row['precio_unitario'], 2) . '</td>';
        $html .= '<td>' . $difTxt . '</td>';
        $html .= '</tr>';
    }
    $html .= '</table>';
    $html .= '</div>';
    if ($i < $total) $html .= '<div style="page-break-after:always;"></div>';
}

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream('inventarios_seleccionados.pdf', ['Attachment' => false]);
exit;
