
function inicializarEventosConsolidados() {
 // Delegar doble click en tabla de consolidados generada por PHP
  function delegarDobleClickConsolidados() {
    const tablaDiv = document.getElementById('tablaConsolidados');
    if (!tablaDiv) return;
    // Eliminar listeners previos para evitar duplicados
    tablaDiv.ondblclick = null;
    tablaDiv.addEventListener('dblclick', async function(e) {
      let fila = e.target.closest('tr[data-id]');
      if (!fila) return;
      let consolidadoId = fila.getAttribute('data-id');
      if (!consolidadoId) return;
      try {
        const resp = await fetch('detalle_consolidado.php?id=' + consolidadoId);
        const data = await resp.json();
        if (data.error) {
          alert(data.error);
          return;
        }
        document.getElementById('cantidadComprobantes').textContent = data.cantidad;
        document.getElementById('sumaComprobantes').textContent = data.total.toFixed(2);
        const tbody = document.querySelector('#tablaDetalleComprobantes tbody');
        tbody.innerHTML = '';
        data.comprobantes.forEach(comp => {
          let tr = document.createElement('tr');
          // Mostrar fecha en formato DD-MM-YYYY
          let fechaSolo = comp.fecha ? comp.fecha.split(' ')[0] : '';
          let fechaFormateada = '';
          if (fechaSolo) {
            let partes = fechaSolo.split('-');
            if (partes.length === 3) fechaFormateada = `${partes[2]}-${partes[1]}-${partes[0]}`;
          }
          tr.innerHTML = `<td>${comp.id}</td><td>${comp.tipo}</td><td>${comp.serie}</td><td>${comp.numero}</td><td>${comp.cliente}</td><td>${parseFloat(comp.total).toFixed(2)}</td><td>${fechaFormateada}</td>`;
          tr.style.cursor = 'pointer';
          tr.addEventListener('click', async function() {
            try {
              const resp = await fetch('detalle_comprobante.php?id=' + comp.id + '&ajax=1');
              const html = await resp.text();
              document.getElementById('modalDetalleComprobanteBody').innerHTML = html;
              const modalComprobante = document.getElementById('modalDetalleComprobante');
              modalComprobante.style.zIndex = 1080;
              setTimeout(() => {
                let backdrops = document.querySelectorAll('.modal-backdrop');
                if (backdrops.length > 1) {
                  backdrops[backdrops.length-1].style.zIndex = 1079;
                }
              }, 10);
              let modal = new bootstrap.Modal(modalComprobante);
              modal.show();
            } catch (e) {
              alert('Error al cargar el detalle del comprobante');
            }
          });
          tbody.appendChild(tr);
        });
        document.getElementById('btnEliminarConsolidado').setAttribute('data-id', consolidadoId);
        let modal = new bootstrap.Modal(document.getElementById('modalDetalleConsolidado'));
        modal.show();
      } catch (err) {
        alert('Error al cargar el detalle del consolidado');
      }
    });
  }

  


  // Asociar evento al botón Eliminar dentro del modal
  function asociarEliminarConsolidado() {
    const btn = document.getElementById('btnEliminarConsolidado');
    if (!btn) return;
    btn.onclick = async function() {
      let id = this.getAttribute('data-id');
      if (!id) return;
      if (!confirm('¿Seguro que deseas eliminar este consolidado?')) return;
      try {
        const resp = await fetch('eliminar_consolidado.php?id=' + id, { method: 'POST' });
        const data = await resp.json();
        if (data.success) {
          alert('Consolidado eliminado');
          mostrarConsolidados();
          // Cerrar el modal
          const modal = bootstrap.Modal.getInstance(document.getElementById('modalDetalleConsolidado'));
          if (modal) modal.hide();
        } else {
          alert(data.error || 'Error al eliminar');
        }
      } catch (err) {
        alert('Error al eliminar consolidado');
      }
    };
  }

  // --- Modal principal ---
  const btnCrear = document.getElementById('btnCrearConsolidado');
  const modalEl = document.getElementById('modalCrearConsolidado');
  let modal;
  if (modalEl) modal = new bootstrap.Modal(modalEl);

  // --- Selección de camiones ---
  let camionesSeleccionados = [];
  const btnAbrirSelector = document.getElementById('btnAbrirSelectorCamiones');
  const modalSelectorEl = document.getElementById('modalSelectorCamiones');
  let modalSelector;
  if (modalSelectorEl) modalSelector = new bootstrap.Modal(modalSelectorEl);
  const btnSeleccionarCamiones = document.getElementById('btnSeleccionarCamiones');
  const formSelectorCamiones = document.getElementById('formSelectorCamiones');
  const divCamionesSeleccionados = document.getElementById('camionesSeleccionados');

  function renderCamionesSeleccionados() {
    if (!divCamionesSeleccionados) return;
    if (camionesSeleccionados.length === 0) {
      divCamionesSeleccionados.innerHTML = '<span class="text-muted">Ningún camión seleccionado</span>';
    } else {
      divCamionesSeleccionados.innerHTML = camionesSeleccionados.map(c =>
        `<span class="badge bg-primary me-1 mb-1">${c.texto} <span style='cursor:pointer;' data-id='${c.id}' class='quitar-camion'>&times;</span></span>`
      ).join('');
    }
    // Quitar camión
    divCamionesSeleccionados.querySelectorAll('.quitar-camion').forEach(el => {
      el.onclick = function() {
        const id = this.getAttribute('data-id');
        camionesSeleccionados = camionesSeleccionados.filter(c => c.id !== id);
        renderCamionesSeleccionados();
      };
    });
  }

  if (btnAbrirSelector && modalSelector) {
    btnAbrirSelector.addEventListener('click', function() {
      // Marcar los checkboxes según selección actual
      if (formSelectorCamiones) {
        formSelectorCamiones.querySelectorAll('input[type=checkbox][name=camion]').forEach(chk => {
          chk.checked = camionesSeleccionados.some(c => c.id === chk.value);
        });
      }
      modalSelector.show();
    });
  }

  if (btnSeleccionarCamiones && formSelectorCamiones) {
    btnSeleccionarCamiones.addEventListener('click', function() {
      camionesSeleccionados = [];
      formSelectorCamiones.querySelectorAll('input[type=checkbox][name=camion]:checked').forEach(chk => {
        camionesSeleccionados.push({
          id: chk.value,
          texto: chk.parentElement.textContent.trim()
        });
      });
      renderCamionesSeleccionados();
      // Quitar el foco antes de cerrar el modal para evitar warning de accesibilidad
      if (document.activeElement && modalSelectorEl && modalSelectorEl.contains(document.activeElement)) {
        document.activeElement.blur();
      }
      modalSelector.hide();
    });
  }

  if (btnCrear && modal) {
    btnCrear.addEventListener('click', function() {
      document.getElementById('formCrearConsolidado').reset();
      camionesSeleccionados = [];
      renderCamionesSeleccionados();
      modal.show();
    });
  }

  // Envío del formulario para generar consolidado
  const form = document.getElementById('formCrearConsolidado');
  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      if (camionesSeleccionados.length === 0) {
        alert('Selecciona al menos un camión.');
        return;
      }
      const formData = new FormData(form);
      camionesSeleccionados.forEach(c => formData.append('camiones[]', c.id));
      fetch('generar_consolidado.php', {
        method: 'POST',
        body: formData
      })
      .then(async r => {
        const text = await r.text();
        try {
          const data = JSON.parse(text);
          return data;
        } catch (e) {
          console.error('Respuesta no válida del servidor:', text);
          throw new SyntaxError('Respuesta no válida del servidor');
        }
      })
      .then(data => {
        if (data.ok) {
          // Quitar el foco antes de cerrar el modal para evitar warning de accesibilidad
          if (document.activeElement && modalEl && modalEl.contains(document.activeElement)) {
            document.activeElement.blur();
          }
          modal.hide();
          mostrarConsolidados();
          alert('Consolidado generado correctamente.');
        } else {
          alert(data.msg || 'No se pudo generar el consolidado.');
        }
      })
      .catch(err => {
        // Intentar leer el mensaje de error del backend si existe
        if (err instanceof SyntaxError) {
          alert('Error en la petición (respuesta no válida del servidor).');
        } else {
          alert('Error en la petición: ' + err);
        }
        console.error('Error en la petición:', err);
      });
    });
  }

  function mostrarConsolidados() {
    const tabla = document.getElementById('tablaConsolidados');
    if (!tabla) return;
    fetch('listar_consolidados.php')
      .then(r => r.text())
      .then(html => {
        tabla.innerHTML = html;
        delegarDobleClickConsolidados();
        asociarEliminarConsolidado();
      });
  }


  // --- Filtro de fecha con modal ---
  const btnAbrirFiltro = document.getElementById('btnAbrirFiltroFecha');
  const btnAplicar = document.getElementById('btnAplicarFiltroFecha');
  const btnQuitar = document.getElementById('btnQuitarFiltroConsolidados');
  const inputFecha = document.getElementById('inputFechaFiltro');
  let modalFiltro = null;
  if (document.getElementById('modalFiltroFecha')) {
    modalFiltro = new bootstrap.Modal(document.getElementById('modalFiltroFecha'));
  }
  function cargarConsolidados(fecha = '') {
    const tabla = document.getElementById('tablaConsolidados');
    if (!tabla) return;
    let url = 'listar_consolidados.php';
    if (fecha) url += '?fecha=' + encodeURIComponent(fecha);
    fetch(url)
      .then(r => r.text())
      .then(html => {
        tabla.innerHTML = html;
        delegarDobleClickConsolidados();
        asociarEliminarConsolidado();
      });
  }
  if (btnAbrirFiltro && modalFiltro) {
    btnAbrirFiltro.addEventListener('click', function() {
      modalFiltro.show();
    });
  }
  if (btnAplicar && inputFecha) {
    btnAplicar.addEventListener('click', function() {
      if (inputFecha.value) {
        cargarConsolidados(inputFecha.value);
        if (btnQuitar) btnQuitar.style.display = '';
        modalFiltro.hide();
      }
    });
  }
  if (btnQuitar) {
    btnQuitar.addEventListener('click', function() {
      cargarConsolidados();
      btnQuitar.style.display = 'none';
    });
  }
  // Cargar todos al inicio
  cargarConsolidados();

// Ejecutar la inicialización al cargar la página
document.addEventListener('DOMContentLoaded', inicializarEventosConsolidados);
}