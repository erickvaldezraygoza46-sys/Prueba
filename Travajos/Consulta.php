<?php
include "conexion.php";
$resultado = mysqli_query($conexion, "SELECT * FROM usuarios");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios Registrados</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<div class="container">
    <h2>Usuarios Registrados</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Correo</th>
            <th>Fecha Nacimiento</th>
            <th>Sexo</th>
            <th>País</th>
            <th>Acciones</th>
        </tr>

        <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
        <tr>
            <td><?= $fila['id']; ?></td>
            <td><?= $fila['nombre']; ?></td>
            <td><?= $fila['apellido']; ?></td>
            <td><?= $fila['correo']; ?></td>
            <td><?= $fila['fecha_nacimiento']; ?></td>
            <td><?= $fila['sexo']; ?></td>
            <td><?= $fila['pais']; ?></td>
            <td>
                <a href="editar.php?id=<?= $fila['id']; ?>">Editar</a> |
                <a href="eliminar.php?id=<?= $fila['id']; ?>"
                   onclick="return confirm('¿Eliminar usuario?')">Eliminar</a>
            </td>
        </tr>
        <?php } ?>
    </table>

    <br>
    <a href="index.php">Volver</a>
</div>

</body>
</html>
