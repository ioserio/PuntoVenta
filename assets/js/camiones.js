// Configurar formulario de camiones: registro AJAX y mensajes
function configurarFormularioCamiones() {
  const form = document.getElementById('formCrearCamion');
  if (!form) return;
  form.onsubmit = function(e) {
    e.preventDefault();
    const formData = new FormData(form);
    fetch('crear_camion.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.text())
    .then(resp => {
      let mensaje = document.getElementById('mensajeCamion');
      if (!mensaje) {
        mensaje = document.createElement('div');
        mensaje.id = 'mensajeCamion';
        form.prepend(mensaje);
      }
      if (resp.trim() === 'ok') {
        mensaje.innerHTML = '<div class="alert alert-success">Camión registrado correctamente.</div>';
        form.reset();
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearCamion'));
        if (modal) modal.hide();
        if (typeof recargarTabVistaCamiones === "function") recargarTabVistaCamiones();
      } else {
        mensaje.innerHTML = '<div class="alert alert-danger">Error al registrar el camión.</div>';
      }
    })
    .catch(() => {
      let mensaje = document.getElementById('mensajeCamion');
      if (!mensaje) {
        mensaje = document.createElement('div');
        mensaje.id = 'mensajeCamion';
        form.prepend(mensaje);
      }
      mensaje.innerHTML = '<div class="alert alert-danger">Error al registrar el camión.</div>';
    });
  };
}

function inicializarEventosCamiones() {
  // ELIMINAR camión
  document.querySelectorAll('.eliminar-camion-btn').forEach(btn => {
    btn.onclick = function () {
      const fila = this.closest('tr');
      const id = fila.getAttribute('data-id');
      if (!id) return;
      if (confirm('¿Seguro que deseas eliminar este camión?')) {
        fetch('eliminar_camion.php', {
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

  // EDITAR camión (codigo_camion, placa, marca, modelo, capacidad, estado)
  document.querySelectorAll('.editar-camion-btn').forEach(btn => {
    btn.onclick = function () {
      const fila = this.closest('tr');
      if (fila.classList.contains('editando')) return;
      fila.classList.add('editando');
      const celdas = fila.querySelectorAll('td');
      // codigo_camion, placa, marca, modelo, capacidad, estado
      for (let i = 0; i <= 5; i++) {
        const valor = celdas[i].innerText;
        let name = ['codigo_camion','placa','marca','modelo','capacidad','estado'][i];
        if (name === 'estado') {
          celdas[i].innerHTML = `<select class="form-control" name="estado"><option value="activo" ${valor==='activo'?'selected':''}>Activo</option><option value="inactivo" ${valor==='inactivo'?'selected':''}>Inactivo</option></select>`;
        } else {
          celdas[i].innerHTML = `<input type="text" class="form-control" name="${name}" value="${valor}">`;
        }
      }
      btn.classList.add('d-none');
      // Acciones
      let accionesDiv = document.createElement('div');
      accionesDiv.className = 'd-flex flex-column gap-1 align-items-center';
      let btnGuardar = document.createElement('button');
      btnGuardar.textContent = 'Guardar';
      btnGuardar.className = 'btn btn-success btn-sm guardar-camion-btn';
      const btnEliminar = fila.querySelector('.eliminar-camion-btn');
      accionesDiv.appendChild(btnGuardar);
      accionesDiv.appendChild(btnEliminar);
      celdas[6].innerHTML = '';
      celdas[6].appendChild(accionesDiv);
      btnGuardar.onclick = function () {
        const id = fila.getAttribute('data-id');
        const codigo_camion = celdas[0].querySelector('input').value;
        const placa = celdas[1].querySelector('input').value;
        const marca = celdas[2].querySelector('input').value;
        const modelo = celdas[3].querySelector('input').value;
        const capacidad = celdas[4].querySelector('input').value;
        const estado = celdas[5].querySelector('select').value;
        fetch('editar_camion.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: `id=${encodeURIComponent(id)}&codigo_camion=${encodeURIComponent(codigo_camion)}&placa=${encodeURIComponent(placa)}&marca=${encodeURIComponent(marca)}&modelo=${encodeURIComponent(modelo)}&capacidad=${encodeURIComponent(capacidad)}&estado=${encodeURIComponent(estado)}`
        })
        .then(res => res.text())
        .then(msg => {
          celdas[0].innerText = codigo_camion;
          celdas[1].innerText = placa;
          celdas[2].innerText = marca;
          celdas[3].innerText = modelo;
          celdas[4].innerText = capacidad;
          celdas[5].innerText = estado;
          fila.classList.remove('editando');
          // Volver a poner los botones
          celdas[6].innerHTML = '';
          let btnEditar = document.createElement('button');
          btnEditar.textContent = 'Editar';
          btnEditar.className = 'btn btn-warning btn-sm editar-camion-btn me-1';
          let btnEliminar2 = document.createElement('button');
          btnEliminar2.textContent = 'Eliminar';
          btnEliminar2.className = 'btn btn-danger btn-sm eliminar-camion-btn';
          celdas[6].appendChild(btnEditar);
          celdas[6].appendChild(btnEliminar2);
          inicializarEventosCamiones();
        });
      };
    };
  });
}

