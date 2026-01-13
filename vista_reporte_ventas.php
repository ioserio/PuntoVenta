<?php
// vista_reporte_ventas.php
?>
<div class="container mt-4">
  <h2>Reporte de Ventas</h2>
  <button class="btn btn-success mb-3" id="btnAbrirModalReporteVentas">Exportar ventas a Excel (.xlsx)</button>

  <!-- Modal para rango de fechas del reporte de ventas -->
  <div class="modal fade" id="modalReporteVentas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="get" action="reporte_ventas.php" target="_blank">
          <div class="modal-header">
            <h5 class="modal-title">Exportar reporte de ventas a Excel (.xlsx)</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="inicio" class="form-label">Desde:</label>
              <input type="date" class="form-control" name="inicio" id="inicio" required>
            </div>
            <div class="mb-3">
              <label for="fin" class="form-label">Hasta:</label>
              <input type="date" class="form-control" name="fin" id="fin" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Descargar Excel (.xlsx)</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <hr class="my-4">
  <h2>Reporte de Ventas Detallado</h2>
  <button class="btn btn-success mb-3" id="btnAbrirModalReporteVentasDetallado">Exportar ventas detalladas a Excel (.xlsx)</button>

  <!-- Modal para rango de fechas del reporte de ventas detallado -->
  <div class="modal fade" id="modalReporteVentasDetallado" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="get" action="reporte_ventas_detallado.php" target="_blank">
          <div class="modal-header">
            <h5 class="modal-title">Exportar reporte de ventas detallado a Excel (.xlsx)</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label for="inicio_det" class="form-label">Desde:</label>
              <input type="date" class="form-control" name="inicio" id="inicio_det" required>
            </div>
            <div class="mb-3">
              <label for="fin_det" class="form-label">Hasta:</label>
              <input type="date" class="form-control" name="fin" id="fin_det" required>
            </div>
          </div>
          <div class="modal-footer">
            <button type="submit" class="btn btn-success">Descargar Excel (.xlsx)</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
