<?php
// fragmento_selector_camiones.php
include 'conexion.php';
$res = $conn->query("SELECT id, codigo_camion, placa FROM camiones ORDER BY codigo_camion");
?>
<div class="mb-3">
  <label class="form-label"><b>Camiones a imprimir:</b></label>
  <div class="row">
    <?php while($row = $res->fetch_assoc()): ?>
      <div class="col-6 col-md-4">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="camiones[]" value="<?= $row['id'] ?>" id="camion_<?= $row['id'] ?>">
          <label class="form-check-label" for="camion_<?= $row['id'] ?>">
            N° <?= htmlspecialchars($row['codigo_camion']) ?> (<?= htmlspecialchars($row['placa']) ?>)
          </label>
        </div>
      </div>
    <?php endwhile; ?>
  </div>
</div>
