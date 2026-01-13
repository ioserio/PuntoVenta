// Función global para mostrar el filtro de fechas
window.mostrarFiltroComprobantes = function() {
  const modal = new bootstrap.Modal(document.getElementById('modalFiltroComprobantes'));
  modal.show();
};

// Función global para filtrar comprobantes por fechas
window.filtrarComprobantes = function() {
  const desde = document.getElementById('fechaDesde').value;
  const hasta = document.getElementById('fechaHasta').value;
  // Cerrar el modal ANTES de actualizar la tabla, solo si existe
  const modalElem = document.getElementById('modalFiltroComprobantes');
  const modalInstance = modalElem ? bootstrap.Modal.getInstance(modalElem) : null;
  if (modalInstance) modalInstance.hide();
  fetch('vista_comprobantes.php?desde=' + encodeURIComponent(desde) + '&hasta=' + encodeURIComponent(hasta))
    .then(res => res.text())
    .then(html => {
      const tempDiv = document.createElement('div');
      tempDiv.innerHTML = html;
      const nuevaTabla = tempDiv.querySelector('#tablaComprobantes');
      if (nuevaTabla) {
        document.getElementById('tablaComprobantes').innerHTML = nuevaTabla.innerHTML;
      }
    });
};

// Función global para ver detalle de comprobante
window.verDetalleComprobante = function(id) {
  fetch('detalle_comprobante.php?id=' + id)
    .then(res => res.text())
    .then(html => {
      let modal = document.getElementById('modalDetalleComprobante');
      if (!modal) {
        modal = document.createElement('div');
        modal.className = 'modal fade';
        modal.id = 'modalDetalleComprobante';
        modal.tabIndex = -1;
        modal.innerHTML = '<div class="modal-dialog modal-lg"><div class="modal-content" id="contenidoDetalleComprobante"></div></div>';
        document.body.appendChild(modal);
      }
      document.getElementById('contenidoDetalleComprobante').innerHTML = html;
      const bsModal = new bootstrap.Modal(modal);
      bsModal.show();
    });
};

// Función para eliminar comprobante desde la vista principal
window.eliminarComprobante = function(id) {
  if (!confirm('¿Seguro que deseas eliminar este comprobante?')) return;
  fetch('eliminar_comprobante.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + encodeURIComponent(id)
  })
  .then(res => res.text())
  .then(msg => {
    alert(msg);
    // Recargar solo la tabla de comprobantes
    if (typeof window.filtrarComprobantes === 'function') {
      window.filtrarComprobantes();
    } else {
      fetch('vista_comprobantes.php')
        .then(res => res.text())
        .then(html => {
          const tempDiv = document.createElement('div');
          tempDiv.innerHTML = html;
          const nuevaTabla = tempDiv.querySelector('#tablaComprobantes');
          if (nuevaTabla) {
            document.getElementById('tablaComprobantes').innerHTML = nuevaTabla.innerHTML;
          }
        });
    }
  });
};

// Función global para abrir el modal de envío por correo del comprobante
window.abrirModalEnviarComprobante = function(id, clienteNombre) {
  let modal = document.getElementById('modalEnviarComprobante');
  if (!modal) {
    modal = document.createElement('div');
    modal.className = 'modal fade';
    modal.id = 'modalEnviarComprobante';
    modal.tabIndex = -1;
    modal.innerHTML = `
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Enviar comprobante por correo</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-2">
            <label class="form-label">Cliente</label>
            <input type="text" class="form-control" id="ec_cliente" disabled>
          </div>
          <div class="mb-2">
            <label class="form-label">Correo destino</label>
            <input type="email" class="form-control" id="ec_email" placeholder="correo@dominio.com" required>
            <small class="text-muted">Puedes usar el correo del cliente o editarlo antes de enviar.</small>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" id="btnEnviarComprobante">Enviar</button>
        </div>
      </div>
    </div>`;
    document.body.appendChild(modal);
  }
  // Setear datos
  const clienteInput = document.getElementById('ec_cliente');
  if (clienteInput) clienteInput.value = clienteNombre || '';
  const emailInput = document.getElementById('ec_email');
  if (emailInput) emailInput.value = '';
  const bsModal = new bootstrap.Modal(modal);
  bsModal.show();
  // Click enviar
  const btn = document.getElementById('btnEnviarComprobante');
  if (btn) {
    btn.onclick = function() {
      const email = (document.getElementById('ec_email')?.value || '').trim();
      if (!email) { alert('Ingresa un correo válido.'); return; }
      fetch('enviar_ticket_correo.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'comprobante_id=' + encodeURIComponent(id) + '&email=' + encodeURIComponent(email)
      })
      .then(async r => {
        const txt = await r.text();
        let j;
        try { j = JSON.parse(txt); } catch(e) {
          j = { ok: false, msg: (txt || '').slice(0, 500) };
        }
        return { status: r.status, data: j };
      })
      .then(({ status, data }) => {
        if (data && data.ok) {
          alert('Enviado.');
          bsModal.hide();
        } else {
          const m = data && data.msg ? data.msg : 'Error desconocido (' + status + ')';
          alert('No se pudo enviar: ' + m);
        }
      })
      .catch(err => alert('Error de red: ' + err.message));
    };
  }
};

// Función para anular comprobante desde la vista principal
window.anularComprobante = function(id) {
  if (!confirm('¿Seguro que deseas anular este comprobante?')) return;
  fetch('anular_comprobante.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + encodeURIComponent(id)
  })
  .then(res => res.text())
  .then(msg => {
    alert(msg);
    // Recargar solo la tabla de comprobantes
    if (typeof window.filtrarComprobantes === 'function') {
      window.filtrarComprobantes();
    } else {
      fetch('vista_comprobantes.php')
        .then(res => res.text())
        .then(html => {
          const tempDiv = document.createElement('div');
          tempDiv.innerHTML = html;
          const nuevaTabla = tempDiv.querySelector('#tablaComprobantes');
          if (nuevaTabla) {
            document.getElementById('tablaComprobantes').innerHTML = nuevaTabla.innerHTML;
          }
        });
    }
  });
};
