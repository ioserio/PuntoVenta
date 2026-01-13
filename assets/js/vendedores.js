// assets/js/vendedores.js
function inicializarEventosVendedores() {
  // Abrir modal para nuevo vendedor (solo si existe el botón)
  const btnNuevo = document.getElementById('btnNuevoVendedor');
  if (btnNuevo) {
    btnNuevo.onclick = function() {
      document.getElementById('formVendedor').reset();
      document.getElementById('vendedor_id').value = '';
      document.getElementById('tituloModalVendedor').textContent = 'Nuevo Vendedor';
      new bootstrap.Modal(document.getElementById('modalVendedor')).show();
    };
  }

  // Edición en línea de vendedor
  document.querySelectorAll('.btnEditarVendedor').forEach(btn => {
    btn.onclick = function() {
      const tr = this.closest('tr');
      if (tr.classList.contains('editando')) return;
      tr.classList.add('editando');
      const tds = tr.querySelectorAll('td');
      // [0]=id (oculto), [1]=codigo, [2]=nombres, [3]=tipo_doc, [4]=documento, [5]=estado, [6]=acciones
      tds[1].innerHTML = `<input type="text" class="form-control form-control-sm" value="${tds[1].innerText}">`;
      tds[2].innerHTML = `<input type="text" class="form-control form-control-sm" value="${tds[2].innerText}">`;
      tds[3].innerHTML = `<select class="form-select form-select-sm"><option value="DNI">DNI</option><option value="RUC">RUC</option></select>`;
      const tipoDocValue = tds[3].getAttribute('data-value') || tds[3].innerText.trim();
      tds[3].querySelector('select').value = tipoDocValue;
      tds[4].innerHTML = `<input type="text" class="form-control form-control-sm" value="${tds[4].innerText}">`;
      tds[5].innerHTML = `<select class="form-select form-select-sm"><option value="activo">Activo</option><option value="inactivo">Inactivo</option></select>`;
      const estadoValue = tds[5].getAttribute('data-value') || tds[5].innerText.trim().toLowerCase();
      tds[5].querySelector('select').value = estadoValue;
      // Cambiar acciones: Guardar y Cancelar
      tds[6].innerHTML = '';
      const btnGuardar = document.createElement('button');
      btnGuardar.className = 'btn btn-success btn-sm me-1';
      btnGuardar.textContent = 'Guardar';
      const btnCancelar = document.createElement('button');
      btnCancelar.className = 'btn btn-secondary btn-sm';
      btnCancelar.textContent = 'Cancelar';
      tds[6].appendChild(btnGuardar);
      tds[6].appendChild(btnCancelar);

      btnGuardar.onclick = function() {
        const id = tr.getAttribute('data-id');
        const codigo = tds[1].querySelector('input').value;
        const nombres = tds[2].querySelector('input').value;
        const tipo_documento = tds[3].querySelector('select').value;
        const documento = tds[4].querySelector('input').value;
        const estado = tds[5].querySelector('select').value;
        const formData = new FormData();
        formData.append('id', id);
        formData.append('codigo', codigo);
        formData.append('nombres', nombres);
        formData.append('tipo_documento', tipo_documento);
        formData.append('documento', documento);
        formData.append('estado', estado);
        fetch('guardar_vendedor.php', {
          method: 'POST',
          body: formData
        })
        .then(res => res.text())
        .then(msg => {
          alert(msg);
          if (typeof recargarTabVistaVendedores === 'function') recargarTabVistaVendedores();
        });
      };
      btnCancelar.onclick = function() {
        if (typeof recargarTabVistaVendedores === 'function') recargarTabVistaVendedores();
      };
    };
  });

  // Eliminar vendedor
  document.querySelectorAll('.btnEliminarVendedor').forEach(btn => {
    btn.onclick = function() {
      const tr = this.closest('tr');
      if (!confirm('¿Eliminar este vendedor?')) return;
      fetch('eliminar_vendedor.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'id=' + encodeURIComponent(tr.getAttribute('data-id'))
      })
      .then(res => res.text())
      .then(msg => {
        alert(msg);
        if (typeof recargarTabVistaVendedores === 'function') {
          recargarTabVistaVendedores();
        }
      });
    };
  });

  // Configurar el formulario de vendedores para submit AJAX
  configurarFormularioVendedores();
}

// Modular: configurar formulario de vendedores para submit AJAX y recarga dinámica
function configurarFormularioVendedores() {
  const form = document.getElementById('formVendedor');
  if (!form) return;
  form.onsubmit = function(e) {
    e.preventDefault();
    const data = new FormData(form);
    fetch('guardar_vendedor.php', {
      method: 'POST',
      body: data
    })
    .then(res => res.text())
    .then(msg => {
      alert(msg);
      bootstrap.Modal.getInstance(document.getElementById('modalVendedor')).hide();
      if (typeof recargarTabVistaVendedores === 'function') {
        recargarTabVistaVendedores();
      }
    });
  };
}

document.addEventListener('DOMContentLoaded', inicializarEventosVendedores);
