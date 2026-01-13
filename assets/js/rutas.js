
// Flujo similar a usuarios: crear ruta por AJAX y recargar tabla
function configurarFormularioRuta() {
  const form = document.getElementById('formCrearRuta');
  if (!form) return;
  form.onsubmit = function(e) {
    e.preventDefault();
    const formData = new FormData(form);
    fetch('guardar_ruta.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      const mensaje = document.getElementById('mensajeRuta');
      if (data.success) {
        mensaje.innerHTML = '<div class="alert alert-success">Ruta guardada correctamente.</div>';
        form.reset();
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearRuta'));
        if (modal) modal.hide();
        // Recargar la tabla de rutas si existe la función
        if (typeof recargarTabVistaRutas === "function") recargarTabVistaRutas();
      } else {
        mensaje.innerHTML = '<div class="alert alert-danger">' + (data.msg || 'Error al guardar la ruta.') + '</div>';
      }
    })
    .catch(() => {
      document.getElementById('mensajeRuta').innerHTML = '<div class="alert alert-danger">Error al guardar la ruta.</div>';
    });
  };
}

// Script similar a usuarios.js para gestión de rutas
function inicializarEventosRutas() {
  // ELIMINAR ruta
  document.querySelectorAll('.eliminar-ruta-btn').forEach(btn => {
    btn.onclick = function () {
      const fila = this.closest('tr');
      const id = fila.getAttribute('data-id');
      if (!id) return;
      if (confirm('¿Seguro que deseas eliminar esta ruta?')) {
        fetch('eliminar_ruta.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: 'id=' + encodeURIComponent(id)
        })
        .then(res => res.text())
        .then(msg => {
          fila.remove();
        });
      }
    };
  });

  // EDITAR ruta (ruta, descripcion, distrito)
  document.querySelectorAll('.editar-ruta-btn').forEach(btn => {
    btn.onclick = function () {
      const fila = this.closest('tr');
      if (fila.classList.contains('editando')) return;
      fila.classList.add('editando');
      const celdas = fila.querySelectorAll('td');
      // ruta, descripcion, distrito
      const valores = [celdas[0].innerText, celdas[1].innerText, celdas[2].innerText];
      const names = ['ruta','descripcion','distrito'];
      for (let i = 0; i < 3; i++) {
        if (names[i] === 'distrito') {
          celdas[i].innerHTML = `<select class="form-control" name="distrito"><option value="${valores[i]}">${valores[i]}</option></select>`;
        } else {
          celdas[i].innerHTML = `<input type="text" class="form-control" name="${names[i]}" value="${valores[i]}">`;
        }
      }
      btn.classList.add('d-none');
      let accionesDiv = document.createElement('div');
      accionesDiv.className = 'd-flex flex-column gap-1 align-items-center';
      let btnGuardar = document.createElement('button');
      btnGuardar.textContent = 'Guardar';
      btnGuardar.className = 'btn btn-success btn-sm guardar-ruta-btn';
      const btnEliminar = celdas[3].querySelector('.eliminar-ruta-btn');
      accionesDiv.appendChild(btnGuardar);
      accionesDiv.appendChild(btnEliminar);
      celdas[3].innerHTML = '';
      celdas[3].appendChild(accionesDiv);
      btnGuardar.onclick = function () {
        const id = fila.getAttribute('data-id');
        const ruta = celdas[0].querySelector('input').value;
        const descripcion = celdas[1].querySelector('input').value;
        const distrito = celdas[2].querySelector('select') ? celdas[2].querySelector('select').value : celdas[2].querySelector('input').value;
        fetch('editar_ruta.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: `id=${encodeURIComponent(id)}&ruta=${encodeURIComponent(ruta)}&descripcion=${encodeURIComponent(descripcion)}&distrito=${encodeURIComponent(distrito)}`
        })
        .then(res => res.text())
        .then(msg => {
          celdas[0].innerText = ruta;
          celdas[1].innerText = descripcion;
          celdas[2].innerText = distrito;
          fila.classList.remove('editando');
          celdas[3].innerHTML = '';
          let btnEditar = document.createElement('button');
          btnEditar.textContent = 'Editar';
          btnEditar.className = 'btn btn-warning btn-sm editar-ruta-btn me-1';
          let btnEliminar2 = document.createElement('button');
          btnEliminar2.textContent = 'Eliminar';
          btnEliminar2.className = 'btn btn-danger btn-sm eliminar-ruta-btn';
          celdas[3].appendChild(btnEditar);
          celdas[3].appendChild(btnEliminar2);
          inicializarEventosRutas();
        });
      };
    };
  });
}

function configurarFormularioRuta() {
  const form = document.getElementById('formCrearRuta');
  if (!form) return;
  form.onsubmit = function(e) {
    e.preventDefault();
    const formData = new FormData(form);
    // Asegurarse que el campo 'ruta' se envía correctamente
    if (!formData.get('ruta')) {
      document.getElementById('mensajeRuta').innerHTML = '<div class="alert alert-danger">El campo Ruta es obligatorio.</div>';
      return;
    }
    fetch('insertar_ruta.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.text())
    .then(msg => {
      document.getElementById('mensajeRuta').innerHTML = msg;
      if (!msg.trim().startsWith('❌')) {
        form.reset();
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearRuta'));
        if (modal) modal.hide();
        if (typeof recargarTabVistaRutas === "function") recargarTabVistaRutas();
      }
    });
  };
}
// Recargar tabla de rutas (puedes mejorar esto según tu SPA)
function recargarTabVistaRutas() {
  fetch('vista_rutas.php')
    .then(res => res.text())
    .then(html => {
      const tempDiv = document.createElement('div');
      tempDiv.innerHTML = html;
      const nuevaTabla = tempDiv.querySelector('.table-responsive');
      if (nuevaTabla) {
        document.querySelector('.table-responsive').innerHTML = nuevaTabla.innerHTML;
      }
    });
}

document.addEventListener('DOMContentLoaded', function() {
  configurarFormularioRuta();
});
