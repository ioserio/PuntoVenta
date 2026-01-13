<?php
// listar_consolidados.php
include 'conexion.php';
$filtroFecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
$where = '';
if ($filtroFecha) {
  $fecha = $conn->real_escape_string($filtroFecha);
  $where = "WHERE DATE(c.fecha) = '$fecha'";
}
$sql = "SELECT c.id, c.fecha, cam.codigo_camion, cam.placa FROM consolidados c JOIN camiones cam ON c.camion_id=cam.id $where ORDER BY c.fecha DESC, c.id DESC";
$res = $conn->query($sql);
?>
<table class="table table-bordered table-sm">
  <thead>
    <tr>
      <th>ID</th>
      <th>Fecha</th>
      <th>Camión</th>
      <th>Placa</th>
      <th></th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $res->fetch_assoc()): ?>
      <tr data-id="<?= $row['id'] ?>">
        <td><?= $row['id'] ?></td>
        <td><?php
          $fecha = explode(' ', $row['fecha'])[0];
          $partes = explode('-', $fecha);
          echo $partes[2] . '-' . $partes[1] . '-' . $partes[0];
        ?></td>
        <td><?= htmlspecialchars($row['codigo_camion']) ?></td>
        <td><?= htmlspecialchars($row['placa']) ?></td>
  
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
