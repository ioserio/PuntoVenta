// assets/js/imprimir_comprobantes.js
// Lógica para imprimir comprobantes seleccionados

function imprimirComprobantesSeleccionados() {
  const checks = document.querySelectorAll('.checkComprobante:checked');
  if (checks.length === 0) {
    alert('Selecciona al menos un comprobante para imprimir.');
    return;
  }
  const ids = Array.from(checks).map(chk => chk.value);
  const url = 'imprimir_ticket_comprobantes.php?ids=' + encodeURIComponent(ids.join(','));
  window.open(url, '_blank');
}

// Para usar: llamar imprimirComprobantesSeleccionados() desde el evento deseado
