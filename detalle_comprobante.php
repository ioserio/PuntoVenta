<?php
include 'conexion.php';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo '<div class="p-4 text-danger">ID de comprobante inválido.</div>';
    exit;
}
$sql = "SELECT comp.*, c.nombres as cliente, c.tipo_documento, c.documento, c.direccion FROM comprobantes comp LEFT JOIN clientes c ON comp.cliente_id = c.id WHERE comp.id = $id";
$res = $conn->query($sql);
$comp = $res->fetch_assoc();
if (!$comp) {
    echo '<div class="p-4 text-danger">Comprobante no encontrado.</div>';
    exit;
}
// Obtener productos del pedido
$sql = "SELECT dp.*, p.nombre FROM detalle_pedidos dp LEFT JOIN productos p ON dp.producto_id = p.id WHERE dp.pedido_id = {$comp['pedido_id']}";
$detalles = $conn->query($sql);

// Si es AJAX, solo el cuerpo html
if (isset($_GET['ajax'])) {
?>
  <h5>🧾 Detalle del Comprobante <?= $comp['serie'] . '-' . str_pad($comp['numero'], 6, '0', STR_PAD_LEFT) ?></h5>
  <p><strong>Tipo:</strong> <?= ucfirst($comp['tipo']) ?></p>
  <p><strong>Cliente:</strong> <?= htmlspecialchars($comp['cliente']) ?> (<?= $comp['tipo_documento'] ?>: <?= $comp['documento'] ?>)</p>
  <p><strong>Dirección:</strong> <?= htmlspecialchars($comp['direccion']) ?></p>
  <p><strong>Fecha:</strong> <?php
    $fecha = explode(' ', $comp['fecha'])[0];
    $partes = explode('-', $fecha);
    echo $partes[2] . '-' . $partes[1] . '-' . $partes[0];
  ?></p>
  <p><strong>Total:</strong> S/ <?= number_format($comp['total'], 2) ?></p>
  <hr>
  <h6>Productos:</h6>
  <table class="table table-bordered table-sm">
    <thead>
      <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $detalles->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['nombre']) ?></td>
        <td><?= $row['cantidad'] ?></td>
        <td><?= number_format($row['precio'], 2) ?></td>
        <td><?= number_format($row['precio'] * $row['cantidad'], 2) ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
<?php
  exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle Comprobante</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
  <h4>🧾 Detalle del Comprobante <?= $comp['serie'] . '-' . str_pad($comp['numero'], 6, '0', STR_PAD_LEFT) ?></h4>
  <p><strong>Tipo:</strong> <?= ucfirst($comp['tipo']) ?></p>
  <p><strong>Cliente:</strong> <?= htmlspecialchars($comp['cliente']) ?> (<?= $comp['tipo_documento'] ?>: <?= $comp['documento'] ?>)</p>
  <p><strong>Dirección:</strong> <?= htmlspecialchars($comp['direccion']) ?></p>
  <p><strong>Fecha:</strong> <?= explode(' ', $comp['fecha'])[0] ?></p>
  <p><strong>Total:</strong> S/ <?= number_format($comp['total'], 2) ?></p>
  <hr>
  <h6>Productos:</h6>
  <table class="table table-bordered table-sm">
    <thead>
      <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $detalles->fetch_assoc()): ?>
      <tr>
        <td><?= htmlspecialchars($row['nombre']) ?></td>
        <td><?= $row['cantidad'] ?></td>
        <td><?= number_format($row['precio'], 2) ?></td>
        <td><?= number_format($row['precio'] * $row['cantidad'], 2) ?></td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
