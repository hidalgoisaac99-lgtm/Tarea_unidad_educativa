<?php
//recibir datos del enlace GET
$seccion = $_GET["seccion"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos Get - Sitio Web Educativo</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Datos Recibidos por GET</h1>
    </header>

    <div class="contenido">
        <div class="mensaje-seccion">
            <h3> Sección seleccionada: <strong><?= $seccion ?></strong></h3>
            <p>Has navegado a la sección de <?= $seccion ?>.</p>
        </div>
    </div>

    <p><a href="index.php">← Regresar al Inicio</a></p>
</body>
</html>