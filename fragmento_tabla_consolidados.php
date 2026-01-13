<?php
// Fragmento para tabla de consolidados en vista_reporte_consolidados.php
include 'conexion.php';
$res = $conn->query("SELECT c.id, c.fecha, cam.codigo_camion, cam.placa FROM consolidados c JOIN camiones cam ON c.camion_id=cam.id ORDER BY c.fecha DESC, c.id DESC");
?>
<table class="table table-bordered table-sm mt-4">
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
        <td>
          <button class="btn btn-sm btn-primary imprimir-planilla" data-id="<?= $row['id'] ?>">Imprimir PDF</button>
        </td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>
