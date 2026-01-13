</div>

<!-- Eliminado el script de eliminar desde la tabla principal -->
<?php
// vista_consolidados.php
include 'conexion.php';
// Obtener camiones
$camiones = $conn->query("SELECT * FROM camiones");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Consolidados de Carga</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Consolidados de Carga</h2>
    <div class="d-flex align-items-center mb-3 gap-2 justify-content-between">
      <button class="btn btn-primary" id="btnCrearConsolidado">Crear consolidado</button>
      <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary btn-sm" id="btnAbrirFiltroFecha">Filtrar por fecha</button>
        <button class="btn btn-outline-secondary btn-sm" id="btnQuitarFiltroConsolidados" style="display:none;">Quitar filtro</button>
      </div>
    </div>
    <!-- Modal filtro fecha -->
    <div class="modal fade" id="modalFiltroFecha" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Filtrar consolidados por fecha</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            <input type="date" id="inputFechaFiltro" class="form-control" required>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary" id="btnAplicarFiltroFecha">Aceptar</button>
          </div>
        </div>
      </div>
    </div>
    <div id="tablaConsolidados"></div>
    <!-- Modal Detalle Consolidado -->
    <!-- Modal Detalle Comprobante -->
    <div class="modal fade" id="modalDetalleComprobante" tabindex="-1" aria-hidden="true" style="z-index:1080;">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Detalle del Comprobante</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body" id="modalDetalleComprobanteBody">
            <!-- Aquí se carga el detalle del comprobante -->
          </div>
        </div>
      </div>
    </div>
    <div class="modal fade" id="modalDetalleConsolidado" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Detalle del Consolidado</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            <div id="detalleConsolidadoInfo">
              <div class="mb-2"><b>Cantidad de comprobantes:</b> <span id="cantidadComprobantes">0</span></div>
              <div class="mb-2"><b>Suma total (S/):</b> <span id="sumaComprobantes">0.00</span></div>
            </div>
            <table class="table table-bordered table-sm" id="tablaDetalleComprobantes">
              <thead>
                <tr>
                  <th>ID</th><th>Tipo</th><th>Serie</th><th>Número</th><th>Cliente</th><th>Total (S/)</th><th>Fecha</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-danger" id="btnEliminarConsolidado" data-id="">Eliminar consolidado</button>
          </div>
        </div>
      </div>
    </div>
</div>


<!-- Modal crear consolidado -->
<div class="modal fade" id="modalCrearConsolidado" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formCrearConsolidado">
        <div class="modal-header align-items-start">
          <h5 class="modal-title">Crear consolidado de carga</h5>
          <div class="ms-auto" style="min-width:180px;">
            <label class="mb-1"><b>Fecha:</b></label>
            <input type="date" id="fechaConsolidado" name="fecha" class="form-control form-control-sm" required>
          </div>
          <button type="button" class="btn-close ms-2" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label><b>Camiones seleccionados:</b></label>
            <div id="camionesSeleccionados" class="mb-2"></div>
            <button type="button" class="btn btn-outline-primary btn-sm" id="btnAbrirSelectorCamiones">
              Agregar camión
            </button>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Generar consolidado</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal secundario para seleccionar camiones -->
<div class="modal fade" id="modalSelectorCamiones" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Selecciona camiones</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">
        <form id="formSelectorCamiones">
          <div class="list-group">
                <?php $camiones->data_seek(0); while($c = $camiones->fetch_assoc()): ?>
                  <label class="list-group-item">
                    <input type="checkbox" class="form-check-input me-1" name="camion" value="<?= $c['id'] ?>">
                    Camión N° <?= htmlspecialchars($c['codigo_camion']) ?>
                  </label>
                <?php endwhile; ?>
          </div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="btnSeleccionarCamiones">Seleccionar</button>
      </div>
    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Modal para mostrar el PDF de planilla consolidado -->
<div class="modal fade" id="modalPlanillaPDF" tabindex="-1" aria-labelledby="modalPlanillaPDFLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl" style="max-width:90vw;">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalPlanillaPDFLabel">Planilla Consolidado (PDF)</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body" style="height:80vh;">
        <iframe id="iframePlanillaPDF" src="" style="width:100%;height:100%;border:none;"></iframe>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>

<script>
// Delegación para los botones de imprimir planilla PDF (funciona con recarga AJAX)
document.addEventListener('click', function(e) {
  if (e.target && e.target.classList.contains('imprimir-planilla')) {
    var id = e.target.getAttribute('data-id');
    var url = 'planilla_consolidados_pdf.php?id=' + encodeURIComponent(id);
    document.getElementById('iframePlanillaPDF').src = url;
    var modal = new bootstrap.Modal(document.getElementById('modalPlanillaPDF'));
    modal.show();
  }
});
</script>
</body>
</html>
