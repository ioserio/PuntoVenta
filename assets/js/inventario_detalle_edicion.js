// JS modular para edición y guardado de inventario realizado en el modal de detalle


function inicializarEdicionInventarioDetalle() {
  // --- Cálculo y eventos de diferencias y totales ---
  function actualizarDiferenciaYTotalesEdit(input) {
    const id = input.dataset.id;
    const stockCell = document.querySelector('.stock-real-edit[data-id="' + id + '"]');
    const stock = stockCell ? parseInt(stockCell.textContent) || 0 : 0;
    let fisico = input.value;
    if (fisico === null || fisico === undefined || fisico === "") fisico = 0;
    fisico = parseInt(fisico) || 0;
    const precio = parseFloat(input.getAttribute('data-precio')) || 0;
    const dif = fisico - stock;
    const difCell = document.getElementById('dif-edit-' + id);
    // Mostrar diferencia aunque el input esté vacío o deshabilitado
    if (dif > 0) {
      difCell.textContent = 'Sobra (' + dif + ') | S/ ' + (dif * precio).toFixed(2);
      difCell.className = 'diferencia-edit text-success';
    } else if (dif < 0) {
      difCell.textContent = 'Falta (' + Math.abs(dif) + ') | S/ ' + (Math.abs(dif) * precio).toFixed(2);
      difCell.className = 'diferencia-edit text-danger';
    } else {
      difCell.textContent = 'OK';
      difCell.className = 'diferencia-edit text-primary';
    }
    calcularTotalesInventarioEdit();
  }
  function calcularTotalesInventarioEdit() {
    let totalSobra = 0;
    let totalFalta = 0;
    document.querySelectorAll('.cantidad-fisica-edit').forEach(input => {
      const id = input.dataset.id;
      const stockCell = document.querySelector('.stock-real-edit[data-id="' + id + '"]');
      const stock = stockCell ? parseInt(stockCell.textContent) || 0 : 0;
      let fisico = input.value;
      if (fisico === null || fisico === undefined || fisico === "") fisico = 0;
      fisico = parseInt(fisico) || 0;
      const precio = parseFloat(input.getAttribute('data-precio')) || 0;
      const dif = fisico - stock;
      if (dif > 0) totalSobra += dif * precio;
      if (dif < 0) totalFalta += Math.abs(dif) * precio;
      const difCell = document.getElementById('dif-edit-' + id);
      if (difCell) {
        if (dif > 0) {
          difCell.textContent = 'Sobra (' + dif + ') | S/ ' + (dif * precio).toFixed(2);
          difCell.className = 'diferencia-edit text-success';
        } else if (dif < 0) {
          difCell.textContent = 'Falta (' + Math.abs(dif) + ') | S/ ' + (Math.abs(dif) * precio).toFixed(2);
          difCell.className = 'diferencia-edit text-danger';
        } else {
          difCell.textContent = 'OK';
          difCell.className = 'diferencia-edit text-primary';
        }
      }
    });
    const totalSobraElem = document.getElementById('totalSobraEdit');
    const totalFaltaElem = document.getElementById('totalFaltaEdit');
    if (totalSobraElem) totalSobraElem.textContent = totalSobra.toFixed(2);
    if (totalFaltaElem) totalFaltaElem.textContent = totalFalta.toFixed(2);
  }
  // --- Eventos de inputs y botones ---
  // Forzar el cálculo para todos los inputs, aunque estén deshabilitados o vacíos
  document.querySelectorAll('.cantidad-fisica-edit').forEach(input => {
    actualizarDiferenciaYTotalesEdit(input);
    input.addEventListener('input', function() {
      actualizarDiferenciaYTotalesEdit(this);
    });
  });
  // Asegurar que la columna Sobra/Falta se muestre siempre al abrir el modal
  calcularTotalesInventarioEdit();
  // Botón para habilitar edición
  const btnEditar = document.getElementById('btnEditarInventario');
  const btnGuardar = document.getElementById('btnGuardarCambiosInventario');
  if (btnEditar && btnGuardar) {
    btnEditar.onclick = function() {
      document.querySelectorAll('.cantidad-fisica-edit').forEach(inp => inp.disabled = false);
      btnEditar.classList.add('d-none');
      btnGuardar.classList.remove('d-none');
    };
    btnGuardar.onclick = function() {
      // --- Guardar cambios ---
      const form = document.getElementById('formEditarInventario');
      const inputs = form.querySelectorAll('.cantidad-fisica-edit');
      const detalles = [];
      inputs.forEach(input => {
        const id = input.dataset.id;
        const stockCell = document.querySelector('.stock-real-edit[data-id="' + id + '"]');
        const stock = stockCell ? parseInt(stockCell.textContent) || 0 : 0;
        const fisico = parseInt(input.value) || 0;
        const precio = parseFloat(input.getAttribute('data-precio')) || 0;
        detalles.push({
          producto_id: parseInt(id),
          stock_real: stock,
          cantidad_fisica: fisico,
          precio_unitario: precio
        });
      });
      const inventarioId = form.dataset.id;
      fetch('guardar_inventario.php?id=' + inventarioId, {
        method: 'PUT',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ detalles })
      })
      .then(r => r.json())
      .then(data => {
        if (data.success) {
          alert('Inventario modificado correctamente.');
          const modal = bootstrap.Modal.getInstance(document.getElementById('modalDetalleInventario'));
          if (modal) modal.hide();
          if (typeof recargarTabVistaInventarios === 'function') recargarTabVistaInventarios();
        } else {
          alert('Error al modificar: ' + (data.error || 'Error desconocido'));
        }
      })
      .catch(err => {
        alert('Error de red: ' + err);
      });
    };
  }
  // --- Eliminar inventario realizado ---
  window.eliminarInventarioRealizado = function(id) {
    if (!confirm('¿Seguro que deseas eliminar este inventario?')) return;
    fetch('eliminar_inventario.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'id=' + encodeURIComponent(id)
    })
    .then(res => res.text())
    .then(msg => {
      alert(msg);
      if (typeof recargarTabVistaInventarios === 'function') recargarTabVistaInventarios();
    });
  }


}
