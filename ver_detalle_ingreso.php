<?php
include 'conexion.php';

if (!isset($_GET['id'])) {
  echo "<p class='text-danger'>ID de ingreso no proporcionado.</p>";
  exit;
}

$id = intval($_GET['id']);

// Obtener cabecera del ingreso
$ingreso = $conn->query("SELECT id, fecha, total FROM ingresos WHERE id = $id")->fetch_assoc();

// Obtener detalles
$detalles = $conn->query("
  SELECT p.nombre, d.cantidad, p.precio, (d.cantidad * p.precio) AS subtotal
  FROM ingreso_detalle d
  JOIN productos p ON d.producto_id = p.id
  WHERE d.ingreso_id = $id
");
?>

<div class="modal-header bg-primary text-white">
  <h5 class="modal-title">📦 Detalle del Ingreso #<?= $ingreso['id'] ?></h5>
  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
  <p><strong>Fecha:</strong> <?= $ingreso['fecha'] ?></p>
  <div class="table-responsive">
    <table class="table table-bordered text-center">
      <thead class="table-light">
        <tr>
          <th>Producto</th>
          <th>Precio (S/)</th>
          <th>Cantidad</th>
          <th>Subtotal (S/)</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $detalles->fetch_assoc()): ?>
          <tr>
            <td><?= $row['nombre'] ?></td>
            <td><?= number_format($row['precio'], 2) ?></td>
            <td><?= $row['cantidad'] ?></td>
            <td><?= number_format($row['subtotal'], 2) ?></td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <div class="text-end">
    <strong>Total: S/ <?= number_format($ingreso['total'], 2) ?></strong>
  </div>
</div>
