<?php
// imprimir_ticket_comprobantes.php
include 'conexion.php';

$ids = isset($_GET['ids']) ? $_GET['ids'] : '';
if (!$ids) {
    echo '<p>No se recibieron comprobantes para imprimir.</p>';
    exit;
}
$idArray = array_filter(explode(',', $ids), 'is_numeric');
if (empty($idArray)) {
    echo '<p>No hay comprobantes válidos.</p>';
    exit;
}

// Consulta los comprobantes seleccionados
$sql = "SELECT comp.id, comp.tipo, comp.serie, comp.numero, comp.fecha, comp.total, comp.estado, c.nombres as cliente
        FROM comprobantes comp
        LEFT JOIN clientes c ON comp.cliente_id = c.id
        WHERE comp.id IN (" . implode(',', $idArray) . ")";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    echo '<p>No se encontraron comprobantes.</p>';
    exit;
}

// Formato simple de ticket para impresión
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Impresión de Comprobantes</title>
  <style>
    body { font-family: monospace; }
    .ticket {
      width: 320px;
      padding: 10px;
      border: 1px dashed #333;
      margin: 0 auto 20px auto;
      background: #fff;
    }
    .ticket h4 { margin: 0 0 10px 0; text-align: center; }
    .ticket .line { border-bottom: 1px dashed #aaa; margin: 8px 0; }
    .ticket .campo { font-weight: bold; }
    @media print {
      body { background: none; }
      .ticket { page-break-after: always; }
    }
  </style>
</head>
<body>
<?php
function numeroALetras($numero) {
  $unidades = array('','uno','dos','tres','cuatro','cinco','seis','siete','ocho','nueve','diez','once','doce','trece','catorce','quince','dieciséis','diecisiete','dieciocho','diecinueve','veinte');
  $decenas = array('','','veinte','treinta','cuarenta','cincuenta','sesenta','setenta','ochenta','noventa');
  $centenas = array('','cien','doscientos','trescientos','cuatrocientos','quinientos','seiscientos','setecientos','ochocientos','novecientos');
  $partes = explode('.', number_format($numero, 2, '.', ''));
  $entero = intval($partes[0]);
  $decimal = isset($partes[1]) ? $partes[1] : '00';
  $texto = '';
  if ($entero < 21) {
    $texto = $unidades[$entero];
  } elseif ($entero < 100) {
    $texto = $decenas[intval($entero/10)];
    if ($entero%10 > 0) $texto .= ' y ' . $unidades[$entero%10];
  } elseif ($entero < 1000) {
    $texto = $centenas[intval($entero/100)];
    $resto = $entero%100;
    if ($resto > 0) {
      if ($resto < 21) $texto .= ' ' . $unidades[$resto];
      else {
        $texto .= ' ' . $decenas[intval($resto/10)];
        if ($resto%10 > 0) $texto .= ' y ' . $unidades[$resto%10];
      }
    }
  } else {
    $texto = $entero;
  }
  $texto = ucfirst($texto);
  return "Son: $texto con $decimal/100 soles.";
}
while ($row = $result->fetch_assoc()): ?>
  <?php
    // Obtener datos extra del cliente y comprobante
    $compExtra = $conn->query("SELECT comp.*, c.nombres as cliente, c.tipo_documento, c.documento, c.direccion FROM comprobantes comp LEFT JOIN clientes c ON comp.cliente_id = c.id WHERE comp.id = " . intval($row['id']));
    $comp = $compExtra->fetch_assoc();
  ?>
  <div class="ticket">
    <div style="text-align:center; font-weight:bold; font-size:16px;">RikFlex S.A.C.</div>
    <div style="text-align:center; font-size:13px;">RUC: 20509106000</div>
    <div style="text-align:center; font-size:13px;">Av independencia 1655 - Lince</div>
    <div style="text-align:center; font-size:18px; margin:8px 0; font-weight:bold;"><?= htmlspecialchars($comp['serie']) ?>-<?= str_pad($comp['numero'], 6, '0', STR_PAD_LEFT) ?></div>
    <div><span class="campo">Fecha:</span> <?= $comp['fecha'] ?></div>
    <div><span class="campo">Cliente:</span> <?= htmlspecialchars($comp['cliente']) ?></div>
    <div><span class="campo"><?= strtoupper($comp['tipo_documento']) ?>:</span> <?= htmlspecialchars($comp['documento']) ?></div>
    <div><span class="campo">Dirección:</span> <?= htmlspecialchars($comp['direccion']) ?></div>
    <div class="line"></div>
    <table style="width:100%; font-size:13px; margin-bottom:8px;">
      <thead>
        <tr>
          <th style="text-align:left;">Producto</th>
          <th style="text-align:right;">Cant</th>
          <th style="text-align:right;">P.U.</th>
          <th style="text-align:right;">Subt.</th>
        </tr>
      </thead>
      <tbody>
      <?php
        $pedidoId = $comp['pedido_id'];
        if ($pedidoId) {
          $sqlDet = "SELECT dp.producto_id, p.nombre, dp.cantidad, dp.precio
                     FROM detalle_pedidos dp
                     LEFT JOIN productos p ON dp.producto_id = p.id
                     WHERE dp.pedido_id = " . intval($pedidoId);
          $resDet = $conn->query($sqlDet);
          while ($det = $resDet->fetch_assoc()):
      ?>
        <tr>
          <td><?= htmlspecialchars($det['nombre']) ?></td>
          <td style="text-align:right;"><?= $det['cantidad'] ?></td>
          <td style="text-align:right;"><?= number_format($det['precio'],2) ?></td>
          <td style="text-align:right;"><?= number_format($det['precio'] * $det['cantidad'],2) ?></td>
        </tr>
      <?php endwhile; }
      ?>
      </tbody>
    </table>
    <div class="line"></div>
    <div style="text-align:right;"><span class="campo">Total:</span> <?= number_format($comp['total'], 2) ?></div>
    <div style="font-size:13px; margin-bottom:4px;">
      <?php echo numeroALetras($comp['total']); ?>
    </div>
    <div class="line"></div>
    <div style="text-align:center; margin:10px 0;">
      <img id="qr<?= $comp['id'] ?>" alt="QR comprobante" style="width:100px; height:100px;" />
    </div>
    <div style="text-align:center; font-size:13px;">Gracias por su compra</div>
    <script>
      (function() {
        var qrData = `Comprobante: <?= htmlspecialchars($comp['serie']) ?>-<?= str_pad($comp['numero'], 6, '0', STR_PAD_LEFT) ?>\nCliente: <?= htmlspecialchars($comp['cliente']) ?>\nDoc: <?= htmlspecialchars($comp['documento']) ?>\nTotal: S/ <?= number_format($comp['total'], 2) ?>`;
        var qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=' + encodeURIComponent(qrData);
        document.getElementById('qr<?= $comp['id'] ?>').src = qrUrl;
      })();
    </script>
  </div>
<?php endwhile; ?>
<script>
window.onload = function() {
  window.print();
};
</script>
</body>
</html>
