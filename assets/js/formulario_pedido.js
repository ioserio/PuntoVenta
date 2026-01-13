// --- Facturación en lote y selección múltiple ---
document.addEventListener('DOMContentLoaded', function() {
  const tabla = document.getElementById('tablaPedidos');
  const btnLote = document.getElementById('btnFacturarLote');
  let lastChecked = null;
  if (tabla) {
    tabla.addEventListener('click', function(e) {
      if (e.target.classList.contains('chkPedidoLote')) {
        if (e.shiftKey) {
          // Selección múltiple con Shift+Fin
          const checkboxes = Array.from(tabla.querySelectorAll('.chkPedidoLote'));
          const current = checkboxes.indexOf(e.target);
          if (current !== -1 && lastChecked !== null) {
            let start = Math.min(lastChecked, current);
            let end = Math.max(lastChecked, current);
            for (let i = start; i <= end; i++) {
              checkboxes[i].checked = true;
            }
          }
        }
        lastChecked = Array.from(tabla.querySelectorAll('.chkPedidoLote')).indexOf(e.target);
      }
    });
  }
  if (btnLote) {
    btnLote.addEventListener('click', function() {
      const seleccionados = Array.from(document.querySelectorAll('.chkPedidoLote:checked')).map(chk => chk.value);
      if (seleccionados.length === 0) {
        alert('Selecciona al menos un pedido para facturar en lote.');
        return;
      }
      // Pedir fecha para todos
      const modal = new bootstrap.Modal(document.getElementById('modalFechaFacturacion'));
      document.getElementById('inputFechaFacturacion').value = new Date().toISOString().split('T')[0];
      modal.show();
      // Sobrescribir el evento del botón para facturar en lote
      const btnFacturarConFecha = document.getElementById('btnFacturarConFecha');
      btnFacturarConFecha.onclick = function() {
        const fecha = document.getElementById('inputFechaFacturacion').value;
        if (!fecha) {
          alert('Selecciona una fecha.');
          return;
        }
        modal.hide();
        fetch('facturar_pedido.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: 'pedido_id=' + encodeURIComponent(seleccionados.join(",")) + '&fecha=' + encodeURIComponent(fecha) + '&lote=1'
        })
        .then(res => res.text())
        .then(msg => {
          alert(msg);
          if (typeof recargarTabVistaPedidos === 'function') {
            recargarTabVistaPedidos();
          }
        })
        .catch(err => {
          alert('❌ Error al facturar: ' + err.message);
        });
      };
    });
  }
});
function configurarFormularioPedido() {
  const lista = [];
  const fechaIn = document.getElementById('fecha');
  const selProd = document.getElementById('producto');
  const inpCant = document.getElementById('cantidad');
  const btnAdd  = document.getElementById('agregarProducto');
  const cuerpo  = document.querySelector('#tablaProductos tbody');
  const totalEl = document.getElementById('totalPedido');
  const btnOk   = document.getElementById('confirmarPedido');

  if(!fechaIn || !selProd || !inpCant || !btnAdd || !cuerpo || !totalEl || !btnOk) return;

  fechaIn.value = new Date().toISOString().split('T')[0];

  btnAdd.onclick = () => {
    const id       = selProd.value;
    const nombre   = selProd.selectedOptions[0].text;
    const precio   = Number(selProd.selectedOptions[0].dataset.precio);
    const stock    = Number(selProd.selectedOptions[0].dataset.stock);
    const cantidad = Number(inpCant.value);

    if (!id || cantidad <= 0) {
      return alert('🎯 Seleccione un producto y una cantidad válida.');
    }

    // cuánto de ese producto ya está en la lista
    const ya = lista
      .filter(x => x.id === id)
      .reduce((sum, x) => sum + x.cantidad, 0);

    if (cantidad + ya > stock) {
      return alert(`⚠️ Stock insuficiente. Real: ${stock}, ya agregado: ${ya}.`);
    }

    lista.push({ id, nombre, cantidad, precio, total: (precio*cantidad).toFixed(2) });
    dibujar();
    calcular();
    inpCant.value = '';
  };

  function dibujar() {
    cuerpo.innerHTML = '';
    lista.forEach((p, i) => {
      cuerpo.insertAdjacentHTML('beforeend', `
        <tr data-i="${i}" class="text-center">
          <td>${p.nombre}</td>
          <td>${p.cantidad}</td>
          <td>${p.precio}</td>
          <td>${p.total}</td>
          <td>
            <button class="btn btn-warning btn-sm me-1" onclick="editar(${i})">✏️</button>
            <button class="btn btn-danger btn-sm"  onclick="borrar(${i})">🗑️</button>
          </td>
        </tr>
      `);
    });
  }

  function calcular() {
    const s = lista.reduce((a,p)=>a + Number(p.total),0).toFixed(2);
    totalEl.innerText = s;
  }

  window.borrar = i => {
    lista.splice(i,1);
    dibujar();
    calcular();
  };

  window.editar = i => {
    const fila = cuerpo.querySelector(`tr[data-i="${i}"]`);
    const p    = lista[i];
    // obtengo stock para este id
    const opt  = selProd.querySelector(`option[value="${p.id}"]`);
    const stock= Number(opt.dataset.stock);

    fila.innerHTML = `
      <td>${p.nombre}</td>
      <td>
        <input 
          type="number" 
          id="edit-${i}" 
          class="form-control form-control-sm" 
          value="${p.cantidad}" 
          min="1" 
          max="${stock}"
        >
      </td>
      <td>${p.precio}</td>
      <td>${p.total}</td>
      <td>
        <button class="btn btn-success btn-sm me-1" onclick="guardar(${i})">💾</button>
        <button class="btn btn-secondary btn-sm" onclick="dibujar()">↩️</button>
      </td>
    `;
  };

  window.guardar = i => {
    const n = Number(document.getElementById(`edit-${i}`).value);
    const opt = selProd.querySelector(`option[value="${lista[i].id}"]`);
    const stock = Number(opt.dataset.stock);
    const excl = lista
      .filter((x,idx)=> x.id===lista[i].id && idx!==i)
      .reduce((s,x)=>s + x.cantidad,0);

    if (n<=0 || n+excl>stock) {
      return alert(`❌ Cantidad inválida. Disponible restante: ${stock-excl}`);
    }

    lista[i].cantidad = n;
    lista[i].total    = (lista[i].precio * n).toFixed(2);
    dibujar();
    calcular();
  };

  btnOk.onclick = ()=>{
    if (!lista.length) {
      return alert('📋 Agregue al menos un producto.');
    }

    const cli = document.getElementById('cliente').value;
    if (!cli) {
      return alert('🧑 Seleccione un cliente.');
    }
    const vendedor = document.getElementById('vendedor')?.value;
    if (!vendedor) {
      return alert('Seleccione un vendedor.');
    }
    const fecha = fechaIn.value;
    const fd    = new FormData();
    fd.append('cliente_id', cli);
    fd.append('vendedor_id', vendedor);
    fd.append('fecha', fecha);
    fd.append('productos', JSON.stringify(lista));

    fetch('guardar_pedido.php',{ method: 'POST', body: fd })
      .then(r => r.text())
      .then(msg => {
        // Si el mensaje inicia con ❌, es un error: lo mostramos y NO cerramos el modal.
        if (msg.trim().startsWith('❌')) {
          return alert(msg); 
        }
        // Si llegamos aquí, fue EXITOSO: cerramos y recargamos.
        alert(msg);
        lista.length = 0;
        dibujar();
        calcular();
        document.getElementById('pedidoForm').reset();
        bootstrap.Modal.getInstance(document.getElementById('modalPedido')).hide();

        // Recarga SOLO la pestaña de pedidos:
        if (typeof recargarTabVistaPedidos === 'function') {
          recargarTabVistaPedidos();
        }
      })
      .catch(err => {
        console.error('Error al guardar:', err);
        alert('❌ Error en la petición.');
      });
  };
}

// Función para facturar un pedido

let pedidoIdAFacturar = null;
globalThis.facturarPedido = function(pedidoId) {
  pedidoIdAFacturar = pedidoId;
  const modal = new bootstrap.Modal(document.getElementById('modalFechaFacturacion'));
  document.getElementById('inputFechaFacturacion').value = new Date().toISOString().split('T')[0];
  modal.show();
};

document.addEventListener('DOMContentLoaded', function() {
  const btnFacturarConFecha = document.getElementById('btnFacturarConFecha');
  if (btnFacturarConFecha) {
    btnFacturarConFecha.addEventListener('click', function() {
      const fecha = document.getElementById('inputFechaFacturacion').value;
      if (!fecha) {
        alert('Selecciona una fecha.');
        return;
      }
      const modal = bootstrap.Modal.getInstance(document.getElementById('modalFechaFacturacion'));
      modal.hide();
      fetch('facturar_pedido.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'pedido_id=' + encodeURIComponent(pedidoIdAFacturar) + '&fecha=' + encodeURIComponent(fecha)
      })
      .then(res => res.text())
      .then(msg => {
        alert(msg);
        if (typeof recargarTabVistaPedidos === 'function') {
          recargarTabVistaPedidos();
        }
      })
      .catch(err => {
        alert('❌ Error al facturar: ' + err.message);
      });
    });
  }
});

// Esto es importante: si cargas pedidos en una pestaña dinámica, asegúrate de ejecutar:
if (typeof configurarFormularioPedido === "function") configurarFormularioPedido();



