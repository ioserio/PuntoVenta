// assets/js/vendedores_rutas.js
function inicializarEventosAsignarRutasVendedores() {
  const tabla = document.getElementById('tablaVendedores');
  if (tabla) {
    tabla.querySelectorAll('tbody tr[data-id]').forEach(fila => {
      fila.addEventListener('dblclick', function(e) {
        const modalEl = document.getElementById('modalAsignarRutasVendedor');
        if (!modalEl) return; // Solo ejecutar si el modal existe en la vista
        const vendedorId = this.getAttribute('data-id');
        document.getElementById('vendedor_id').value = vendedorId;
        document.getElementById('tituloModalAsignarRutasVendedor').textContent = `Asignar rutas al vendedor: ${this.getAttribute('data-codigo') || ''} (${this.getAttribute('data-nombres') || ''})`;
        // Limpiar tabla de rutas asignadas
        const tbody = document.getElementById('tbodyRutasAsignacionVendedor');
        tbody.innerHTML = '';
        // Cargar rutas ya asignadas vía AJAX
        fetch('obtener_rutas_vendedor.php?vendedor_id=' + encodeURIComponent(vendedorId))
          .then(res => res.json())
          .then(rutas => {
            rutas.forEach(ruta => {
              let tr = document.createElement('tr');
              tr.setAttribute('data-id', ruta.ruta_id);
              tr.innerHTML = `<td>${ruta.nombre}</td>` +
                `<td><select class='form-select form-select-sm' name='rutas[${ruta.ruta_id}][dia]'>`+
                ['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'].map(d=>`<option value='${d}'${ruta.dia===d?' selected':''}>${d}</option>`).join('')+
                `</select></td>`+
                `<td><button type='button' class='btn btn-danger btn-sm btnQuitarRuta'>Quitar</button></td>`;
              tbody.appendChild(tr);
              tr.querySelector('.btnQuitarRuta').onclick = function() { tr.remove(); };
            });
          });
        let modal = new bootstrap.Modal(modalEl);
        modal.show();
      });
    });
  }

  // Botón Agregar Ruta
  const btnAgregarRuta = document.getElementById('btnAgregarRutaVendedor');
  if (btnAgregarRuta) {
    btnAgregarRuta.onclick = function() {
      const select = document.getElementById('selectRutaAgregarVendedor');
      const rutaId = select.value;
      const rutaNombre = select.options[select.selectedIndex].text;
      if (!rutaId) return;
      // Evitar duplicados
      if (document.querySelector(`#tbodyRutasAsignacionVendedor tr[data-id='${rutaId}']`)) return;
      let tr = document.createElement('tr');
      tr.setAttribute('data-id', rutaId);
      tr.innerHTML = `<td>${rutaNombre}</td>` +
        `<td><select class='form-select form-select-sm' name='rutas[${rutaId}][dia]'>`+
        ['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'].map(d=>`<option value='${d}'>${d}</option>`).join('')+
        `</select></td>`+
        `<td><button type='button' class='btn btn-danger btn-sm btnQuitarRuta'>Quitar</button></td>`;
      document.getElementById('tbodyRutasAsignacionVendedor').appendChild(tr);
      // Evento quitar
      tr.querySelector('.btnQuitarRuta').onclick = function() { tr.remove(); };
    };
  }

  // Botón quitar en rutas existentes (por si acaso)
  document.querySelectorAll('.btnQuitarRuta').forEach(btn => {
    btn.onclick = function() { this.closest('tr').remove(); };
  });

  // Guardar asignación (AJAX)
  const form = document.getElementById('formAsignarRutasVendedor');
  if (form) {
    form.onsubmit = function(e) {
      e.preventDefault();
      const data = new FormData(form);
      fetch('guardar_ruta_vendedor.php', {
        method: 'POST',
        body: data
      })
      .then(res => res.text())
      .then(msg => {
        alert(msg);
        // Cerrar el modal correctamente para Bootstrap 5
        const modalEl = document.getElementById('modalAsignarRutasVendedor');
        let modalInstance = bootstrap.Modal.getInstance(modalEl);
        if (!modalInstance) {
          modalInstance = new bootstrap.Modal(modalEl);
        }
        modalInstance.hide();
      });
    };
  }
}

document.addEventListener('DOMContentLoaded', inicializarEventosAsignarRutasVendedores);
