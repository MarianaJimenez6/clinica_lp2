<?php include("includes/header.php")?>
<?php
include("Usuarios.php");  
include("FileManager.php"); 
$fileManager = new FileManager('data.txt');

if (isset($_POST['update2'])){
    $index = $_POST['index'];
            $id = $_POST['id'];
            $usuario = $_POST['usuario'];
            $clave = $_POST['clave'];
            $email = $_POST['email'];

    $usuario= new Usuarios($id,$usuario, $clave,$email);
    $fileManager->actualizar($index, $usuario);
        ?>
        <script>alert("Registro actualizado");</script>
        <script>
        window.location = "index.php";
        </script>
        <?php 
    }

if (isset($_GET['index'])) {
    $index = $_GET['index'];
    $registros = $fileManager->leer();
    list($id,$usuario, $clave,$email) = explode(',', $registros[$index]);
} else {
    header('Location: index.php');
}
?>
<div class ="card text-center">
        <div class="card-body">
            <h1 class="card-title">ACTUALIZAR DATOS</h1>
            <p class="card-text">Los siguientes son los datos seleccionados para actualizar:</p>
        
            <form action="updateData.php?index=<?php echo $_GET['index']; ?>" method="POST">
            <input type="hidden" name="index" value="<?php echo $_GET['index']; ?>">
            <div class="form-group">
            <input type="text" name="id" value="<?php print $id;?>"
            class = "form-control" placeholder="Actualizar Nombres">
            </div>
            <div class="form-group">
            <input type="text" name="usuario" value="<?php print $usuario;?>"
            class = "form-control" placeholder="Actualizar Nombres">
            </div>
            <div class="form-group">
            <input type="text" name="clave" value="<?php print $clave;?>"
            class = "form-control" placeholder="Actualizar Nombres">
            </div>
            <div class="form-group">
            <input type="text" name="email" value="<?php print $email;?>"
            class = "form-control" placeholder="Actualizar Nombres">
            </div>
            <button class="btn btn-success" name="update2">Actualizar</button>
            </form>
        </div>
    </div>    

<?php include("includes/footer.php")?>
    
    
    