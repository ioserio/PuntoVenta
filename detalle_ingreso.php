<?php
include 'conexion.php';

$id = intval($_GET['id']);
$ingreso = $conn->query("SELECT id, fecha, total FROM ingresos WHERE id = $id")->fetch_assoc();
$productos = $conn->query("
  SELECT p.nombre, d.cantidad, d.precio
  FROM ingreso_detalle d
  JOIN productos p ON d.producto_id = p.id
  WHERE d.ingreso_id = $id
");
?>

<div class="modal-header bg-info text-white">
  <h5 class="modal-title">🧾 Detalle del Ingreso #<?= $ingreso['id'] ?></h5>
  <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
  <p><strong>Fecha:</strong> <?= $ingreso['fecha'] ?></p>
  <p><strong>Total:</strong> S/ <?= number_format($ingreso['total'], 2) ?></p>

  <table class="table table-bordered text-center">
    <thead class="table-light">
      <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio unitario</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $total = 0;
      while ($row = $productos->fetch_assoc()):
        $subtotal = $row['cantidad'] * $row['precio'];
        $total += $subtotal;
      ?>
        <tr>
          <td><?= htmlspecialchars($row['nombre']) ?></td>
          <td><?= $row['cantidad'] ?></td>
          <td><?= number_format($row['precio'], 2) ?></td>
          <td><?= number_format($subtotal, 2) ?></td>
        </tr>
      <?php endwhile; ?>
    </tbody>
    <tfoot>
      <tr>
        <th colspan="3" class="text-end">Total</th>
        <th><?= number_format($total, 2) ?></th>
      </tr>
    </tfoot>
  </table>
</div>
