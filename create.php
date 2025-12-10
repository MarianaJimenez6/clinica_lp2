<?php
require "config/conexion.php";

// Obtener listas
$especialidades = mysqli_query($conexion, "SELECT * FROM especialidad");
$estados = mysqli_query($conexion, "SELECT * FROM estado_civil");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre   = $_POST['nombre'];
    $email    = $_POST['email'];
    $telefono = $_POST['telefono'];
    $id_estado = $_POST['estado_civil'];
    $id_espec  = $_POST['especialidad'];

    $sql = "INSERT INTO medico (nombre,email,telefono,id_estado_civil,id_especialidad)
            VALUES ('$nombre','$email','$telefono','$id_estado','$id_espec')";

    if (mysqli_query($conexion, $sql)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Error: " . mysqli_error($conexion);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Registrar Médico</title>
</head>
<body>

<h2>Registrar Médico</h2>

<form method="POST">

    Nombre:<br>
    <input type="text" name="nombre" required><br><br>

    Email:<br>
    <input type="email" name="email" required><br><br>

    Teléfono:<br>
    <input type="text" name="telefono"><br><br>

    Estado Civil:<br>
    <select name="estado_civil" required>
        <option value="">Seleccione</option>
        <?php while ($ec = mysqli_fetch_assoc($estados)) { ?>
            <option value="<?= $ec['id'] ?>"><?= $ec['nombre'] ?></option>
        <?php } ?>
    </select><br><br>

    Especialidad:<br>
    <select name="especialidad" required>
        <option value="">Seleccione</option>
        <?php while ($e = mysqli_fetch_assoc($especialidades)) { ?>
            <option value="<?= $e['id'] ?>"><?= $e['nombre'] ?></option>
        <?php } ?>
    </select><br><br>

    <button type="submit">Guardar</button>
</form>

</body>
</html>
