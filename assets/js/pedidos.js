// --- Facturación en lote y selección múltiple ---

// Inicialización global para pestañas dinámicas y carga directa

window.inicializarEventosPedidos = function() {
  // --- Checkbox selección múltiple de pedidos ---
  const tabla = document.getElementById('tablaPedidos');
  const chkTodos = document.getElementById('chkTodosPedidos');
  if (chkTodos && tabla) {
    chkTodos.onclick = function() {
      const checks = tabla.querySelectorAll('.chkPedidoLote');
      checks.forEach(chk => {
        if (!chk.disabled) chk.checked = chkTodos.checked;
      });
    };
    tabla.addEventListener('change', function(e) {
      if (e.target.classList.contains('chkPedidoLote')) {
        const checks = tabla.querySelectorAll('.chkPedidoLote');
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
  if (tabla2) {
    // Selección múltiple con Alt+Fin
    document.addEventListener('keydown', function(e) {
      if (e.altKey && (e.key === 'End' || e.key === 'Fin')) {
        const checkboxes = Array.from(tabla2.querySelectorAll('.chkPedidoLote'));
        const active = document.activeElement;
        const current = checkboxes.indexOf(active);
        if (current !== -1) {
          for (let i = current; i < checkboxes.length; i++) {
            checkboxes[i].checked = true;
          }
          e.preventDefault();
        }
      }
    });
    // Guardar el último checkbox seleccionado con click
    tabla2.addEventListener('click', function(e) {
      if (e.target.classList.contains('chkPedidoLote')) {
        lastChecked = Array.from(tabla2.querySelectorAll('.chkPedidoLote')).indexOf(e.target);
      }
    });
  }
  if (btnLote) {
    btnLote.addEventListener('click', function() {
      const seleccionados = Array.from(document.querySelectorAll('.chkPedidoLote:checked')).map(chk => chk.value);
      if (seleccionados.length === 0) {
        alert('Selecciona al menos un pedido para facturar en lote.');
        return;
      }
      // Pedir fecha para todos
      const modal = new bootstrap.Modal(document.getElementById('modalFechaFacturacion'));
      document.getElementById('inputFechaFacturacion').value = new Date().toISOString().split('T')[0];
      modal.show();
      // Sobrescribir el evento del botón para facturar en lote
      const btnFacturarConFecha = document.getElementById('btnFacturarConFecha');
      btnFacturarConFecha.onclick = function() {
        const fecha = document.getElementById('inputFechaFacturacion').value;
        const chkEnviar = document.getElementById('chkEnviarEmailLote');
        const emailLote = document.getElementById('inputEmailLote');
        if (!fecha) {
          alert('Selecciona una fecha.');
          return;
        }
        let params = 'pedido_id=' + encodeURIComponent(seleccionados.join(",")) + '&fecha=' + encodeURIComponent(fecha) + '&lote=1';
        if (chkEnviar && chkEnviar.checked) {
          if (!emailLote || !emailLote.value) {
            alert('Ingresa un correo para enviar los tickets.');
            return;
          }
          params += '&enviar_email=1&email=' + encodeURIComponent(emailLote.value);
        }
        modal.hide();
        fetch('facturar_pedido.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: params
        })
        .then(res => res.text())
        .then(msg => {
          alert(msg);
          if (typeof loadPHPContent === 'function') {
            loadPHPContent('vista_pedidos.php');
          } else if (typeof recargarTabVistaPedidos === 'function') {
            recargarTabVistaPedidos();
          }
        })
        .catch(err => {
          alert('❌ Error al facturar: ' + err.message);
        });
      };
    });
  }
};

// Inicialización global para pestañas dinámicas
if (document.getElementById('tablaPedidos')) {
  window.inicializarEventosPedidos();
}
window.inicializarEventosPedidos = function() {
  const tabla = document.getElementById('tablaPedidos');
  const btnLote = document.getElementById('btnFacturarLote');
  let lastChecked = null;
  if (tabla) {
    tabla.addEventListener('click', function(e) {
      if (e.target.classList.contains('chkPedidoLote')) {
        if (e.shiftKey) {
          // Selección múltiple con Shift+Fin
          const checkboxes = Array.from(tabla.querySelectorAll('.chkPedidoLote'));
          const current = checkboxes.indexOf(e.target);
          if (current !== -1 && lastChecked !== null) {
            let start = Math.min(lastChecked, current);
            let end = Math.max(lastChecked, current);
            for (let i = start; i <= end; i++) {
              checkboxes[i].checked = true;
            }
          }
        }
        lastChecked = Array.from(tabla.querySelectorAll('.chkPedidoLote')).indexOf(e.target);
      }
    });
  }
  if (btnLote) {
    btnLote.addEventListener('click', function() {
      const seleccionados = Array.from(document.querySelectorAll('.chkPedidoLote:checked')).map(chk => chk.value);
      if (seleccionados.length === 0) {
        alert('Selecciona al menos un pedido para facturar en lote.');
        return;
      }
      // Pedir fecha para todos
      const modal = new bootstrap.Modal(document.getElementById('modalFechaFacturacion'));
      document.getElementById('inputFechaFacturacion').value = new Date().toISOString().split('T')[0];
      modal.show();
      // Sobrescribir el evento del botón para facturar en lote
      const btnFacturarConFecha = document.getElementById('btnFacturarConFecha');
      btnFacturarConFecha.onclick = function() {
        const fecha = document.getElementById('inputFechaFacturacion').value;
        const chkEnviar = document.getElementById('chkEnviarEmailLote');
        const emailLote = document.getElementById('inputEmailLote');
        if (!fecha) {
          alert('Selecciona una fecha.');
          return;
        }
        let params = 'pedido_id=' + encodeURIComponent(seleccionados.join(",")) + '&fecha=' + encodeURIComponent(fecha) + '&lote=1';
        if (chkEnviar && chkEnviar.checked) {
          if (!emailLote || !emailLote.value) {
            alert('Ingresa un correo para enviar los tickets.');
            return;
          }
          params += '&enviar_email=1&email=' + encodeURIComponent(emailLote.value);
        }
        modal.hide();
        fetch('facturar_pedido.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: params
        })
        .then(res => res.text())
        .then(msg => {
          alert(msg);
          if (typeof loadPHPContent === 'function') {
            loadPHPContent('vista_pedidos.php');
          } else if (typeof recargarTabVistaPedidos === 'function') {
            recargarTabVistaPedidos();
          }
        })
        .catch(err => {
          alert('❌ Error al facturar: ' + err.message);
        });
      };
    });
  }
};

