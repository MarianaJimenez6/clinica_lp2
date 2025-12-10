<?php
require "config/db.php";

$id = $_GET['id'];

mysqli_query($db, "DELETE FROM Medico WHERE id=$id");

header("Location: index.php");
exit;
?>