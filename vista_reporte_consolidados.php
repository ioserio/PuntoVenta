<!-- Modal para exportar planilla PDF -->
<div class="modal fade" id="modalExportarPDF" tabindex="-1" aria-labelledby="modalExportarPDFLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formExportarPDF">
        <div class="modal-header">
          <h5 class="modal-title" id="modalExportarPDFLabel">Exportar planilla en PDF</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="pdf_fecha" class="form-label">Fecha:</label>
            <input type="date" class="form-control" name="fecha" id="pdf_fecha" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Camiones:</label>
            <div id="contenedorCheckboxCamionesPDF">
              <?php 
                include 'conexion.php';
                $res = $conn->query("SELECT id, codigo_camion, placa FROM camiones ORDER BY codigo_camion");
                while($row = $res->fetch_assoc()): ?>
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="camiones[]" value="<?= $row['id'] ?>" id="pdf_camion_<?= $row['id'] ?>">
                    <label class="form-check-label" for="pdf_camion_<?= $row['id'] ?>">
                      N° <?= htmlspecialchars($row['codigo_camion']) ?> (<?= htmlspecialchars($row['placa']) ?>)
                    </label>
                  </div>
                <?php endwhile; ?>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-danger">Exportar PDF</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php
// vista_reporte_consolidados.php
?>
<div class="container mt-4">
  <h2>Reporte consolidado de carga General</h2>
  <button class="btn btn-success mb-3" id="btnReporteGeneralExcel">Exportar Excel</button>
  <button class="btn btn-danger mb-3 ms-2" id="btnReporteGeneralPDF">Exportar PDF</button>
  <hr class="my-4">
  <h2>Reporte consolidado de carga General (Total)</h2>
  <button class="btn btn-success mb-3" id="btnReporteGeneralTotalExcel">Exportar Excel</button>
  <button class="btn btn-danger mb-3 ms-2" id="btnReporteGeneralTotalPDF">Exportar PDF</button>
  <hr class="my-4">
  <h2>Planilla de Camión</h2>
  <button class="btn btn-success mb-3" id="btnAbrirModalReporteConsolidados">Exportar Excel</button>
  <button class="btn btn-danger mb-3 ms-2" id="btnExportarPlanillaPDF">Exportar PDF</button>

  <hr class="my-4">
  <div class="mt-4">
    <h2>Resumen de camiones</h2>
<button class="btn btn-success mb-3" id="btnExportarResumenExcel">Exportar Excel</button>
<button class="btn btn-danger mb-3 ms-2" id="btnExportarResumenPDF">Exportar PDF</button>
</div>


<!-- Modal para exportar resumen PDF -->
<div class="modal fade" id="modalExportarResumenPDF" tabindex="-1" aria-labelledby="modalExportarResumenPDFLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formExportarResumenPDF">
        <div class="modal-header">
          <h5 class="modal-title" id="modalExportarResumenPDFLabel">Exportar Resumen de Camiones en PDF</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="resumen_pdf_fecha" class="form-label">Fecha</label>
            <input type="date" class="form-control" id="resumen_pdf_fecha" name="resumen_pdf_fecha" required>
          </div>
          <div class="mb-2">
            <label class="form-label">Camiones</label>
            <div id="contenedor_camiones_resumen">
              <?php
              $q = $conn->query("SELECT id, codigo_camion FROM camiones ORDER BY codigo_camion");
              while($row = $q->fetch_assoc()): ?>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="resumen_camiones[]" value="<?= $row['id'] ?>" id="camion_resumen_<?= $row['id'] ?>">
                  <label class="form-check-label" for="camion_resumen_<?= $row['id'] ?>">
                    <?= htmlspecialchars($row['codigo_camion']) ?>
                  </label>
                </div>
              <?php endwhile; ?>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">Exportar PDF</button>
        </div>
      </form>
    </div>
  </div>
</div>
<!-- Enlaza el JS externo para el resumen PDF -->
<script src="assets/js/reporte_resumen_camiones_pdf.js"></script>
<script src="assets/js/reporte_consolidados_pdf.js"></script>
  </div>

  <!-- Modal para rango de fechas del reporte de consolidados -->
  <div class="modal fade" id="modalReporteConsolidados" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <form method="get" action="reporte_consolidados.php" target="_blank">
          <div class="modal-header">
            <h5 class="modal-title">Exportar planilla de camión a Excel (.xlsx)</h5>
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
            <button type="submit" class="btn btn-success">Exportar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Modal para rango de fechas del resumen en Excel -->
<div class="modal fade" id="modalExportarResumenExcel" tabindex="-1" aria-labelledby="modalExportarResumenExcelLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="formExportarResumenExcel">
        <div class="modal-header">
          <h5 class="modal-title" id="modalExportarResumenExcelLabel">Exportar Resumen de Camiones en Excel</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="excel_inicio" class="form-label">Desde:</label>
            <input type="date" class="form-control" name="excel_inicio" id="excel_inicio" required>
          </div>
          <div class="mb-3">
            <label for="excel_fin" class="form-label">Hasta:</label>
            <input type="date" class="form-control" name="excel_fin" id="excel_fin" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-success">Exportar Excel</button>
        </div>
      </form>
    </div>
  </div>
</div>
