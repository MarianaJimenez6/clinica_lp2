<?php include("includes/header.php")?>
<?php 
include("Usuarios.php");  
include("FileManager.php");  
?>

    <div class ="card text-center">
        <div class="card-body">
            <h1 class="card-title">LEER DATOS</h1>
            <p class="card-text">Los siguientes son los datos guardados hasta el momento:</p>
        
            <div class="table-responsive-sm">
                <table class="table">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>usuario</th>
                            <th>clave</th>
                            <th>email</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
$fileManager = new FileManager('data.txt');
$registros = $fileManager->leer();
foreach ($registros as $index => $registro) {
    list($id,$usuario,$clave,$email) = explode(',', $registro);
    //echo "<li>$id - $usuario - $clave (<a href='editar.php?index=$index'>Editar</a> | <a href='eliminar.php?index=$index'>Eliminar</a>)</li>";
    ?>
                            <tr>
                                <td><?php echo $id;?></td>
                                <td><?php echo $usuario?></td>
                                <td><?php echo $clave?></td>
                                <td><?php echo $email?></td>
                            </tr>
                        <?php } ?>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div> 

<?php include("includes/footer.php")?>
