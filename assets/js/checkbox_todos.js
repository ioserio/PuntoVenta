// JS para selección múltiple de checkboxes en tablas (reutilizable)
function inicializarCheckboxTodos({
  tablaId = 'tablaPedidos',
  checkAllId = 'chkTodosPedidos',
  checkItemClass = 'chkPedidoLote'
} = {}) {
  const tabla = document.getElementById(tablaId);
  const chkTodos = document.getElementById(checkAllId);
  if (!tabla || !chkTodos) return;
  chkTodos.onclick = function() {
    const checks = tabla.querySelectorAll('.' + checkItemClass);
    checks.forEach(chk => {
      if (!chk.disabled) chk.checked = chkTodos.checked;
    });
  };
  tabla.addEventListener('change', function(e) {
    if (e.target.classList.contains(checkItemClass)) {
      const checks = tabla.querySelectorAll('.' + checkItemClass);
      const allChecked = Array.from(checks).every(chk => chk.checked || chk.disabled);
      const noneChecked = Array.from(checks).every(chk => !chk.checked || chk.disabled);
      if (allChecked) {
        chkTodos.checked = true;
        chkTodos.indeterminate = false;
      } else if (noneChecked) {
        chkTodos.checked = false;
        chkTodos.indeterminate = false;
      } else {
        chkTodos.checked = false;
        chkTodos.indeterminate = true;
      }
    }
  });
}
window.inicializarCheckboxTodos = inicializarCheckboxTodos;
if (!window.tabs) window.tabs = {};
window.tabs.inicializarCheckboxTodos = inicializarCheckboxTodos;
