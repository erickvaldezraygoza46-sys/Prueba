<?php
include "conexion.php";
$id = $_GET['id'];
$u = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT * FROM usuarios WHERE id=$id"));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="estilos.css">
    

</head>
<body>

<div class="container">
    <h2>Editar Usuario</h2>

    <form method="post" action="actualizar.php">
        <input type="hidden" name="id" value="<?= $u['id'] ?>">

        <label>Nombre:</label>
        <input type="text" name="nombre" value="<?= $u['nombre'] ?>">

        <label>Correo:</label>
        <input type="email" name="correo" value="<?= $u['correo'] ?>">

        <button type="submit">Actualizar</button>
    </form>

    <a href="consulta.php">Cancelar</a>
</div>

</body>
</html>
