<?php
include 'conexion.php';

$desde = isset($_GET['desde']) ? $_GET['desde'] : '';
$hasta = isset($_GET['hasta']) ? $_GET['hasta'] : '';

$where = '';
if ($desde && $hasta) {
    $where = "WHERE comp.fecha >= '$desde' AND comp.fecha <= '$hasta'";
}

$sql = "SELECT comp.id, comp.tipo, comp.serie, comp.numero, comp.fecha, comp.total, comp.estado, c.nombres as cliente, v.codigo as vendedor_codigo, v.nombres as vendedor_nombre
        FROM comprobantes comp
        LEFT JOIN clientes c ON comp.cliente_id = c.id
        LEFT JOIN pedidos p ON comp.pedido_id = p.id
        LEFT JOIN vendedores v ON p.vendedor_id = v.id
        $where
        ORDER BY comp.id DESC";
$resultado = $conn->query($sql);
?>

<div class="container my-3">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Comprobantes Emitidos</h3>
    <div class="d-flex gap-2">
      <button class="btn btn-outline-primary" onclick="mostrarFiltroComprobantes()">
        <i class="fas fa-filter"></i> Filtrar por fechas
      </button>
      <button class="btn btn-outline-success" id="btnImprimirComprobantes">
        <i class="fas fa-print"></i> Imprimir comprobantes
      </button>
    </div>
  </div>

  <div class="table-responsive" id="tablaComprobantes">
    <table class="table table-bordered table-hover align-middle">
      <thead class="table-light">
        <tr>
          <th><input type="checkbox" id="checkAllComprobantes"></th>
          <th>ID</th>
          <th>Tipo</th>
          <th>Serie-Número</th>
          <th>Fecha</th>
          <th>Cliente</th>
          <th>Vendedor</th>
          <th>Total</th>
          <th>Estado</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <?php 
        $hayResultados = false;
        while ($comp = $resultado->fetch_assoc()): 
          $hayResultados = true;
        ?>
        <tr>
          <td><input type="checkbox" class="checkComprobante" value="<?= $comp['id'] ?>"></td>
          <td><?= $comp['id'] ?></td>
          <td><?= ucfirst($comp['tipo']) ?></td>
          <td><?= $comp['serie'] . '-' . str_pad($comp['numero'], 6, '0', STR_PAD_LEFT) ?></td>
          <td><?php
            $fecha = $comp['fecha'];
            if ($fecha && $fecha !== '0000-00-00') {
              $dt = DateTime::createFromFormat('Y-m-d', substr($fecha, 0, 10));
              echo $dt ? $dt->format('d/m/y') : htmlspecialchars($fecha);
            } else {
              echo '-';
            }
          ?></td>
          <td><?= htmlspecialchars($comp['cliente']) ?></td>
          <td>
            <?php if ($comp['vendedor_codigo']): ?>
              <?= htmlspecialchars($comp['vendedor_codigo']) ?> - <?= htmlspecialchars($comp['vendedor_nombre']) ?>
            <?php else: ?>
              <span class="text-muted">Sin vendedor</span>
            <?php endif; ?>
          </td>
          <td><?= number_format($comp['total'], 2) ?></td>
          <td><?= ucfirst($comp['estado']) ?></td>
          <td>
            <button class="btn btn-info btn-sm" onclick="verDetalleComprobante(<?= $comp['id'] ?>)">Ver Detalle</button>
            <button class="btn btn-danger btn-sm" onclick="eliminarComprobante(<?= $comp['id'] ?>)">Eliminar</button>
            <button class="btn btn-warning btn-sm" onclick="anularComprobante(<?= $comp['id'] ?>)">Anular</button>
            <button class="btn btn-primary btn-sm" onclick="abrirModalEnviarComprobante(<?= $comp['id'] ?>, '<?= htmlspecialchars($comp['cliente'], ENT_QUOTES) ?>')">Enviar por correo</button>
          </td>
        </tr>
        <?php endwhile; ?>
        <?php if (!$hayResultados): ?>
        <tr>
          <td colspan="10" class="text-center text-muted">No hay comprobantes en este rango de fechas.</td>
        </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal filtro fechas -->
<div class="modal fade" id="modalFiltroComprobantes" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Filtrar Comprobantes por Fechas</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <label>Desde:</label>
        <input type="date" id="fechaDesde" class="form-control mb-2">
        <label>Hasta:</label>
        <input type="date" id="fechaHasta" class="form-control mb-2">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" onclick="filtrarComprobantes()">Filtrar</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/js/all.min.js"></script>
<script>
window.mostrarFiltroComprobantes = function() {
  // Obtener los valores actuales de la URL
  const params = new URLSearchParams(window.location.search);
  const desde = params.get('desde') || '';
  const hasta = params.get('hasta') || '';
  // Rellenar los inputs del modal
  document.getElementById('fechaDesde').value = desde;
  document.getElementById('fechaHasta').value = hasta;
  const modal = new bootstrap.Modal(document.getElementById('modalFiltroComprobantes'));
  modal.show();
};
window.filtrarComprobantes = function() {
  const desde = document.getElementById('fechaDesde').value;
  const hasta = document.getElementById('fechaHasta').value;
  window.location.href = 'vista_comprobantes.php?desde=' + encodeURIComponent(desde) + '&hasta=' + encodeURIComponent(hasta);
};
window.verDetalleComprobante = function(id) {
  fetch('detalle_comprobante.php?id=' + id)
    .then(res => res.text())
    .then(html => {
      let modal = document.getElementById('modalDetalleComprobante');
      if (!modal) {
        modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.id = 'modalDetalleComprobante';
        modal.tabIndex = -1;
        modal.innerHTML = '<div class="modal-dialog modal-lg"><div class="modal-content" id="contenidoDetalleComprobante"></div></div>';
        document.body.appendChild(modal);
      }
      document.getElementById('contenidoDetalleComprobante').innerHTML = html;
      const bsModal = new bootstrap.Modal(modal);
      bsModal.show();
    });
};

function eliminarComprobante(id) {
  if (!confirm('¿Seguro que deseas eliminar este comprobante?')) return;
  fetch('eliminar_comprobante.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + encodeURIComponent(id)
  })
  .then(res => res.text())
  .then(msg => {
    alert(msg);
    location.reload();
  });
}

function anularComprobante(id) {
  if (!confirm('¿Seguro que deseas anular este comprobante?')) return;
  fetch('anular_comprobante.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + encodeURIComponent(id)
  })
  .then(res => res.text())
  .then(msg => {
    alert(msg);
    // Recargar solo la tabla de comprobantes
    fetch(window.location.href)
      .then(res => res.text())
      .then(html => {
        const tempDiv = document.createElement('div');
        tempDiv.innerHTML = html;
        const nuevaTabla = tempDiv.querySelector('.table-responsive');
        if (nuevaTabla) {
          document.querySelector('.table-responsive').innerHTML = nuevaTabla.innerHTML;
        }
      });
  });
}

// fin script inline de vista
</script>
<script src="assets/js/imprimir_comprobantes.js"></script>
