function inicializarEventosProductos() {
    // EDITAR
    document.querySelectorAll('.editar-prod-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        const fila = this.closest('tr');
        fila.querySelectorAll('span.texto').forEach(el => el.classList.add('d-none'));
        fila.querySelectorAll('input').forEach(el => el.classList.remove('d-none'));

        fila.querySelector('.editar-prod-btn').classList.add('d-none');
        fila.querySelector('.guardar-prod-btn').classList.remove('d-none');

        // Guardar valores originales para cancelar
        fila.dataset.originalNombre = fila.querySelector('.campo-nombre input').value;
        fila.dataset.originalPrecio = fila.querySelector('.campo-precio input').value;

        // Agregar listener para Escape
        fila.querySelectorAll('input').forEach(input => {
          input.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
              // Restaurar valores originales
              fila.querySelector('.campo-nombre input').value = fila.dataset.originalNombre;
              fila.querySelector('.campo-precio input').value = fila.dataset.originalPrecio;
              // Ocultar inputs y mostrar texto
              fila.querySelectorAll('input').forEach(el => el.classList.add('d-none'));
              fila.querySelectorAll('span.texto').forEach(el => el.classList.remove('d-none'));
              // Mostrar botón editar, ocultar guardar
              fila.querySelector('.editar-prod-btn').classList.remove('d-none');
              fila.querySelector('.guardar-prod-btn').classList.add('d-none');
            }
          });
        });
      });
    });

    // GUARDAR
    document.querySelectorAll('.guardar-prod-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        const fila = this.closest('tr');
        const id = fila.getAttribute('data-id');
        const nombre = fila.querySelector('.campo-nombre input').value.trim();
        const precio = parseFloat(fila.querySelector('.campo-precio input').value);
        //const stock = parseInt(fila.querySelector('.campo-stock input').value);

        if (!nombre || isNaN(precio) /*|| isNaN(stock)*/) {
          alert("Por favor, completa todos los campos correctamente.");
          return;
        }

        const formData = new FormData();
        formData.append('id', id);
        formData.append('nombre', nombre);
        formData.append('precio', precio);
        //formData.append('stock', stock);

        fetch('editar_producto.php', {
          method: 'POST',
          body: formData
        })
        .then(res => res.text())
        .then(msg => {
          document.getElementById('mensajeAccionProducto').innerHTML = `<p class='text-success'>${msg}</p>`;
          abrirVistaComoPestania('📦 Ver Productos', 'mostrar_productos.php', true); // recarga pestaña productos
        });
      });
    });

  // ELIMINAR (de nuevo por si falta)
  document.querySelectorAll('.eliminar-prod-btn').forEach(btn => {
    btn.addEventListener('click', function () {
      const fila = this.closest('tr');
      const id = fila.getAttribute('data-id');

      if (!id) return;

      if (confirm('¿Seguro que deseas eliminar este producto?')) {
        fetch('eliminar_producto.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          body: 'id=' + encodeURIComponent(id)
        })
        .then(res => res.text())
        .then(msg => {
          document.getElementById('mensajeAccionProducto').innerHTML = `<p class="text-info">${msg}</p>`;
          abrirVistaComoPestania('📦 Ver Productos', 'mostrar_productos.php', true);
        });
      }
    });
  });


  //Crear producto desde modal
  const formCrear = document.getElementById('formCrearProducto');
  if (formCrear) {
    formCrear.addEventListener('submit', function (e) {
      e.preventDefault();
      const formData = new FormData(this);

      fetch('crear_producto.php', {
        method: 'POST',
        body: formData
      })
        .then(r => r.text())
        .then(msg => {
          alert(msg);
          const modalElement = document.getElementById('modalCrearProducto');
          if (modalElement) {
            const modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
            modal.hide();
          } else {
            console.error('❌ No se encontró el modal "modalCrearProducto".');
          }
          abrirVistaComoPestania('📦 Ver Productos', 'mostrar_productos.php', true);
        });
    });
  }

/*const form = document.getElementById('formCrearProducto');
if (form) {
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    const formData = new FormData(form);

    fetch('crear_producto.php', {
      method: 'POST',
      body: formData
    })
      .then(r => r.text())
      .then(msg => {
        document.getElementById('mensajeAccionProducto').innerHTML = msg;

        const modal = bootstrap.Modal.getInstance(document.getElementById('modalCrearProducto'));
        modal.hide();

        loadPHPContent('mostrar_productos.php'); // Recarga solo productos
      })
      .catch(() => {
        document.getElementById('mensajeAccionProducto').innerHTML =
          "<p class='text-danger'>❌ Error al registrar el producto.</p>";
      });
  });
}*/
}

window.abrirModalCrearProducto = function () {
  const modalElement = document.getElementById('modalCrearProducto');
  if (modalElement) {
    const modal = bootstrap.Modal.getInstance(modalElement) || new bootstrap.Modal(modalElement);
    modal.show();
  } else {
    console.error('❌ No se encontró el modal "modalCrearProducto".');
  }
};

// Inicializar eventos al cargar el archivo
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', inicializarEventosProductos);
} else {
  inicializarEventosProductos();
}
