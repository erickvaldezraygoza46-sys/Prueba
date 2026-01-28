<?php
include "conexion.php";

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$correo = $_POST['correo'];

mysqli_query($conexion,"UPDATE usuarios SET nombre='$nombre', correo='$correo' WHERE id=$id");

header("Location: consulta.php");
?>
