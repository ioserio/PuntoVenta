// assets/js/comprobantes_checkall.js
// Funcionalidad para seleccionar/deseleccionar todos los comprobantes
function inicializarCheckAllComprobantes() {
  const checkAll = document.getElementById('checkAllComprobantes');
  if (checkAll) {
    checkAll.addEventListener('change', function() {
      document.querySelectorAll('.checkComprobante').forEach(cb => {
        cb.checked = checkAll.checked;
      });
    });
  }
}
// Puedes llamarla así:
// document.addEventListener('DOMContentLoaded', inicializarCheckAllComprobantes);
