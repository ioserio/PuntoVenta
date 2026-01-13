
// Agrupar todas las funciones de inventario en una sola función de inicialización
function inicializarEventosInventario() {
  // --- Imprimir inventarios seleccionados ---
  const btnImprimir = document.getElementById('btnImprimirInventarios');
  if (btnImprimir) {
    btnImprimir.addEventListener('click', function() {
      const seleccionados = Array.from(document.querySelectorAll('.check-inventario-realizado:checked')).map(cb => cb.dataset.id);
      if (seleccionados.length === 0) {
        alert('Seleccione al menos un inventario para imprimir.');
        return;
      }
      // Abrir una nueva ventana o pestaña para imprimir (puedes cambiar la URL según tu backend de PDF)
      window.open('imprimir_inventarios.php?ids=' + seleccionados.join(','), '_blank');
    });
  }
  // --- Checkbox selección de inventarios realizados ---
  const checkAll = document.getElementById('checkAllInventarios');
  const checkboxes = document.querySelectorAll('.check-inventario-realizado');
  if (checkAll && checkboxes.length) {
    checkAll.addEventListener('change', function() {
      checkboxes.forEach(cb => cb.checked = this.checked);
    });
    checkboxes.forEach(cb => {
      cb.addEventListener('change', function() {
        if (!this.checked) checkAll.checked = false;
        else if ([...checkboxes].every(c => c.checked)) checkAll.checked = true;
      });
    });
  }
  // Guardar inventario realizado
  const guardarInventario = () => {
    const btnGuardar = document.getElementById('btnGuardarInventario');
    if (!btnGuardar) return;
    const fecha = document.getElementById('fechaInventario').value;
    const detalles = [];
    document.querySelectorAll('.cantidad-fisica').forEach(input => {
      const id = input.dataset.id;
      const stock = parseInt(document.querySelector('.stock-real[data-id="' + id + '"]').textContent) || 0;
      const fisico = parseInt(input.value) || 0;
      const precio = parseFloat(input.getAttribute('data-precio')) || 0;
      if (input.value !== "") {
        detalles.push({
          producto_id: parseInt(id),
          stock_real: stock,
          cantidad_fisica: fisico,
          precio_unitario: precio
        });
      }
    });
    if (detalles.length === 0) {
      alert('Debes ingresar al menos una cantidad física.');
      return;
    }
    btnGuardar.disabled = true;
    fetch('guardar_inventario.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ fecha, detalles })
    })
    .then(r => r.json())
    .then(data => {
      btnGuardar.disabled = false;
      if (data.success) {
        // Cerrar el modal antes de recargar la pestaña
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalNuevoInventario'));
        if (modal) modal.hide();
        setTimeout(() => {
          if (typeof recargarTabVistaInventarios === 'function') {
            recargarTabVistaInventarios();
          } else {
            location.reload();
          }
        }, 300);
        alert('Inventario guardado correctamente.');
      } else {
        alert('Error al guardar: ' + (data.error || 'Error desconocido'));
      }
    })
    .catch(err => {
      btnGuardar.disabled = false;
      alert('Error de red: ' + err);
    });
  };
  window.guardarInventario = guardarInventario;
  // Enlazar el evento del botón Guardar Inventario si existe
  const btnGuardar = document.getElementById('btnGuardarInventario');
  if (btnGuardar) btnGuardar.onclick = guardarInventario;
  // Ver detalle y editar inventario
  window.verDetalleInventario = function(id) {
    fetch('detalle_inventario.php?id=' + id)
      .then(res => res.text())
      .then(html => {
        document.getElementById('contenidoDetalleInventario').innerHTML = html;
        // Cargar el JS de edición si no está cargado
        function inicializarDetalle() {
          if (typeof inicializarEdicionInventarioDetalle === 'function') {
            inicializarEdicionInventarioDetalle();
            // Mostrar el modal solo cuando todo esté listo
            const modal = new bootstrap.Modal(document.getElementById('modalDetalleInventario'));
            modal.show();
          } else {
            // Si aún no está cargado, cargar el script y reintentar
            var script = document.createElement('script');
            script.src = 'assets/js/inventario_detalle_edicion.js';
            script.onload = inicializarDetalle;
            document.body.appendChild(script);
          }
        }
        setTimeout(inicializarDetalle, 100);
      });
  };
}
function abrirModalNuevoInventario() {
  const modal = new bootstrap.Modal(document.getElementById('modalNuevoInventario'));
  modal.show();
  setTimeout(() => inicializarInventarioInputs(), 300); // Espera a que el modal esté visible
}


function inicializarInventarioInputs() {
  calcularTotalesInventario();
  // Solo manejar inputs de creación, nunca los de edición/detalle
  document.querySelectorAll('.cantidad-fisica').forEach(input => {
    input.addEventListener('input', function() {
      actualizarDiferenciaYTotales(this);
    });
  });
}

function actualizarDiferenciaYTotales(input) {
  const id = input.dataset.id;
  const stock = parseInt(document.querySelector('.stock-real[data-id="' + id + '"]').textContent) || 0;
  const fisico = parseInt(input.value) || 0;
  const precio = parseFloat(input.getAttribute('data-precio')) || 0;
  const dif = fisico - stock;
  const difCell = document.getElementById('dif-' + id);
  if (input.value === "") {
    difCell.textContent = '';
    difCell.className = 'diferencia';
    calcularTotalesInventario();
    return;
  }
  if (dif > 0) {
    difCell.textContent = 'Sobra (' + dif + ')';
    difCell.className = 'diferencia text-success';
  } else if (dif < 0) {
    difCell.textContent = 'Falta (' + Math.abs(dif) + ')';
    difCell.className = 'diferencia text-danger';
  } else {
    difCell.textContent = 'OK';
    difCell.className = 'diferencia text-primary';
  }
  calcularTotalesInventario();
}

function calcularTotalesInventario() {
  let totalSobra = 0;
  let totalFalta = 0;
  document.querySelectorAll('.cantidad-fisica').forEach(input => {
    const id = input.dataset.id;
    const stock = parseInt(document.querySelector('.stock-real[data-id="' + id + '"]').textContent) || 0;
    const fisico = parseInt(input.value) || 0;
    const precio = parseFloat(input.getAttribute('data-precio')) || 0;
    const dif = fisico - stock;
    if (input.value !== "") {
      if (dif > 0) totalSobra += dif * precio;
      if (dif < 0) totalFalta += Math.abs(dif) * precio;
    }
  });
  document.getElementById('totalSobra').textContent = totalSobra.toFixed(2);
  document.getElementById('totalFalta').textContent = totalFalta.toFixed(2);
}
