<?php include("conexion.php"); ?>
  
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Base de Datos Avanzado</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
<div class="container">
    <h1>Registro de Usuarios</h1>
<form method="post" action="registrar.php">

    <label>Nombre:</label><br>
    <input type="text" name="nombre" class="color"><br>

    <label>Apellido:</label><br>
    <input type="text" name="apellido" class="color"><br>

    <label>Género:</label><br>
    <input type="text" name="sexo" class="color"><br>

    <label>Correo Electrónico:</label><br>
    <input type="email" name="correo" class="color"><br>

    <label>Contraseña:</label><br>
    <input type="password" name="contrasena" class="color"><br><br>

    <label>Confirmar Contraseña:</label><br>
    <input type="password" name="contrasena2" class="color"><br><br>

    <label>Fecha de Nacimiento:</label><br>
    <input type="date" name="fec" class="color"><br><br>

    <label>País:</label><br>
    <input type="text" name="pais" class="color"><br><br>

    <button type="submit">Registrarse</button>

    
    
 </form>

 <br>

 <form action="consulta.php" method="post">
    <button type="submit">Consultar</button>
 </form>

 </div>



 </body>
 </html>
