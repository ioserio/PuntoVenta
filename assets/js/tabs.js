function abrirVistaComoPestania(nombre, url, forzarRecarga = false) {

  // Ocultar el mensaje de bienvenida al abrir una vista
  var bienvenida = document.getElementById('bienvenidaPanel');
  if (bienvenida) bienvenida.style.display = 'none';

  const id = url.replace(/[^a-zA-Z0-9]/g, "_");
  const tabsContainer = document.getElementById("tabsContainer");
  const tabContentContainer = document.getElementById("tabContentContainer");

  if (!tabsContainer || !tabContentContainer) {
    console.error("❌ No se encontró el contenedor de pestañas.");
    return;
  }

  const btnExistente = document.getElementById("tab-btn-" + id);
  const tabExistente = document.getElementById("tab-" + id);

// Soporte para cargar JS adicional según la vista
function cargarScriptVista(nombreVista) {
  // Cargar el JS de reporte de ventas solo si se abre esa vista
  if (nombreVista === 'vista_reporte_ventas.php') {
    if (!document.querySelector('script[src="assets/js/reporte_ventas.js"]')) {
      var script = document.createElement('script');
      script.src = 'assets/js/reporte_ventas.js';
      document.body.appendChild(script);
    }
  }
}
  // Si ya existe la pestaña...
  if (btnExistente && tabExistente) {
    const tabTrigger = new bootstrap.Tab(btnExistente);
    tabTrigger.show();

    // Si se pide recarga forzada, vuelve a cargar el contenido
    if (forzarRecarga) {
      tabExistente.innerHTML = "<div class='text-center p-5 text-muted'>Cargando...</div>";
      fetch(url)
        .then(res => res.text())
        .then(html => {
          tabExistente.innerHTML = html;

          // --- ACTIVACIÓN DE EVENTOS ESPECÍFICOS ---
          if (url.includes("mostrar_productos") && typeof inicializarEventosProductos === "function") {
            inicializarEventosProductos();
          }
          if (url.includes("vista_pedidos")) {
            setTimeout(function() {
              if (typeof inicializarEventosPedidos === "function") inicializarEventosPedidos();
            }, 200);
            if (typeof configurarFormularioPedido === "function") configurarFormularioPedido();
          }
          if (url.includes("mostrar_cliente")) {
              if (typeof inicializarEventosClientes === "function") inicializarEventosClientes();
              if (typeof configurarFormularioCliente === "function") configurarFormularioCliente();
            }
          if (url.includes("mostrar_usuarios")) {
            if (typeof inicializarEventosUsuarios === "function") inicializarEventosUsuarios();
            if (typeof configurarFormularioUsuario === "function") configurarFormularioUsuario();
          }
          if (url.includes("vista_consolidados")) {
            if (typeof inicializarEventosConsolidados === "function") inicializarEventosConsolidados();
          }
        })
        .catch(err => {
          tabExistente.innerHTML = "<p class='text-danger p-3'>❌ Error al cargar: " + err.message + "</p>";
        });
    }
    return;
  }

  // --- Si no existe, créala normalmente ---
  const li = document.createElement("li");
  li.className = "nav-item";
  li.innerHTML = `
    <button class="nav-link" id="tab-btn-${id}" data-bs-toggle="tab" data-bs-target="#tab-${id}" type="button" role="tab">
      ${nombre}
      <span class="ms-2 text-danger fw-bold" style="cursor:pointer;" onclick="cerrarPestania('${id}')">&times;</span>
    </button>
  `;
  tabsContainer.appendChild(li);

  const div = document.createElement("div");
  div.className = "tab-pane fade";
  div.id = "tab-" + id;
  div.setAttribute("role", "tabpanel");
  div.innerHTML = "<div class='text-center p-5 text-muted'>Cargando...</div>";
  tabContentContainer.appendChild(div);

  const newTab = new bootstrap.Tab(document.getElementById("tab-btn-" + id));
  newTab.show();

  fetch(url)
    .then(res => res.text())
    .then(html => {
      div.innerHTML = html;

      // --- ACTIVACIÓN DE EVENTOS ESPECÍFICOS ---
      if (url.includes("mostrar_productos") && typeof inicializarEventosProductos === "function") {
        inicializarEventosProductos();
      }
      if (url.includes("vista_pedidos")) {
        if (typeof inicializarEventosPedidos === "function") inicializarEventosPedidos();
        if (typeof configurarFormularioPedido === "function") configurarFormularioPedido();
      }
      if (url.includes("mostrar_cliente")) {
        if (typeof inicializarEventosClientes === "function") inicializarEventosClientes();
        if (typeof configurarFormularioCliente === "function") configurarFormularioCliente();
      }
      if (url.includes("mostrar_usuarios")) {
        if (typeof inicializarEventosUsuarios === "function") inicializarEventosUsuarios();
        if (typeof configurarFormularioUsuario === "function") configurarFormularioUsuario();
      }
      if (url.includes("vista_vendedores_rutas")) {
        if (typeof inicializarEventosAsignarRutasVendedores === "function") inicializarEventosAsignarRutasVendedores();
      }
      if (url.includes("vista_camiones")) {
        if (typeof inicializarEventosCamiones === "function") inicializarEventosCamiones();
        if (typeof configurarFormularioCamiones === "function") configurarFormularioCamiones();
      }
      if (url.includes("vista_vendedores")) {
        if (typeof inicializarEventosVendedores === "function") inicializarEventosVendedores();
      }
      if (url.includes("vista_asignar_rutas_camiones")) {
        if (typeof inicializarEventosAsignarRutasCamiones === "function") inicializarEventosAsignarRutasCamiones();
      }
      if (url.includes("vista_rutas")) {
        if (typeof inicializarEventosRutas === "function") inicializarEventosRutas();
        if (typeof configurarFormularioRuta === "function") configurarFormularioRuta();
      }
      if (url.includes("vista_consolidados")) {
        if (typeof inicializarEventosConsolidados === "function") inicializarEventosConsolidados();
      }
      if (url.includes("vista_reporte_consolidados")) {
        if (typeof inicializarEventosReporteConsolidados === "function") inicializarEventosReporteConsolidados();
      }
      cargarScriptVista(url);
      if (url.includes('vista_reporte_ventas') && typeof inicializarEventosReporteVentas === 'function') {
        inicializarEventosReporteVentas();
      }
      // Inicializar checkboxes de selección múltiple en pedidos
      if (url.includes('vista_pedidos') && window.tabs && typeof window.tabs.inicializarCheckboxTodos === 'function') {
        window.tabs.inicializarCheckboxTodos({
          tablaId: 'tablaPedidos',
          checkAllId: 'chkTodosPedidos',
          checkItemClass: 'chkPedidoLote'
        });
      }
      // Inicializar checkboxes de selección múltiple en inventarios (si aplica)
      if (url.includes('vista_inventarios') && window.tabs && typeof window.tabs.inicializarCheckboxTodos === 'function') {
        window.tabs.inicializarCheckboxTodos({
          tablaId: 'tablaInventarios',
          checkAllId: 'chkTodosInventarios',
          checkItemClass: 'chkInventarioLote'
        });
      }
      if (url.includes('vista_reporte_consolidados') && typeof inicializarEventosReporteConsolidadospdf === 'function') {
        inicializarEventosReporteConsolidadospdf();
      }
      if (url.includes('vista_reporte_consolidados') && typeof inicializarEventosReporteResumenCamionesPDF === 'function') {
        inicializarEventosReporteResumenCamionesPDF();
      }
      if (url.includes('vista_reporte_consolidados') && typeof inicializarEventosReporteResumenCamionesExcel === 'function') {
        inicializarEventosReporteResumenCamionesExcel();
      }
      if (url.includes('vista_comprobantes') && typeof inicializarCheckAllComprobantes === 'function') {
        inicializarCheckAllComprobantes();
      }
      // Solo inicializar el evento del botón, no ejecutar la función directamente
      if (url.includes('vista_comprobantes') && typeof imprimirComprobantesSeleccionados === 'function') {
        const btn = document.getElementById('btnImprimirComprobantes');
        if (btn) {
          btn.onclick = imprimirComprobantesSeleccionados;
        }
      }
      /*if (url.includes('vista_inventarios') && typeof guardarInventario === 'function') {
        // Enlazar el evento del botón Guardar Inventario
        const btn = document.getElementById('btnGuardarInventario');
        if (btn) {
          btn.onclick = guardarInventario;
        }
      }
    })
    .catch(function(err) {
      div.innerHTML = "<p class='text-danger p-3'>❌ Error al cargar: " + err.message + "</p>";*/
      if (url.includes('vista_inventarios') && typeof inicializarEventosInventario === 'function') {
        inicializarEventosInventario();
      }
      // Cargar JS de edición de inventario solo si no está cargado
      if (url.includes('vista_inventarios')) {
        if (!window.inicializarEdicionInventarioDetalle) {
          var script = document.createElement('script');
          script.src = 'assets/js/inventario_detalle_edicion.js';
          script.onload = function() {
            setTimeout(() => {
              if (typeof inicializarEdicionInventarioDetalle === 'function') inicializarEdicionInventarioDetalle();
            }, 300);
          };
          document.body.appendChild(script);
        } else {
          setTimeout(() => {
            inicializarEdicionInventarioDetalle();
          }, 300);
        }
      }
      
    });
}

function cerrarPestania(id) {
  const btn = document.getElementById("tab-btn-" + id);
  const tab = document.getElementById("tab-" + id);
  if (btn) btn.parentElement.remove();
  if (tab) tab.remove();

  // Activar la primera pestaña si existe
  const firstTabBtn = document.querySelector("#tabsContainer .nav-link");
  if (firstTabBtn) {
    const firstTab = new bootstrap.Tab(firstTabBtn);
    firstTab.show();
  }
}

// --- FUNCIONES PARA RECARGAR PESTAÑAS ESPECÍFICAS (Opcional) ---

// Recargar la pestaña de Vendedores dinámicamente
function recargarTabVistaVendedores() {
  const id = "vista_vendedores_php";
  const btn = document.getElementById("tab-btn-" + id);
  const tab = document.getElementById("tab-" + id);

  if (btn && tab) {
    tab.innerHTML = "<div class='text-center p-5 text-muted'>Cargando...</div>";
    fetch("vista_vendedores.php")
      .then(res => res.text())
      .then(html => {
        tab.innerHTML = html;
        if (typeof inicializarEventosVendedores === "function") inicializarEventosVendedores();
        if (typeof configurarFormularioVendedores === "function") configurarFormularioVendedores();
      })
      .catch(err => {
        tab.innerHTML = "<p class='text-danger p-3'>❌ Error al recargar: " + err.message + "</p>";
      });
    const tabTrigger = new bootstrap.Tab(btn);
    tabTrigger.show();
  } else {
    abrirVistaComoPestania('🧑‍💼 Vendedores', 'vista_vendedores.php');
  }
}

function recargarTabVistaCamiones() {
  const id = "vista_camiones_php";
  const btn = document.getElementById("tab-btn-" + id);
  const tab = document.getElementById("tab-" + id);

  if (btn && tab) {
    tab.innerHTML = "<div class='text-center p-5 text-muted'>Cargando...</div>";
    fetch("vista_camiones.php")
      .then(res => res.text())
      .then(html => {
        tab.innerHTML = html;
        // Inicializar eventos y formulario de camiones
        if (typeof inicializarEventosCamiones === "function") inicializarEventosCamiones();
        if (typeof configurarFormularioCamiones === "function") configurarFormularioCamiones();
      })
      .catch(err => {
        tab.innerHTML = "<p class='text-danger p-3'>❌ Error al recargar: " + err.message + "</p>";
      });
    const tabTrigger = new bootstrap.Tab(btn);
    tabTrigger.show();
  } else {
    abrirVistaComoPestania('🚚 Camiones', 'vista_camiones.php');
  }
}
function recargarTabVistaPedidos() {
  const id = "vista_pedidos_php";
  const btn = document.getElementById("tab-btn-" + id);
  const tab = document.getElementById("tab-" + id);

  if (btn && tab) {
    tab.innerHTML = "<div class='text-center p-5 text-muted'>Cargando...</div>";
    fetch("vista_pedidos.php")
      .then(res => res.text())
      .then(html => {
        tab.innerHTML = html;
        if (typeof configurarFormularioPedido === "function") configurarFormularioPedido();
        if (typeof inicializarEventosPedidos === "function") inicializarEventosPedidos();
      })
      .catch(err => {
        tab.innerHTML = "<p class='text-danger p-3'>❌ Error al recargar: " + err.message + "</p>";
      });
    const tabTrigger = new bootstrap.Tab(btn);
    tabTrigger.show();
  } else {abrirVistaComoPestania('📝 Pedidos', 'vista_pedidos.php');
  }
}

function recargarTabVistaRutas() {
  const id = "mostrar_rutas_php";
  const btn = document.getElementById("tab-btn-" + id);
  const tab = document.getElementById("tab-" + id);

  if (btn && tab) {
    tab.innerHTML = "<div class='text-center p-5 text-muted'>Cargando...</div>";
    fetch("vista_rutas.php")
      .then(res => res.text())
      .then(html => {
        tab.innerHTML = html;
        if (typeof inicializarEventosRutas === "function") inicializarEventosRutas();
        if (typeof configurarFormularioRuta === "function") configurarFormularioRuta();
      })
      .catch(err => {
        tab.innerHTML = "<p class='text-danger p-3'>❌ Error al recargar: " + err.message + "</p>";
      });
    const tabTrigger = new bootstrap.Tab(btn);
  }
}
    

function recargarTabVistaUsuarios() {
  const id = "mostrar_usuarios_php";
  const btn = document.getElementById("tab-btn-" + id);
  const tab = document.getElementById("tab-" + id);

  if (btn && tab) {
    tab.innerHTML = "<div class='text-center p-5 text-muted'>Cargando...</div>";
    fetch("mostrar_usuarios.php")
      .then(res => res.text())
      .then(html => {
        tab.innerHTML = html;
        if (typeof inicializarEventosUsuarios === "function") inicializarEventosUsuarios();
        if (typeof configurarFormularioUsuario === "function") configurarFormularioUsuario();
      })
      .catch(err => {
        tab.innerHTML = "<p class='text-danger p-3'>❌ Error al recargar: " + err.message + "</p>";
      });
    const tabTrigger = new bootstrap.Tab(btn);
    tabTrigger.show();
  } else {
    abrirVistaComoPestania('👤 Usuarios', 'mostrar_usuarios.php');
  }
}

function recargarTabVistaClientes() {
  const id = "mostrar_cliente_php";
  const btn = document.getElementById("tab-btn-" + id);
  const tab = document.getElementById("tab-" + id);

  if (btn && tab) {
    tab.innerHTML = "<div class='text-center p-5 text-muted'>Cargando...</div>";
    fetch("mostrar_cliente.php")
      .then(res => res.text())
      .then(html => {
        tab.innerHTML = html;
        if (typeof inicializarEventosClientes === "function") inicializarEventosClientes();
        if (typeof configurarFormularioCliente === "function") configurarFormularioCliente();
      })
      .catch(err => {
        tab.innerHTML = "<p class='text-danger p-3'>❌ Error al recargar: " + err.message + "</p>";
      });
    // Activa la pestaña de clientes
    const tabTrigger = new bootstrap.Tab(btn);
    tabTrigger.show();
  } else {
    // Si no existe, ábrela normalmente
    abrirVistaComoPestania('👥 Clientes', 'mostrar_cliente.php');
  }
}

function recargarTabVistaIngresos() {
  const id = "vista_ingresos_php";
  const btn = document.getElementById("tab-btn-" + id);
  const tab = document.getElementById("tab-" + id);

  if (btn && tab) {
    tab.innerHTML = "<div class='text-center p-5 text-muted'>Cargando...</div>";
    fetch("vista_ingresos.php")
      .then(res => res.text())
      .then(html => {
        tab.innerHTML = html;
        // Si tienes funciones para inicializar la vista de ingresos, llámalas aquí
        //if (typeof inicializarEventosIngresos === "function") inicializarEventosIngresos();
        if (typeof configurarFormularioIngreso === "function") configurarFormularioIngreso();
      })
      .catch(err => {
        tab.innerHTML = "<p class='text-danger p-3'>❌ Error al recargar: " + err.message + "</p>";
      });
    const tabTrigger = new bootstrap.Tab(btn);
    tabTrigger.show();
  } else {
    abrirVistaComoPestania('📥 Ingresos', 'vista_ingresos.php');
  }
}


function verDetallePedido(pedidoId) {
  fetch('detalle_pedido.php?id=' + pedidoId)
    .then(res => res.text())
    .then(html => {
      document.getElementById('contenidoDetallePedido').innerHTML = html;
      const modal = new bootstrap.Modal(document.getElementById('modalDetallePedido'));
      modal.show();
      if (typeof inicializarEventosEditarPedido === "function") {
        inicializarEventosEditarPedido();
      }
    });
}

function eliminarPedido(pedidoId) {
  if (!confirm('¿Seguro que deseas eliminar este pedido?')) return;
  fetch('eliminar_pedido.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: 'id=' + encodeURIComponent(pedidoId)
  })
  .then(res => res.text())
  .then(msg => {
    alert(msg);
    if (typeof recargarTabVistaPedidos === 'function') {
      recargarTabVistaPedidos();
    }
  });
}
// Recargar la pestaña de Inventarios dinámicamente
function recargarTabVistaInventarios() {
  const id = "vista_inventarios_php";
  const btn = document.getElementById("tab-btn-" + id);
  const tab = document.getElementById("tab-" + id);

  if (btn && tab) {
    tab.innerHTML = "<div class='text-center p-5 text-muted'>Cargando...</div>";
    fetch("vista_inventarios.php")
      .then(res => res.text())
      .then(html => {
        tab.innerHTML = html;
        // Inicializar eventos de inventario (igual que en abrirVistaComoPestania)
        if (typeof inicializarEventosInventario === 'function') {
          inicializarEventosInventario();
        }
        // Cargar JS de edición de inventario solo si no está cargado
        if (!window.inicializarEdicionInventarioDetalle) {
          var script = document.createElement('script');
          script.src = 'assets/js/inventario_detalle_edicion.js';
          script.onload = function() {
            setTimeout(() => {
              if (typeof inicializarEdicionInventarioDetalle === 'function') inicializarEdicionInventarioDetalle();
            }, 300);
          };
          document.body.appendChild(script);
        } else {
          setTimeout(() => {
            inicializarEdicionInventarioDetalle();
          }, 300);
        }
      })
      .catch(err => {
        tab.innerHTML = "<p class='text-danger p-3'>❌ Error al recargar: " + err.message + "</p>";
      });
    const tabTrigger = new bootstrap.Tab(btn);
    tabTrigger.show();
  } else {
    abrirVistaComoPestania('📦 Inventarios', 'vista_inventarios.php');
  }
}
