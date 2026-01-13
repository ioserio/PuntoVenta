<?php
// lib/ticket_pdf.php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../conexion.php';

use Dompdf\Dompdf;
use Dompdf\Options;
// QR code (opcional): se intentará usar si está instalado
if (class_exists('chillerlan\\QRCode\\QRCode')) {
    // Import solo si existe la librería para evitar errores
    class_exists('chillerlan\\QRCode\\QRCode');
}

function tp_get_ticket_data(mysqli $conn, int $comprobante_id): ?array {
    $sql = "SELECT comp.*, c.nombres as cliente, c.tipo_documento, c.documento, c.direccion
            FROM comprobantes comp
            LEFT JOIN clientes c ON comp.cliente_id = c.id
            WHERE comp.id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('i', $comprobante_id);
    $stmt->execute();
    $res = $stmt->get_result();
    $comp = $res->fetch_assoc();
    $stmt->close();
    if (!$comp) return null;

    $det = [];
    if (!empty($comp['pedido_id'])) {
        $sqlDet = "SELECT dp.producto_id, p.nombre, dp.cantidad, dp.precio
                   FROM detalle_pedidos dp
                   LEFT JOIN productos p ON dp.producto_id = p.id
                   WHERE dp.pedido_id = ?";
        $stmt2 = $conn->prepare($sqlDet);
        $stmt2->bind_param('i', $comp['pedido_id']);
        $stmt2->execute();
        $res2 = $stmt2->get_result();
        while ($r = $res2->fetch_assoc()) { $det[] = $r; }
        $stmt2->close();
    }
    return ['comp' => $comp, 'det' => $det];
}

function tp_render_ticket_html(array $data): string {
    $comp = $data['comp'];
    $det = $data['det'];
    $num = str_pad((string)$comp['numero'], 6, '0', STR_PAD_LEFT);
    // Construir texto del QR (ajústalo si necesitas el formato SUNAT)
        $qrText = 'Comprobante: ' . (($comp['serie'] ?? '') . '-' . $num)
                . "\nFecha: " . ($comp['fecha'] ?? '')
                . "\nCliente: " . (($comp['cliente'] ?? '') ?: 'N/A')
                . "\nTotal: S/ " . number_format((float)$comp['total'], 2);
    // Preferir data URI local si hay librería; de lo contrario, usar API remota como fallback
    $qrImgTag = '';
    if (class_exists('chillerlan\\QRCode\\QRCode')) {
        try {
                $qrDataUri = (new \chillerlan\QRCode\QRCode())->render($qrText);
            if ($qrDataUri) {
                $qrImgTag = '<img alt="QR" src="' . $qrDataUri . '" style="width:120px;height:120px;"/>';
            }
        } catch (\Throwable $e) {
                $qrImgTag = '';
        }
    }
    if (!$qrImgTag) {
        $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=' . rawurlencode($qrText);
        $qrImgTag = '<img alt="QR" src="' . $qrUrl . '" style="width:120px;height:120px;"/>';
    }
    $html = '<html><head><meta charset="utf-8"><style>
    body{font-family:DejaVu Sans, sans-serif;font-size:12px}
    .ticket{width:300px;margin:0 auto;background:#fff}
    .line{border-bottom:1px dashed #999;margin:6px 0}
    table{width:100%;border-collapse:collapse}
    th,td{padding:2px}
    th{text-align:left;border-bottom:1px dashed #ccc}
    td.num{text-align:right}
    .center{text-align:center}
    .bold{font-weight:bold}
    </style></head><body>';
    $html .= '<div class="ticket">';
    $html .= '<div class="center bold" style="font-size:14px;">RikFlex S.A.C.</div>';
    $html .= '<div class="center">RUC: 20509106000</div>';
    $html .= '<div class="center">Av independencia 1655 - Lince</div>';
    $html .= '<div class="center bold" style="margin:6px 0;">' . htmlspecialchars($comp['serie']) . '-' . $num . '</div>';
    $html .= '<div><span class="bold">Fecha:</span> ' . htmlspecialchars($comp['fecha']) . '</div>';
    $html .= '<div><span class="bold">Cliente:</span> ' . htmlspecialchars($comp['cliente'] ?? '') . '</div>';
    if (!empty($comp['tipo_documento'])) {
        $html .= '<div><span class="bold">' . strtoupper(htmlspecialchars($comp['tipo_documento'])) . ':</span> ' . htmlspecialchars($comp['documento'] ?? '') . '</div>';
    }
    if (!empty($comp['direccion'])) {
        $html .= '<div><span class="bold">Dirección:</span> ' . htmlspecialchars($comp['direccion']) . '</div>';
    }
    $html .= '<div class="line"></div>';
    $html .= '<table><thead><tr><th>Producto</th><th class="num">Cant</th><th class="num">P.U.</th><th class="num">Subt.</th></tr></thead><tbody>';
    foreach ($det as $r) {
        $sub = (float)$r['cantidad'] * (float)$r['precio'];
        $html .= '<tr>'
              . '<td>' . htmlspecialchars($r['nombre'] ?? '') . '</td>'
              . '<td class="num">' . (0 + $r['cantidad']) . '</td>'
              . '<td class="num">' . number_format((float)$r['precio'], 2) . '</td>'
              . '<td class="num">' . number_format($sub, 2) . '</td>'
              . '</tr>';
    }
    $html .= '</tbody></table>';
    $html .= '<div class="line"></div>';
    $html .= '<div class="num"><span class="bold">Total:</span> ' . number_format((float)$comp['total'], 2) . '</div>';
    // Mostrar QR si está disponible
    $html .= '<div class="center" style="margin-top:8px;">' . $qrImgTag . '</div>';
    $html .= '<div class="center" style="margin-top:8px;">Gracias por su compra</div>';
    $html .= '</div></body></html>';
    return $html;
}

function tp_generate_ticket_pdf(mysqli $conn, int $comprobante_id): array {
    $data = tp_get_ticket_data($conn, $comprobante_id);
    if (!$data) { throw new Exception('Comprobante no encontrado'); }
    $html = tp_render_ticket_html($data);
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $options->set('isHtml5ParserEnabled', true);
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html, 'UTF-8');
    $dompdf->setPaper([0, 0, 226.77, 841.89], 'portrait'); // ~80mm x A4 alto
    $dompdf->render();
    $pdf = $dompdf->output();
    $num = str_pad((string)$data['comp']['numero'], 6, '0', STR_PAD_LEFT);
    $filename = 'ticket_' . $data['comp']['serie'] . '-' . $num . '.pdf';
    return ['bytes' => $pdf, 'filename' => $filename, 'comp' => $data['comp']];
}
