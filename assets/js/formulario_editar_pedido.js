
function inicializarEventosEditarPedido() {
  const btnAgregar = document.getElementById('editar-agregarProducto');
  const tabla = document.querySelector('#editar-tablaProductos tbody');
  const template = document.getElementById('editar-templateProducto');
  const form = document.getElementById('formEditarPedido');

  btnAgregar?.addEventListener('click', () => {
    const nuevaFila = template.content.cloneNode(true);
    tabla.appendChild(nuevaFila);
  });

  tabla?.addEventListener('click', e => {
    if (e.target.classList.contains('eliminar-producto')) {
      e.target.closest('tr').remove();
    }
  });

  tabla?.addEventListener('change', function (e) {
    if (e.target.classList.contains('producto-select')) {
      const select = e.target;
      const productoId = select.value;
      const fila = select.closest('tr');

      if (productoId) {
        fetch('obtener_precio.php?id=' + productoId)
          .then(res => res.json())
          .then(data => {
            fila.querySelector('input[name="precio[]"]').value = data.precio ?? 0;
            select.dataset.stock = data.stock ?? 0;
          });
      }
    }
  });

  form?.addEventListener('submit', function (e) {
    e.preventDefault();

    let valido = true;
    const cantidades = {};
    const filas = tabla.querySelectorAll('tr');

    for (const fila of filas) {
      const select = fila.querySelector('.producto-select');
      const inputOculto = fila.querySelector('input[type="hidden"][name="producto_id[]"]');
      const cantidadInput = fila.querySelector('input[name="cantidad[]"]');
      const cantidadOriginalInput = fila.querySelector('input[name="cantidad_original[]"]');

      const cantidad = Number(cantidadInput?.value ?? 0);
      const cantidadOriginal = Number(cantidadOriginalInput?.value ?? 0);

      let productoId = null;
      let stock = null;

      if (select && select.value) {
        productoId = select.value;
        stock = Number(select.dataset.stock ?? 0);
      } else if (inputOculto) {
        productoId = inputOculto.value;
        const xhr = new XMLHttpRequest();
        xhr.open("GET", "obtener_precio.php?id=" + productoId, false);
        xhr.send(null);
        try {
          const data = JSON.parse(xhr.responseText);
          stock = Number(data.stock ?? 0);
        } catch (err) {
          stock = 0;
        }
      }

      if (!productoId || isNaN(cantidad) || cantidad <= 0) {
        alert('❌ Complete todos los campos de producto correctamente.');
        valido = false;
        break;
      }

      // Calcular el total acumulado considerando cantidad original
      const acumulado = (cantidades[productoId] ?? 0) + cantidad;
      const permitido = stock + cantidadOriginal; // se suma lo que ya tenía

      if (acumulado > permitido) {
        alert(`❌ Stock insuficiente para el producto ID ${productoId}. Disponible: ${stock}, ya tenía: ${cantidadOriginal}, solicitado total: ${acumulado}`);
        valido = false;
        break;
      }

      cantidades[productoId] = acumulado;
    }

    if (!valido) return;

    const formData = new FormData(form);
    // Asegurarse de enviar vendedor_id si existe el campo
    const vendedor = document.getElementById('vendedor')?.value;
    if (vendedor) formData.set('vendedor_id', vendedor);
    fetch('actualizar_pedido.php', {
      method: 'POST',
      body: formData
    })
      .then(r => r.text())
      .then(res => {
        alert(res);
        const modal = bootstrap.Modal.getInstance(document.getElementById('modalDetallePedido'));
        modal.hide();
        if (typeof recargarTabVistaPedidos === 'function') {
          recargarTabVistaPedidos();
        }
      });
  });
}