// assets/js/reporte_resumen_camiones_excel.js
function inicializarEventosReporteResumenCamionesExcel() {
  var btn = document.getElementById('btnExportarResumenExcel');
  if (btn) {
    btn.addEventListener('click', function() {
      var modal = new bootstrap.Modal(document.getElementById('modalExportarResumenExcel'));
      modal.show();
    });
  }
  var form = document.getElementById('formExportarResumenExcel');
  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      var inicio = document.getElementById('excel_inicio').value;
      var fin = document.getElementById('excel_fin').value;
      if (!inicio || !fin) {
        alert('Seleccione el rango de fechas.');
        return;
      }
      var url = 'reporte_resumen_camiones_excel.php?inicio=' + encodeURIComponent(inicio) + '&fin=' + encodeURIComponent(fin);
      window.open(url, '_blank');
      bootstrap.Modal.getInstance(document.getElementById('modalExportarResumenExcel')).hide();
    });
  }
}

document.addEventListener('DOMContentLoaded', inicializarEventosReporteResumenCamionesExcel);
