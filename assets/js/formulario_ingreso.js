// 📁 formulario_ingreso.js

function abrirModalIngreso() {
  fetch('formulario_ingreso_modal.php')
    .then(res => res.text())
    .then(html => {
      // 🔽 Insertar el HTML del formulario en el modal
      document.getElementById('modalContenidoIngreso').innerHTML = html;

      // ✅ Ahora que el formulario existe en el DOM, podemos configurar eventos
      configurarFormularioIngreso();

      // 🔽 Mostrar el modal
      const modal = new bootstrap.Modal(document.getElementById('modalIngreso'));
      modal.show();
    });
}

function configurarFormularioIngreso() {
  const form = document.getElementById('formIngreso');
  const productoSelect = document.getElementById('ingreso-producto');
  const cantidadInput = document.getElementById('ingreso-cantidad');
  const fechaInput = document.getElementById('ingreso-fecha');
  const tabla = document.getElementById('tablaIngresoProductos');
  const btnAgregar = document.getElementById('btnAgregarProducto');

  if (!form || !productoSelect || !cantidadInput || !fechaInput || !tabla || !btnAgregar) {
    console.warn("⛔ Elementos del formulario no encontrados.");
    return;
  }

  // Establecer fecha actual por defecto
  fechaInput.value = new Date().toISOString().split('T')[0];

  const productosAgregados = [];

  btnAgregar.addEventListener('click', () => {
  const id = productoSelect.value;
  const nombre = productoSelect.options[productoSelect.selectedIndex].text;
  const cantidad = parseInt(cantidadInput.value);
  const precio = parseFloat(productoSelect.options[productoSelect.selectedIndex].getAttribute('data-precio')) || 0;

  if (!id || isNaN(cantidad) || cantidad <= 0) {
    alert("⚠️ Seleccione un producto válido y cantidad mayor a 0.");
    return;
  }

  productosAgregados.push({ id, nombre, cantidad, precio });
  actualizarTabla();
  cantidadInput.value = '';
  productoSelect.selectedIndex = 0;
});

  function actualizarTabla() {
    tabla.innerHTML = '';
    productosAgregados.forEach((prod, index) => {
      const row = document.createElement('tr');
      row.innerHTML = `
        <td>${prod.nombre}</td>
        <td>${prod.cantidad}</td>
        <td>
          <button class="btn btn-danger btn-sm" onclick="eliminarProducto(${index})">🗑️</button>
        </td>
      `;
      tabla.appendChild(row);
    });
  }

  window.eliminarProducto = function(index) {
    productosAgregados.splice(index, 1);
    actualizarTabla();
  };

  form.addEventListener('submit', function(e) {
    e.preventDefault();

    if (productosAgregados.length === 0) {
      alert("⚠️ Agrega al menos un producto.");
      return;
    }

    const formData = new FormData();
    formData.append('fecha', fechaInput.value);
    formData.append('productos', JSON.stringify(productosAgregados));

    fetch('guardar_ingreso_multiple.php', {
        method: 'POST',
        body: formData
    })
    .then(r => r.text())
    .then(msg => {
      alert(msg);

      // Cerrar el modal de ingreso
      const modal = bootstrap.Modal.getInstance(document.getElementById('modalIngreso'));
      modal.hide();

      // Esperar a que el modal se cierre y recargar solo la vista de ingresos
      setTimeout(() => {
        if (typeof recargarTabVistaIngresos === "function") recargarTabVistaIngresos();
      }, 300);
    })
    .catch(err => {
      console.error("❌ Error al guardar el ingreso:", err);
      alert("❌ Ocurrió un error al registrar el ingreso.");
    });
  });
}


function verDetalleIngreso(id) {
  fetch('detalle_ingreso.php?id=' + id)
    .then(r => r.text())
    .then(html => {
      document.getElementById('contenidoDetalleIngreso').innerHTML = html;
      const modal = new bootstrap.Modal(document.getElementById('modalDetalleIngreso'));
      modal.show();
    });
}

// Para eliminar un ingreso
document.addEventListener('DOMContentLoaded', () => {
  const cont = document.getElementById('mainContent');
  if (!cont) return;

  cont.addEventListener('click', async e => {
    const btnDel = e.target.closest('button.btnEliminarIngreso');
    if (btnDel) {
      const id = btnDel.dataset.id;
      console.log('Click en eliminar ingreso');
      if (!confirm('¿Seguro que deseas eliminar este ingreso?')) return;
      // Tu lógica de fetch para eliminar aquí
      try {
        const res = await fetch('eliminar_ingreso.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id })
        });
        const text = await res.text();
        let json;
        try {
          json = JSON.parse(text);
        } catch {
          alert('Error en la respuesta del servidor:\n' + text);
          return;
        }
        if (json.success) {
          // Recargar solo la pestaña de ingresos:
          if (typeof recargarTabVistaIngresos === "function") recargarTabVistaIngresos();
        } else {
          alert('Error al eliminar: ' + json.error);
        }
      } catch (err) {
        alert('Error de comunicación o red: ' + err.message);
      }
      return;
    }

    // Caso Ver Detalle
    const btnVer = e.target.closest('button.btnVerDetalle');
    if (btnVer) {
      verDetalleIngreso(btnVer.dataset.id);
    }
  });
});
