<?php 
include("Usuarios.php");  
include("FileManager.php");  
$fileManager = new FileManager('data.txt');

if (isset($_POST['guardar_registro'])){
    $id = $_POST['id'];
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];
    $email = $_POST['email'];
    //echo $nombres;
    //echo $direccion;


    $usuario= new Usuarios($id, $usuario,$clave,$email);
    $fileManager->guardar($usuario);

        ?>
        <script>alert("Registro Guardado");</script>
        
    <script>
    window.location = "index.php";
    </script>
<?PHP }?>