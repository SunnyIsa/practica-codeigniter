<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

</head>
<body>
    <h2><?= isset($vehiculo) ? 'Editar ':'Nuevo ' ?>Producto</h2>
    <?php
    $accion=isset($vehiculo)
        ? site_url('vehiculos/actualizar/'.$vehiculo['id'])
        : site_url('vehiculos/guardar');
    ?>
    <?= form_open($accion) ?>
    <div class="m-3"  >
        <label for="" class="form-label">Marca</label>
        <input type="text" name="marca" class="form-control" value="<?= isset($vehiculo)?$vehiculo['marca']: set_value('marca')?>" required><br>
         <label for="" class="form-label">Modelo</label>
        <input type="text" name="modelo" class="form-control" value="<?= isset($vehiculo)?$vehiculo['modelo']: set_value('modelo')?>" required><br>
        <label for="" class="form-label">Placa</label>
        <input type="text" name="placa" class="form-control" value="<?= isset($vehiculo)?$vehiculo['placa']: set_value('placa')?>" required><br>
        <label for="" class="form-label">Año de fabricacion</label>
        <input type="text" name="anio_fabricacion" class="form-control" value="<?= isset($vehiculo)?$vehiculo['anio_fabricacion']: set_value('anio_fabricacion')?>" required><br>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a class="btn btn-secondary" href="<?=site_url('vehiculos') ?>">Cancelar</a>
    </div>
    <?= form_close() ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

</body>
</html>