<?php
include 'conexion.php';

// Obtén los pedidos

$sql = "SELECT p.id, p.fecha, p.total, p.estado, c.nombres as cliente, v.codigo, v.nombres as vendedor, r.ruta as nombre_ruta, r.descripcion as desc_ruta, cam.codigo_camion, cam.placa
        FROM pedidos p
        LEFT JOIN clientes c ON p.cliente_id = c.id
        LEFT JOIN vendedores v ON p.vendedor_id = v.id
        LEFT JOIN rutas r ON c.ruta_id = r.id
        LEFT JOIN camion_ruta cr ON cr.ruta_id = r.id
        LEFT JOIN camiones cam ON cr.camion_id = cam.id
        WHERE p.estado = 'pendiente'
        GROUP BY p.id
        ORDER BY p.id DESC";
$resultado = $conn->query($sql);
?>

<div class="container my-3">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Lista de Pedidos</h3>
    <div>
      <button class="btn btn-primary me-2" id="btnFacturarLote">Facturar en lote</button>
      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalPedido">
        ➕ Nuevo Pedido
      </button>
    </div>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle" id="tablaPedidos">
      <thead class="table-light">
        <tr>
          <th><input type="checkbox" id="chkTodosPedidos"></th>
          <th>ID</th>
          <th>Fecha</th>
          <th>Cliente</th>
          <th>Ruta</th>
          <th>Camión</th>
          <th>Vendedor</th>
          <th>Total</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($pedido = $resultado->fetch_assoc()): ?>
        <tr>
          <td><input type="checkbox" class="chkPedidoLote" value="<?= $pedido['id'] ?>"></td>
          <td><?= $pedido['id'] ?></td>
          <td><?php
            $fecha = $pedido['fecha'];
            if ($fecha && $fecha !== '0000-00-00') {
              $dt = DateTime::createFromFormat('Y-m-d', $fecha);
              echo $dt ? $dt->format('d/m/Y') : htmlspecialchars($fecha);
            } else {
              echo '-';
            }
          ?></td>
          <td><?= htmlspecialchars($pedido['cliente']) ?></td>
          <td><?= htmlspecialchars($pedido['nombre_ruta'] . ' - ' . $pedido['desc_ruta']) ?></td>
          <td>
            <?php if ($pedido['codigo_camion']): ?>
              <?= htmlspecialchars($pedido['codigo_camion']) ?> (<?= htmlspecialchars($pedido['placa']) ?>)
            <?php else: ?>
              <span class="text-muted">Sin camión</span>
            <?php endif; ?>
          </td>
          <td><?= htmlspecialchars($pedido['codigo'] . ' - ' . $pedido['vendedor']) ?></td>
          <td><?= number_format($pedido['total'], 2) ?></td>
          <td><?= $pedido['estado'] ?></td>
          <td>
            <button class="btn btn-info btn-sm" onclick="verDetallePedido(<?= $pedido['id'] ?>)">Ver Detalle</button>
            <button class="btn btn-success btn-sm" onclick="facturarPedido(<?= $pedido['id'] ?>)">Facturar</button>
            <button class="btn btn-danger btn-sm" onclick="eliminarPedido(<?= $pedido['id'] ?>)">Eliminar</button>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>


<?php include 'crear_pedido_embebido.php'; ?>

<!-- Modal para seleccionar fecha de facturación -->
<div class="modal fade" id="modalFechaFacturacion" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Seleccionar fecha de facturación</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Fecha de facturación</label>
          <input type="date" id="inputFechaFacturacion" class="form-control" required>
        </div>
        <div class="form-check mb-2">
          <input class="form-check-input" type="checkbox" value="1" id="chkEnviarEmailLote">
          <label class="form-check-label" for="chkEnviarEmailLote">
            Enviar ticket por correo (a un único email)
          </label>
        </div>
        <input type="email" id="inputEmailLote" class="form-control" placeholder="correo@dominio.com" disabled>
        <small class="text-muted">Si marcas la opción, se enviará el ticket PDF de cada comprobante generado a este mismo correo.</small>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btnFacturarConFecha">Facturar</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal para ver/editar detalle de pedido -->
<div class="modal fade" id="modalDetallePedido" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content" id="contenidoDetallePedido"></div>
  </div>
</div>

<script>
function verDetallePedido(pedidoId) {
  fetch('detalle_pedido.php?id=' + pedidoId)
    .then(res => res.text())
    .then(html => {
      document.getElementById('contenidoDetallePedido').innerHTML = html;
      const modal = new bootstrap.Modal(document.getElementById('modalDetallePedido'));
      modal.show();
      if (typeof inicializarEventosEditarPedido === "function") {
        inicializarEventosEditarPedido();
      }
    });
}

function eliminarPedido(pedidoId) {
  if (!confirm('¿Seguro que deseas eliminar este pedido?')) return;
  fetch('eliminar_pedido.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + encodeURIComponent(pedidoId)
  })
  .then(res => res.text())
  .then(msg => {
    alert(msg);
    if (typeof recargarTabVistaPedidos === 'function') {
      recargarTabVistaPedidos();
    }
  });
}
</script>
<script>
// Habilitar/deshabilitar input email en el modal de lote
document.addEventListener('change', function(e){
  if (e.target && e.target.id === 'chkEnviarEmailLote') {
    const emailInput = document.getElementById('inputEmailLote');
    if (emailInput) emailInput.disabled = !e.target.checked;
  }
});
</script>
<script src="assets/js/pedidos.js"></script>






