// assets/js/reporte_resumen_camiones_pdf.js
function inicializarEventosReporteResumenCamionesPDF() {
  var btn = document.getElementById('btnExportarResumenPDF');
  if (btn) {
    btn.addEventListener('click', function() {
      var modal = new bootstrap.Modal(document.getElementById('modalExportarResumenPDF'));
      modal.show();
    });
  }
  var form = document.getElementById('formExportarResumenPDF');
  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      var fecha = document.getElementById('resumen_pdf_fecha').value;
      var camiones = Array.from(document.querySelectorAll('input[name="resumen_camiones[]"]:checked')).map(function(cb){ return cb.value; });
      if (!fecha || camiones.length === 0) {
        alert('Seleccione una fecha y al menos un camión.');
        return;
      }
      var url = 'reporte_resumen_camiones_pdf.php?fecha=' + encodeURIComponent(fecha) + '&camiones=' + encodeURIComponent(camiones.join(','));
      window.open(url, '_blank');
      bootstrap.Modal.getInstance(document.getElementById('modalExportarResumenPDF')).hide();
    });
  }
}

document.addEventListener('DOMContentLoaded', inicializarEventosReporteResumenCamionesPDF);
