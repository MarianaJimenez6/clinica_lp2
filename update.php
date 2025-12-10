<?php
require "config/conexion.php";

$id = $_GET['id'];

$medico = mysqli_query($conexion, "SELECT * FROM medico WHERE id=$id");
$med = mysqli_fetch_assoc($medico);

$especialidades = mysqli_query($conexion, "SELECT * FROM especialidad");
$estados = mysqli_query($conexion, "SELECT * FROM estado_civil");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre   = $_POST['nombre'];
    $email    = $_POST['email'];
    $telefono = $_POST['telefono'];
    $estado   = $_POST['estado_civil'];
    $espec    = $_POST['especialidad'];

    $sql = "UPDATE medico SET 
                nombre='$nombre',
                email='$email',
                telefono='$telefono',
                id_estado_civil='$estado',
                id_especialidad='$espec'
            WHERE id=$id";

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
    <title>Editar Médico</title>
</head>
<body>

<h2>Editar Médico</h2>

<form method="POST">

    Nombre:<br>
    <input type="text" name="nombre" value="<?= $med['nombre'] ?>" required><br><br>

    Email:<br>
    <input type="email" name="email" value="<?= $med['email'] ?>" required><br><br>

    Teléfono:<br>
    <input type="text" name="telefono" value="<?= $med['telefono'] ?>"><br><br>

    Estado Civil:<br>
    <select name="estado_civil">
        <?php while ($ec = mysqli_fetch_assoc($estados)) { ?>
            <option value="<?= $ec['id'] ?>" 
                <?= $ec['id'] == $med['id_estado_civil'] ? "selected" : "" ?>>
                <?= $ec['nombre'] ?>
            </option>
        <?php } ?>
    </select><br><br>

    Especialidad:<br>
    <select name="especialidad">
        <?php while ($e = mysqli_fetch_assoc($especialidades)) { ?>
            <option value="<?= $e['id'] ?>" 
                <?= $e['id'] == $med['id_especialidad'] ? "selected" : "" ?>>
                <?= $e['nombre'] ?>
            </option>
        <?php } ?>
    </select><br><br>

    <button type="submit">Actualizar</button>
</form>

</body>
</html>
