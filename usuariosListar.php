<?php
include("config/conexion.php");

$sql = "*SELECT * FROM Medicos";
$resultado = mysqli_query($conexion, $sql);
?>

<h2>Lista de Médicos</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Email</th>
    </tr>

    <?php while($fila = mysqli_fetch_assoc($resultado)) { ?>
    <tr>
        <td><?php echo $fila['id']; ?></td>
        <td><?php echo $fila['nombre']; ?></td>
        <td><?php echo $fila['email']; ?></td>
    </tr>
    <?php } ?>
</table>