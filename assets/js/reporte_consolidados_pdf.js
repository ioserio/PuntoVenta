// assets/js/reporte_consolidados.js
function inicializarEventosReporteConsolidadospdf() {
  // Botón para planilla PDF
  var btnPlanilla = document.getElementById('btnExportarPlanillaPDF');
  if (btnPlanilla) {
    btnPlanilla.addEventListener('click', function() {
      var modal = new bootstrap.Modal(document.getElementById('modalExportarPDF'));
      modal.show();
      // Marcar modo planilla
      document.getElementById('modalExportarPDF').dataset.modo = 'planilla';
    });
  }

  // Botón para consolidado general PDF (productos por camión)
  var btnGeneral = document.getElementById('btnReporteGeneralPDF');
  if (btnGeneral) {
    btnGeneral.addEventListener('click', function() {
      var modal = new bootstrap.Modal(document.getElementById('modalExportarPDF'));
      modal.show();
      // Marcar modo consolidado
      document.getElementById('modalExportarPDF').dataset.modo = 'general';
      // Cambiar título temporalmente
      var lbl = document.getElementById('modalExportarPDFLabel');
      if (lbl) lbl.dataset.original = lbl.textContent, lbl.textContent = 'Exportar consolidado general en PDF';
    });
  }
  // Botón para consolidado general Excel (productos por camión)
  var btnGeneralXls = document.getElementById('btnReporteGeneralExcel');
  if (btnGeneralXls) {
    btnGeneralXls.addEventListener('click', function () {
      var modal = new bootstrap.Modal(document.getElementById('modalExportarPDF'));
      modal.show();
      document.getElementById('modalExportarPDF').dataset.modo = 'general_excel';
      var lbl = document.getElementById('modalExportarPDFLabel');
      if (lbl) lbl.dataset.original = lbl.textContent, lbl.textContent = 'Exportar consolidado general en Excel';
    });
  }
  // Botón para consolidado general (Total) PDF
  var btnGeneralTotalPdf = document.getElementById('btnReporteGeneralTotalPDF');
  if (btnGeneralTotalPdf) {
    btnGeneralTotalPdf.addEventListener('click', function () {
      var modal = new bootstrap.Modal(document.getElementById('modalExportarPDF'));
      modal.show();
      document.getElementById('modalExportarPDF').dataset.modo = 'general_total';
      var lbl = document.getElementById('modalExportarPDFLabel');
      if (lbl) lbl.dataset.original = lbl.textContent, lbl.textContent = 'Exportar consolidado total en PDF';
    });
  }
  // Botón para consolidado general (Total) Excel
  var btnGeneralTotalXls = document.getElementById('btnReporteGeneralTotalExcel');
  if (btnGeneralTotalXls) {
    btnGeneralTotalXls.addEventListener('click', function () {
      var modal = new bootstrap.Modal(document.getElementById('modalExportarPDF'));
      modal.show();
      document.getElementById('modalExportarPDF').dataset.modo = 'general_total_excel';
      var lbl = document.getElementById('modalExportarPDFLabel');
      if (lbl) lbl.dataset.original = lbl.textContent, lbl.textContent = 'Exportar consolidado total en Excel';
    });
  }
  var form = document.getElementById('formExportarPDF');
  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      var fecha = document.getElementById('pdf_fecha').value;
      var camiones = Array.from(document.querySelectorAll('input[name="camiones[]"]:checked')).map(function(cb){ return cb.value; });
      if (!fecha || camiones.length === 0) {
        alert('Seleccione una fecha y al menos un camión.');
        return;
      }
      // Elegir endpoint según el modo del modal
      var modo = document.getElementById('modalExportarPDF').dataset.modo || 'planilla';
  var endpoint = 'planilla_consolidados_pdf.php';
  if (modo === 'general') endpoint = 'reporte_consolidado_general_pdf.php';
  if (modo === 'general_excel') endpoint = 'reporte_consolidado_general_excel.php';
  if (modo === 'general_total') endpoint = 'reporte_consolidado_general_total_pdf.php';
  if (modo === 'general_total_excel') endpoint = 'reporte_consolidado_general_total_excel.php';
      var url = endpoint + '?fecha=' + encodeURIComponent(fecha) + '&camiones=' + encodeURIComponent(camiones.join(','));
      window.open(url, '_blank');
      var modalEl = document.getElementById('modalExportarPDF');
      var instance = bootstrap.Modal.getInstance(modalEl);
      if (instance) instance.hide();
      // Restaurar título si se cambió
      var lbl = document.getElementById('modalExportarPDFLabel');
      if (lbl && lbl.dataset.original) { lbl.textContent = lbl.dataset.original; delete lbl.dataset.original; }
    });
  }

  // Restaurar estado al cerrar el modal manualmente
  var modalEl = document.getElementById('modalExportarPDF');
  if (modalEl) {
    modalEl.addEventListener('hidden.bs.modal', function(){
      modalEl.dataset.modo = 'planilla';
      var lbl = document.getElementById('modalExportarPDFLabel');
      if (lbl && lbl.dataset.original) { lbl.textContent = lbl.dataset.original; delete lbl.dataset.original; }
    });
  }
}
