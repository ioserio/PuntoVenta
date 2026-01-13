function inicializarEventosUsuarios() {
  // ELIMINAR usuario
  document.querySelectorAll('.eliminar-usu-btn').forEach(btn => {
    btn.onclick = function () {
      const fila = this.closest('tr');
      const id = fila.getAttribute('data-id');
      if (!id) return;
      if (confirm('¿Seguro que deseas eliminar este usuario?')) {
        fetch('eliminar_usuario.php', {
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

  // EDITAR usuario (usuario, correo, clave)
  document.querySelectorAll('.editar-usu-btn').forEach(btn => {
    btn.onclick = function () {
      const fila = this.closest('tr');
      if (fila.classList.contains('editando')) return;
      fila.classList.add('editando');

      // Convierte las celdas (excepto ID y botones) en inputs
      const celdas = fila.querySelectorAll('td');
      for (let i = 1; i <= 3; i++) {
        const valor = celdas[i].innerText;
        let name = ['usuario','correo','clave'][i-1];
        celdas[i].innerHTML = `<input type="${name === 'clave' ? 'password' : 'text'}" class="form-control" name="${name}" value="${valor}">`;
      }
      btn.classList.add('d-none');

      // --- ENVOLVER Acciones en div SOLO DURANTE EDICIÓN ---
      let accionesDiv = document.createElement('div');
      accionesDiv.className = 'd-flex flex-column gap-1 align-items-center';

      // Botón GUARDAR
      let btnGuardar = document.createElement('button');
      btnGuardar.textContent = 'Guardar';
      btnGuardar.className = 'btn btn-success btn-sm guardar-usu-btn';

      // Botón ELIMINAR (ya existe en la celda)
      const btnEliminar = celdas[4].querySelector('.eliminar-usu-btn');
      accionesDiv.appendChild(btnGuardar);
      accionesDiv.appendChild(btnEliminar);

      // Limpia la celda y mete el div con ambos botones
      celdas[4].innerHTML = '';
      celdas[4].appendChild(accionesDiv);

      btnGuardar.onclick = function () {
        const id = fila.getAttribute('data-id');
        const usuario = celdas[1].querySelector('input').value;
        const correo = celdas[2].querySelector('input').value;
        const clave = celdas[3].querySelector('input').value;
        fetch('editar_usuario.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: `id=${encodeURIComponent(id)}&usuario=${encodeURIComponent(usuario)}&correo=${encodeURIComponent(correo)}&clave=${encodeURIComponent(clave)}`
        })
        .then(res => res.text())
        .then(msg => {
          celdas[1].innerText = usuario;
          celdas[2].innerText = correo;
          celdas[3].innerText = clave;
          fila.classList.remove('editando');

          // Vuelve a dejar los botones en fila
          celdas[4].innerHTML = '';
          let btnEditar = document.createElement('button');
          btnEditar.textContent = 'Editar';
          btnEditar.className = 'btn btn-warning btn-sm editar-usu-btn me-1';
          let btnEliminar2 = document.createElement('button');
          btnEliminar2.textContent = 'Eliminar';
          btnEliminar2.className = 'btn btn-danger btn-sm eliminar-usu-btn';
          celdas[4].appendChild(btnEditar);
          celdas[4].appendChild(btnEliminar2);

          inicializarEventosUsuarios(); // Reactiva los botones recién creados
        });
      };
    };
  });
}

// AJUSTE PRINCIPAL: CREAR USUARIO SIN RECARGA
function configurarFormularioUsuario() {
  const form = document.getElementById('formCrearUsuario');
  if (!form) return;
  form.onsubmit = function(e) {
    e.preventDefault();
    const formData = new FormData(form);
    fetch('insertar_usuario.php', {
      method: 'POST',
      body: formData
    })
    .then(res => res.text())
    .then(msg => {
      document.getElementById('mensajeUsuario').innerHTML = msg;
      if (!msg.trim().startsWith('❌')) {
        form.reset();
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearUsuario'));
        if (modal) modal.hide();
        // Recargar la pestaña
        if (typeof recargarTabVistaUsuarios === "function") recargarTabVistaUsuarios();
      }
    });
  };
}






