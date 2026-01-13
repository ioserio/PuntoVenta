// assets/js/asignar_rutas_camiones.js
function inicializarEventosAsignarRutasCamiones() {
  const tabla = document.getElementById('tablaCamionesAsignar');
  if (tabla) {
    tabla.querySelectorAll('tbody tr[data-id]').forEach(fila => {
      fila.addEventListener('dblclick', function(e) {
        document.getElementById('camion_id').value = this.getAttribute('data-id');
        // Mostrar info del camión en el título del modal
        const codigo = this.getAttribute('data-codigo');
        const placa = this.getAttribute('data-placa');
        document.getElementById('tituloModalAsignarRutas').textContent = `Asignar rutas al camión: ${codigo} (${placa})`;
        // Limpiar tabla de rutas asignadas
        const tbody = document.getElementById('tbodyRutasAsignacion');
        tbody.innerHTML = '';
        // Cargar rutas ya asignadas vía AJAX
        const camionId = this.getAttribute('data-id');
        fetch('obtener_rutas_camion.php?camion_id=' + encodeURIComponent(camionId))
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
        let modal = new bootstrap.Modal(document.getElementById('modalAsignarRutas'));
        modal.show();
      });
    });
  }

  // Botón Agregar Ruta
  const btnAgregarRuta = document.getElementById('btnAgregarRuta');
  if (btnAgregarRuta) {
    btnAgregarRuta.onclick = function() {
      const select = document.getElementById('selectRutaAgregar');
      const rutaId = select.value;
      const rutaNombre = select.options[select.selectedIndex].text;
      if (!rutaId) return;
      // Evitar duplicados
      if (document.querySelector(`#tbodyRutasAsignacion tr[data-id='${rutaId}']`)) return;
      let tr = document.createElement('tr');
      tr.setAttribute('data-id', rutaId);
      tr.innerHTML = `<td>${rutaNombre}</td>` +
        `<td><select class='form-select form-select-sm' name='rutas[${rutaId}][dia]'>`+
        `<option value='Lunes'>Lunes</option>`+
        `<option value='Martes'>Martes</option>`+
        `<option value='Miércoles'>Miércoles</option>`+
        `<option value='Jueves'>Jueves</option>`+
        `<option value='Viernes'>Viernes</option>`+
        `<option value='Sábado'>Sábado</option>`+
        `<option value='Domingo'>Domingo</option>`+
        `</select></td>`+
        `<td><button type='button' class='btn btn-danger btn-sm btnQuitarRuta'>Quitar</button></td>`;
      document.getElementById('tbodyRutasAsignacion').appendChild(tr);
      // Evento quitar
      tr.querySelector('.btnQuitarRuta').onclick = function() { tr.remove(); };
    };
  }

  // Botón quitar en rutas existentes (por si acaso)
  document.querySelectorAll('.btnQuitarRuta').forEach(btn => {
    btn.onclick = function() { this.closest('tr').remove(); };
  });

  // Guardar asignación (AJAX)
  const form = document.getElementById('formAsignarRutas');
  if (form) {
    form.onsubmit = function(e) {
      e.preventDefault();
      const data = new FormData(form);
      fetch('asignar_ruta_camion.php', {
        method: 'POST',
        body: data
      })
      .then(res => res.text())
      .then(msg => {
        alert(msg);
        bootstrap.Modal.getInstance(document.getElementById('modalAsignarRutas')).hide();
      });
    };
  }
}
