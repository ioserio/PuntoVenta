// assets/js/reporte_ventas.js
// Ahora el backend exporta Excel (.xlsx) nativo
function inicializarEventosReporteVentas() {
  var btn = document.getElementById('btnAbrirModalReporteVentas');
  if (btn) {
    btn.addEventListener('click', function() {
      var modal = new bootstrap.Modal(document.getElementById('modalReporteVentas'));
      modal.show();
    });
  }
  var btnDet = document.getElementById('btnAbrirModalReporteVentasDetallado');
  if (btnDet) {
    btnDet.addEventListener('click', function() {
      var modal = new bootstrap.Modal(document.getElementById('modalReporteVentasDetallado'));
      modal.show();
    });
  }
}
