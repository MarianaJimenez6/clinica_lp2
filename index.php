<?php
require "config/conexion.php";

$sql = "SELECT m.id, m.nombre, m.email, m.telefono,
            e.nombre AS especialidad,
            ec.nombre AS estado_civil
        FROM medico m
        INNER JOIN especialidad e ON m.id_especialidad = e.id
        INNER JOIN estado_civil ec ON m.id_estado_civil = ec.id";

$resultado = mysqli_query($conexion, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Listado de Médicos</title>
</head>
<body>

<h2>Listado de Médicos</h2>

<a href="create.php">Registrar Médico</a>
<br><br>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Especialidad</th>
        <th>Estado Civil</th>
        <th>Acciones</th>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($resultado)) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nombre'] ?></td>
        <td><?= $row['email'] ?></td>
        <td><?= $row['telefono'] ?></td>
        <td><?= $row['especialidad'] ?></td>
        <td><?= $row['estado_civil'] ?></td>
        <td>
            <a href="update.php?id=<?= $row['id'] ?>">Editar</a> |
            <a href="delete.php?id=<?= $row['id'] ?>">Eliminar</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
