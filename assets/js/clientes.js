// Cargar rutas asociadas al cliente en el select múltiple
function cargarRutasCliente(idCliente) {
  fetch('get_rutas_cliente.php?id=' + idCliente)
    .then(res => res.json())
    .then(data => {
      // Busca el select de edición si existe, si no el de creación
      const select = document.getElementById('selectRutasClienteEdit') || document.getElementById('selectRutasCliente');
      if (!select) return;
      select.innerHTML = '';
      data.rutas.forEach(ruta => {
        const option = document.createElement('option');
        option.value = ruta.id;
        option.textContent = ruta.texto;
        if (ruta.seleccionada) option.selected = true;
        select.appendChild(option);
      });
    });
}
// ELIMINAR CLIENTE
function inicializarEventosClientes() {
  // Botón Eliminar
  document.querySelectorAll('.eliminar-cli-btn').forEach(btn => {
    btn.onclick = function () {
      const fila = this.closest('tr');
      const id = fila.getAttribute('data-id');
      if (!id) return;
      if (confirm('¿Seguro que deseas eliminar este cliente?')) {
        fetch('eliminar_cliente.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: 'id=' + encodeURIComponent(id)
        })
        .then(res => res.text())
        .then(msg => {
          // Borra la fila visualmente, pero podrías recargar la pestaña si prefieres
          fila.remove();
          // Alternativa: recargar la pestaña entera
          // if (typeof recargarTabVistaClientes === "function") recargarTabVistaClientes();
        });
      }
    };
  });

  // Botón Editar
  document.querySelectorAll('.editar-cli-btn').forEach(btn => {
    btn.onclick = function () {
      const fila = this.closest('tr');
      if (fila.classList.contains('editando')) return;
      fila.classList.add('editando');


      const celdas = fila.querySelectorAll('td');
      // Convierte las celdas en inputs (excepto id, rutas y acciones)


      // celdas[0]: Código (no editable)
      // celdas[1]: Nombres
      celdas[1].innerHTML = `<input type="text" class="form-control" name="nombres" value="${celdas[1].innerText}">`;
      // celdas[2]: Ruta (input de texto para número de ruta)
      celdas[2].innerHTML = `<input type="text" class="form-control" name="ruta" id="inputRutaClienteEdit" value="${celdas[2].innerText}">`;
      // celdas[3]: Tipo Documento
      const tipoDocActual = celdas[3].innerText.trim();
      celdas[3].innerHTML = `<select name="tipo_documento" class="form-control" id="selectTipoDocumentoEdit">
        <option value="DNI"${tipoDocActual === 'DNI' ? ' selected' : ''}>DNI</option>
        <option value="RUC"${tipoDocActual === 'RUC' ? ' selected' : ''}>RUC</option>
      </select>`;
      // celdas[4]: Documento
      celdas[4].innerHTML = `<input type="text" class="form-control" name="documento" value="${celdas[4].innerText}">`;
      // celdas[5]: Dirección
      celdas[5].innerHTML = `<input type="text" class="form-control" name="direccion" value="${celdas[5].innerText}">`;
      // celdas[6]: Distrito (select con todos los distritos de Lima)
      const distritoActual = celdas[6].innerText.trim();
      const distritos = [
        'Ancón','Ate','Barranco','Breña','Carabayllo','Chaclacayo','Chorrillos','Cieneguilla','Comas','El Agustino','Independencia','Jesús María','La Molina','La Victoria','Lima','Lince','Los Olivos','Lurigancho','Lurín','Magdalena del Mar','Miraflores','Pachacámac','Pucusana','Pueblo Libre','Puente Piedra','Punta Hermosa','Punta Negra','Rímac','San Bartolo','San Borja','San Isidro','San Juan de Lurigancho','San Juan de Miraflores','San Luis','San Martín de Porres','San Miguel','Santa Anita','Santa María del Mar','Santa Rosa','Santiago de Surco','Surquillo','Villa El Salvador','Villa María del Triunfo'
      ];
      let selectDistrito = `<select name="distrito" class="form-control" required>`;
      selectDistrito += `<option value="">Selecciona un distrito</option>`;
      distritos.forEach(d => {
        selectDistrito += `<option value="${d}"${d === distritoActual ? ' selected' : ''}>${d}</option>`;
      });
      selectDistrito += `</select>`;
      celdas[6].innerHTML = selectDistrito;

      btn.classList.add('d-none');

      // Acciones en vertical
      let accionesDiv = document.createElement('div');
      accionesDiv.className = 'd-flex flex-column gap-1 align-items-center';

      // Botón Guardar
      let btnGuardar = document.createElement('button');
      btnGuardar.textContent = 'Guardar';
      btnGuardar.className = 'btn btn-success btn-sm guardar-cli-btn';

      // Botón Eliminar (el que ya existe en la celda)
      const btnEliminar = fila.querySelector('.eliminar-cli-btn');
      accionesDiv.appendChild(btnGuardar);
      accionesDiv.appendChild(btnEliminar);

      // Coloca los botones en la última celda (acciones)
      const accionesCell = fila.querySelector('td:last-child');
      accionesCell.innerHTML = '';
      accionesCell.appendChild(accionesDiv);

      btnGuardar.onclick = function () {
        const id = fila.getAttribute('data-id');
        const nombres = celdas[1].querySelector('input').value;
        const rutaInput = celdas[2].querySelector('input[name="ruta"]') || celdas[2].querySelector('input');
        const rutaIngresada = rutaInput ? rutaInput.value.trim() : '';
        const tipo_documento = celdas[3].querySelector('select').value;
        const documento = celdas[4].querySelector('input').value;
        const direccion = celdas[5].querySelector('input').value;
        const distrito = celdas[6].querySelector('input') ? celdas[6].querySelector('input').value : celdas[6].querySelector('select').value;

        // Validar ruta por AJAX antes de guardar
        fetch('validar_ruta.php?ruta=' + encodeURIComponent(rutaIngresada))
          .then(res => res.json())
          .then(data => {
            if (!data.existe) {
              alert('❌ La ruta ingresada no existe.');
              return;
            }
        // Si existe, guardar normalmente
        const params = new URLSearchParams();
        params.append('id', id);
        params.append('nombres', nombres);
        params.append('documento', documento);
        params.append('tipo_documento', tipo_documento);
        params.append('direccion', direccion);
        params.append('distrito', distrito);
        params.append('ruta', data.ruta);
        fetch('editar_cliente.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: params.toString()
        })
            .then(res => res.text())
            .then(msg => {
              celdas[1].innerText = nombres;
              celdas[2].innerText = rutaIngresada;
              celdas[3].innerText = tipo_documento;
              celdas[4].innerText = documento;
              celdas[5].innerText = direccion;
              celdas[6].innerText = distrito;
              fila.classList.remove('editando');

              // Vuelve a poner los botones en horizontal
              const accionesCell = fila.querySelector('td:last-child');
              accionesCell.innerHTML = '';
              let btnEditar = document.createElement('button');
              btnEditar.textContent = 'Editar';
              btnEditar.className = 'btn btn-warning btn-sm editar-cli-btn me-1';
              let btnEliminar2 = document.createElement('button');
              btnEliminar2.textContent = 'Eliminar';
              btnEliminar2.className = 'btn btn-danger btn-sm eliminar-cli-btn';
              accionesCell.appendChild(btnEditar);
              accionesCell.appendChild(btnEliminar2);

              inicializarEventosClientes(); // Reactiva los botones recién creados
            });
          });
      };
    };
  });
}

// CREAR CLIENTE (desde el modal)
function configurarFormularioCliente() {
  const form = document.getElementById('formCrearCliente');
  if (!form) return;

  // Solo reemplaza el select de rutas por input si existe y aún no ha sido reemplazado, y solo si está dentro de la modal-body
  const modalBody = document.querySelector('#modalCrearCliente .modal-body');
  if (modalBody) {
    const rutasField = modalBody.querySelector('#selectRutasCliente');
    if (rutasField && rutasField.tagName === 'SELECT') {
      if (!modalBody.querySelector('#inputRutaClienteNuevo')) {
        const inputRuta = document.createElement('input');
        inputRuta.type = 'text';
        inputRuta.className = 'form-control';
        inputRuta.name = 'ruta';
        inputRuta.id = 'inputRutaClienteNuevo';
        rutasField.parentNode.replaceChild(inputRuta, rutasField);
      }
    }
  }

  form.onsubmit = function(e) {
    e.preventDefault();
    // Obtén los valores de los campos
    const nombres = form.querySelector('[name="nombres"]').value.trim();
    const tipo_documento = form.querySelector('[name="tipo_documento"]').value;
    const documento = form.querySelector('[name="documento"]').value.trim();
    const direccion = form.querySelector('[name="direccion"]').value.trim();
    const distrito = form.querySelector('[name="distrito"]').value.trim();
    const rutaIngresada = form.querySelector('[name="ruta"]').value.trim();

    // Validar ruta por AJAX antes de guardar
    fetch('validar_ruta.php?ruta=' + encodeURIComponent(rutaIngresada))
      .then(res => res.json())
      .then(data => {
        if (!data.existe) {
          document.getElementById('mensajeCliente').innerHTML = '<span class="text-danger">❌ La ruta ingresada no existe.</span>';
          return;
        }
        // Si existe, guardar normalmente
        const params = new URLSearchParams();
        params.append('nombres', nombres);
        params.append('tipo_documento', tipo_documento);
        params.append('documento', documento);
        params.append('direccion', direccion);
        params.append('distrito', distrito);
        // Usa el campo correcto de la respuesta AJAX
        let valorRuta = data.ruta || data.nombre || data.numero || '';
        params.append('ruta', valorRuta); // Enviar nombre/número de ruta
        fetch('insertar_cliente.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: params.toString()
        })
        .then(res => res.text())
        .then(msg => {
          document.getElementById('mensajeCliente').innerHTML = msg;
          // Solo cerrar el modal si el registro fue exitoso
          if (msg.includes('✔️ Cliente registrado correctamente')) {
            form.reset();
            const modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearCliente'));
            if (modal) modal.hide();
            if (typeof recargarTabVistaClientes === "function") recargarTabVistaClientes();
          }
        });
      });
  };
}
