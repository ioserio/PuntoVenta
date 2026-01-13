// assets/js/reporte_consolidados.js
function inicializarEventosReporteConsolidados() {
  var btn = document.getElementById('btnAbrirModalReporteConsolidados');
  if (btn) {
    btn.addEventListener('click', function() {
      var modal = new bootstrap.Modal(document.getElementById('modalReporteConsolidados'));
      modal.show();
    });
  }
}
