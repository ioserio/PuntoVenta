<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header('Location: login.html');
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>
   RikFlex
  </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/chart.js">
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js">
  </script>
  <style>
   body {
      background: #f0f2f5;
      margin: 0;
    }
    .navbar {
      background-color: #0d6efd;
      z-index: 1050;
    }
    .navbar .nav-link, .navbar-brand {
      color: white;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .navbar .nav-link:hover {
      color: #ffde59;
      transform: scale(1.1);
    }
    .navbar .nav-link i {
      margin-right: 5px;
    }
    .sidebar {
      width: 250px;
      background-color: #343a40;
      height: calc(100vh - 56px);
      position: fixed;
      top: 56px;
      left: 0;
      padding-top: 20px;
      color: white;
      z-index: 1030;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .sidebar a {
      color: white;
      display: block;
      padding: 10px 20px;
      text-decoration: none;
    }
    .sidebar a:hover {
      background-color: #495057;
    }
    .card-metric {
      color: white;
      padding: 1.5rem;
      border-radius: 1rem;
      text-align: center;
      font-size: 1.2rem;
    }
    .card-metric.green {
      background: linear-gradient(45deg, #28a745, #218838);
    }
    .card-metric.blue {
      background: linear-gradient(45deg, #007bff, #0056b3);
    }
    .card-metric.yellow {
      background: linear-gradient(45deg, #ffc107, #e0a800);
    }
    .content-area {
      margin-left: 250px;
      padding: 100px 20px 20px 20px;
    }
    .logout {
      padding: 10px 20px;
      text-align: center;
    }
    .logout a {
      color: white;
      text-decoration: none;
      display: inline-block;
      background-color: #dc3545;
      padding: 8px 16px;
      border-radius: 5px;
      transition: background-color 0.3s ease;
    }
    .logout a:hover {
      background-color: #c82333;
    }
  </style>
 </head>
 <body>
  <!-- Barra superior -->
  <nav class="navbar navbar-expand-lg fixed-top">
   <div class="container-fluid">
    <a class="navbar-brand" href="#" onclick="goToInicio()">
     <i class="fas fa-chart-line me-2">
     </i>
     RikFlex
    </a>
    <ul class="navbar-nav ms-auto">
     <li class="nav-item">
      <a class="nav-link" onclick="toggleMainMenu('adminMenu')">
       <i class="fas fa-cogs">
       </i>
       Administración
      </a>
     </li>
     <li class="nav-item">
      <a class="nav-link" onclick="toggleMainMenu('ventaMenu')">
       <i class="fas fa-shopping-cart">
       </i>
       Venta
      </a>
     </li>
     <li class="nav-item">
      <a class="nav-link" onclick="toggleMainMenu('distribucionMenu')">
       <i class="fas fa-truck">
       </i>
       Distribucion
      </a>
     </li>
     <li class="nav-item">
      <a class="nav-link" onclick="toggleMainMenu('almacenMenu')">
       <i class="fas fa-box">
       </i>
       Almacén
      </a>
     </li>
     <li class="nav-item">
      <a class="nav-link" onclick="toggleMainMenu('contabilidadMenu')">
       <i class="fas fa-calculator">
       </i>
       Contabilidad
      </a>
     </li>
     <li class="nav-item">
      <a class="nav-link" onclick="toggleMainMenu('reportesMenu')">
       <i class="fas fa-chart-bar">
       </i>
       Reportes
      </a>
     </li>
    </ul>
   </div>
  </nav>
  <!-- Panel lateral -->
  <div class="sidebar" id="sidebar">
   <div>
    <div id="adminMenu" style="display:none;">
     <a href="#" onclick="toggleSubMenu('usuariosMenu')">
      Usuarios
      <i class="fas fa-chevron-down">
      </i>
     </a>
     <div id="usuariosMenu" style="display:none;">
      <a href="#" onclick="abrirVistaComoPestania('🧑‍💼 Ver Usuarios', 'mostrar_usuarios.php')">
      Usuarios
      </a>
     </div>
     <!---<a href="#" onclick="toggleSubMenu('estudiantesMenu')">
      Estudiantes
      <i class="fas fa-chevron-down">
      </i>
     </a>
     <div id="estudiantesMenu" style="display:none;">
      <a href="#" onclick="loadContent('verEstudiantes')">
       Estudiantes
      </a>
      <a href="#" onclick="abrirVistaComoPestania('🎓 Ver Estudiantes', 'mostrar_estudiantes.php')">
       Ver Estudiantes
      </a>
     </div>-->
    </div>
    <div id="ventaMenu" style="display:none;">
     <a href="#" onclick="toggleSubMenu('ventaSubMenu')">
      Venta
      <i class="fas fa-chevron-down">
      </i>
     </a>
     <div id="ventaSubMenu" style="display:none;">
      <a href="#" onclick="abrirVistaComoPestania('🧾 Pedidos', 'vista_pedidos.php')">
       Pedidos
      </a>
      <!--<a href="#" onclick="loadContent('notaCreditoVenta')">
       Nota de crédito
      </a>-->
     </div>
     <a href="#" onclick="toggleSubMenu('comprobanteMenu')">
      Comprobante
      <i class="fas fa-chevron-down">
      </i>
     </a>
     <div id="comprobanteMenu" style="display:none;">
      <a href="#" onclick="abrirVistaComoPestania('🧾 Comprobantes', 'vista_comprobantes.php')">
       <i class="fas fa-file-invoice"></i> Comprobantes
      </a>
     </div>
     <a href="#" onclick="toggleSubMenu('MaestrosMenu')">
      Maestros
      <i class="fas fa-chevron-down">
      </i>
     </a>
     <div id="MaestrosMenu" style="display:none;">
      <a href="#" onclick="abrirVistaComoPestania('👤 Clientes', 'mostrar_cliente.php')">
      Clientes
      </a>
      <a href="#" onclick="abrirVistaComoPestania('👤 Vendedores', 'vista_vendedores.php')">
       Vendedores
      </a>
      <a href="#" onclick="abrirVistaComoPestania('👤 Asignar Rutas a Vendedores', 'vista_vendedores_rutas.php')">
       Asignar Rutas a Vendedores
      </a>
      <a href="#" onclick="abrirVistaComoPestania('👤 Rutas', 'vista_rutas.php')">
       Rutas
      </a>
     </div>
    </div>
    <div id="distribucionMenu" style="display:none;">
     <a href="#" onclick="toggleSubMenu('camionesMenu')">
      Consolidados
      <i class="fas fa-chevron-down">
      </i>
     </a>
     <div id="camionesMenu" style="display:none;">
      <a href="#" onclick="abrirVistaComoPestania('🚚 Ver Consolidados', 'vista_consolidados.php')">
      Consolidados de carga
      </a>
     </div>
     <a href="#" onclick="toggleSubMenu('maestrosCamionesMenu')">
      Maestros
      <i class="fas fa-chevron-down">
      </i>
     </a>
     <div id="maestrosCamionesMenu" style="display:none;">
      <a href="#" onclick="abrirVistaComoPestania('🚚 Ver Camiones', 'vista_camiones.php')">
      Camiones
      </a>
      <a href="#" onclick="abrirVistaComoPestania('🚚 Asignar Rutas a Camiones', 'vista_asignar_rutas_camiones.php')">
      Asignar Rutas a Camiones
      </a>
     </div>
     <a href="#" onclick="toggleSubMenu('ReportescamionesMenu')">
      Reportes
      <i class="fas fa-chevron-down">
      </i>
     </a>
     <div id="ReportescamionesMenu" style="display:none;">
      <a href="#" onclick="abrirVistaComoPestania('📊 Reporte de Consolidados', 'vista_reporte_consolidados.php')">
       Reportes
      </a>
     </div>
    </div>
    <div id="almacenMenu" style="display:none;">
     <a href="#" onclick="toggleSubMenu('inventarioMenu')">
      Inventario
      <i class="fas fa-chevron-down">
      </i>
     </a>
     <div id="inventarioMenu" style="display:none;">
      <a href="#" onclick="abrirVistaComoPestania('📦 Ver Inventarios', 'vista_inventarios.php')">
       Inventario
      </a>
      <!--<a href="#" onclick="loadContent('nuevoInventario')">
       Nuevo
      </a>-->
      <!--<a href="#" onclick="loadContent('inventariosRealizados')">
       Inventarios realizados
      </a>-->
     </div>
     <a href="#" onclick="toggleSubMenu('ingresoMenu')">
      Ingreso
      <i class="fas fa-chevron-down">
      </i>
     </a>
     <div id="ingresoMenu" style="display:none;">
      <a href="#" onclick="abrirVistaComoPestania('📦 Ingresar Compras', 'vista_ingresos.php')">
       📦 Ingresar Compras
      </a>
     </div>
     <a href="#" onclick="toggleSubMenu('ProductosMenu')">
      Productos
      <i class="fas fa-chevron-down">
      </i>
     </a>
     <div id="ProductosMenu" style="display:none;">
      <a href="#" onclick="abrirVistaComoPestania('📦 Ver Productos', 'mostrar_productos.php')">
       Ver Productos
      </a>
     </div>
    </div>
    <div id="contabilidadMenu" style="display:none;">
    <a href="#" onclick="loadContent('balanceGeneral')">
      Balance General
    </a>
     <a href="#" onclick="loadContent('libroDiario')">
      Libro Diario
     </a>
    </div>
    <div id="reportesMenu" style="display:none;">
     <a href="#" onclick="toggleSubMenu('reportesGeneralesMenu')">
      Reportes Generales
      <i class="fas fa-chevron-down">
      </i>
     </a>
      <div id="reportesGeneralesMenu" style="display:none;">
        <a href="#" onclick="abrirVistaComoPestania('👤 Reporte de ventas', 'vista_reporte_ventas.php')">
        Reporte de ventas
        </a>
      </div>
    </div>
   </div>
   <div class="logout">
    <a href="logout.php">
     <i class="fas fa-sign-out-alt me-2">
     </i>
     Cerrar Sesión
    </a>
   </div>
  </div>
  <!-- Área de contenido central -->
  <div class="content-area" id="mainContent">
   <!--Contenedor de pestañas dinámicas -->
   <ul class="nav nav-tabs" id="tabsContainer" role="tablist">
   </ul>
   <div class="tab-content border border-top-0 p-2" id="tabContentContainer">
    <div class="text-center text-muted p-5" id="bienvenidaPanel">
     <h1>Bienvenido</h1>
     <p>Selecciona una opción del menú lateral para comenzar.</p>
    </div>
   </div>
  </div>

  <script>
   function toggleMainMenu(id) {
    const allMenus = ['adminMenu', 'ventaMenu', 'almacenMenu', 'contabilidadMenu', 'reportesMenu','distribucionMenu'];
    allMenus.forEach(menuId => {
      const menu = document.getElementById(menuId);
      if (menu) menu.style.display = 'none';
    });
    const selected = document.getElementById(id);
    if (selected) selected.style.display = 'block';
  }
  </script>
  <script>
   function toggleSubMenu(id) {
    const submenu = document.getElementById(id);
    if (submenu) {
      submenu.style.display = (submenu.style.display === 'none') ? 'block' : 'none';
    }
  }
  </script>
  <script>
   const tabsContainer = document.getElementById('tabsContainer');
  if (tabsContainer) {
    tabsContainer.addEventListener('click', () => {
      const bienvenida = document.getElementById('bienvenidaPanel');
      if (bienvenida) bienvenida.remove();
    });
  }
  </script>
  <script src="assets/js/tabs.js"></script>
  <script src="assets/js/productos.js"></script>
  <script src="assets/js/usuarios.js"></script>
  <script src="assets/js/pedidos.js"></script>
  <script src="assets/js/formulario_pedido.js"></script>
  <script src="assets/js/formulario_editar_pedido.js"></script>
  <script src="assets/js/formulario_ingreso.js"></script>
  <script src="assets/js/comprobantes.js"></script>
  <script src="assets/js/rutas.js"></script>
  <script src="assets/js/clientes.js"></script>
  <script src="assets/js/camiones.js"></script>
  <script src="assets/js/asignar_rutas_camiones.js"></script>
  <script src="assets/js/vendedores.js"></script>
  <script src="assets/js/vendedores_rutas.js"></script>
  <script src="assets/js/consolidados.js"></script>
  <script src="assets/js/reporte_ventas.js"></script>
  <script src="assets/js/reporte_consolidados.js"></script>
  <script src="assets/js/reporte_consolidados_pdf.js"></script>
  <script src="assets/js/reporte_resumen_camiones_pdf.js"></script>
  <script src="assets/js/reporte_resumen_camiones_excel.js"></script>
  <script src="assets/js/comprobantes_checkall.js"></script>
  <script src="assets/js/imprimir_comprobantes.js"></script>
  <script src="assets/js/inventarios.js"></script>
  <script src="assets/js/inventario_detalle_edicion.js"></script>
  <script src="assets/js/checkbox_todos.js"></script>

 </body>
</html>
