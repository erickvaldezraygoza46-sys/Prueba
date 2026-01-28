<?php
include "conexion.php";

$nombre=$_POST['nombre'];
$apellido=$_POST['apellido'];
$correo=$_POST['correo'];
$pass=$_POST['contrasena'];
$pass2=$_POST['contrasena2'];
$fecha=$_POST['fec'];
$sexo=$_POST['sexo'];
$pais=$_POST['pais'];

if($pass != $pass2){
    die("Contraseñas no coinciden");
}

$hash = password_hash($pass, PASSWORD_DEFAULT);

mysqli_query($conexion,"INSERT INTO usuarios
(nombre,apellido,correo,fecha_nacimiento,sexo,pais,password_hash)
VALUES('$nombre','$apellido','$correo','$fecha','$sexo','$pais','$hash')");

header("Location: consulta.php");
?>
