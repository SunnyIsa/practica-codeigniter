<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>
<body>
    <h2>lista de vehiculos</h2>
    <a class="btn btn-success" href="<?=site_url('vehiculos/crear')?>">Nuevo</a>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>MARCA</th>
                <th>MODELO</th>
                <th>PLACA</th>
                <th>AÑO DE FABRICACION</th>
                <th>ACCIONES</th>
            </tr>
        </thead>
        <tbody class="table-group-divider">
            <?php foreach($vehiculos as $v): ?>
                <tr>
                    <td><?=$v['id']?></td>
                    <td><?=$v['marca']?></td>
                    <td><?=$v['modelo']?></td>
                    <td><?=$v['placa']?></td>
                    <td><?=$v['anio_fabricacion']?></td>
                    <td>
                        <a class="btn btn-primary" href="<?= site_url('vehiculos/editar/' . $v['id']) ?>">Editar</a>
                        <a class="btn btn-warning" href="<?= site_url('vehiculos/eliminar/' . $v['id']) ?>">eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

    
</body>
</html>