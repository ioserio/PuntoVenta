<?php
include 'conexion.php';

// Consultar ingresos ordenados por ID descendente
try {
    $ingresos = $conn->query("SELECT id, fecha, total FROM ingresos ORDER BY id DESC");
} catch (Exception $e) {
    die('Error al obtener ingresos: ' . $e->getMessage());
}
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h4>📦 Ingresos de Productos</h4>
  <button class="btn btn-primary" onclick="abrirModalIngreso()">➕ Nuevo Ingreso</button>
</div>

<table class="table table-bordered table-hover text-center">
  <thead class="table-dark">
    <tr>
      <th>ID Ingreso</th>
      <th>Fecha</th>
      <th>Total</th>
      <th>Acciones</th>
    </tr>
  </thead>
  <tbody>
    <?php while ($row = $ingresos->fetch_assoc()): ?>
      <tr id="fila-<?= $row['id'] ?>">
        <td><?= $row['id'] ?></td>
        <td><?= $row['fecha'] ?></td>
        <td><?= number_format($row['total'], 2) ?></td>
        <td>
          <!-- Botón Ver Detalle existente -->
          <button class="btn btn-sm btn-info" onclick="verDetalleIngreso(<?= $row['id'] ?>)">Ver Detalle</button>
          <!-- Nuevo botón Eliminar -->
          <button class="btn btn-sm btn-danger btnEliminarIngreso" data-id="<?= $row['id'] ?>">Eliminar</button>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<script>
// Listener para el botón Eliminar
document.addEventListener('click', function(e) {
    if (!e.target.classList.contains('btnEliminarIngreso')) return;
    const id = e.target.getAttribute('data-id');
    if (!confirm('¿Seguro que querés eliminar este ingreso?')) return;

    fetch('eliminar_ingreso.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id: id })
    })
    .then(res => res.json())
    .then(resp => {
        if (resp.success) {
            // Recargar la vista de ingresos
            cargarVista('vista_ingresos.php');
        } else {
            alert('Error al eliminar: ' + resp.error);
        }
    })
    .catch(err => {
        console.error(err);
        alert('Error de comunicación.');
    });
});
</script>

  <!-- Modal para nuevo ingreso de stock -->
  <div aria-hidden="true" class="modal fade" id="modalIngreso" tabindex="-1">
   <div class="modal-dialog modal-xl">
     🔄 CAMBIADO a XL
    <div class="modal-content" id="modalContenidoIngreso">
     <!-- Aquí se carga el formulario dinámicamente --> 
    </div>
   </div>
  </div>
  <!-- Modal para ver detalle de ingreso --> 
  <div class="modal fade" id="modalDetalleIngreso" tabindex="-1">
   <div class="modal-dialog modal-lg">
    <div class="modal-content" id="contenidoDetalleIngreso">
     <!-- Carga dinámica --> 
    </div>
   </div>
  </div>



