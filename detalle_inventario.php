
<?php
// detalle_inventario.php
include 'conexion.php';
$id = intval($_GET['id'] ?? 0);
if ($id <= 0) {
    echo '<div class="alert alert-danger">ID de inventario inválido.</div>';
    exit;
}
$inv = $conn->query("SELECT * FROM inventarios WHERE id = $id")->fetch_assoc();
if (!$inv) {
    echo '<div class="alert alert-danger">Inventario no encontrado.</div>';
    exit;
}
$detalles = $conn->query("SELECT d.*, p.nombre FROM inventario_detalle d JOIN productos p ON d.producto_id = p.id WHERE d.inventario_id = $id ORDER BY p.nombre ASC");
?>
<?php
$detalles2 = $conn->query("SELECT d.*, p.nombre FROM inventario_detalle d JOIN productos p ON d.producto_id = p.id WHERE d.inventario_id = $id ORDER BY p.nombre ASC");
$totalStockSoles = 0;
while ($row2 = $detalles2->fetch_assoc()) {
  $totalStockSoles += $row2['stock_real'] * $row2['precio_unitario'];
}
?>
<div class="d-flex justify-content-between align-items-center mb-2">
  <div>
    <strong>ID:</strong> <?= $id ?> &nbsp; <strong>Fecha:</strong> <?= htmlspecialchars($inv['fecha']) ?>
  </div>
  <div>
    <strong>Stock actual (S/):</strong> <span class="text-primary" style="font-size:1.2em;"><?= number_format($totalStockSoles, 2) ?></span>
  </div>
</div>
<form id="formEditarInventario" data-id="<?= $id ?>">
  <div class="table-responsive">
    <table class="table table-bordered align-middle">
      <thead class="table-light">
        <tr>
          <th>Producto</th>
          <th>Stock real</th>
          <th>Cantidad física</th>
          <th>Precio</th>
          <th>Sobra / Falta</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $detalles->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['nombre']) ?></td>
          <td class="stock-real-edit" data-id="<?= $row['producto_id'] ?>"><?= $row['stock_real'] ?></td>
          <td>
            <input type="number" min="0" class="form-control cantidad-fisica-edit" name="cantidad_fisica[<?= $row['producto_id'] ?>]" data-id="<?= $row['producto_id'] ?>" data-precio="<?= $row['precio_unitario'] ?>" value="<?= $row['cantidad_fisica'] ?>" disabled autocomplete="off">
          </td>
          <td><?= number_format($row['precio_unitario'], 2) ?></td>
          <td class="diferencia-edit" id="dif-edit-<?= $row['producto_id'] ?>"></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <div class="row mt-3">
    <div class="col-md-6">
      <div class="alert alert-success py-2 mb-1">Total Sobra (S/): <span id="totalSobraEdit">0.00</span></div>
    </div>
    <div class="col-md-6">
      <div class="alert alert-danger py-2 mb-1">Total Falta (S/): <span id="totalFaltaEdit">0.00</span></div>
    </div>
  </div>
</form>

