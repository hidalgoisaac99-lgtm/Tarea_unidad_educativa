<?php
$seccion = $_GET["seccion"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unidades - Sitio Web Educativo</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Sitio Web de la Institución Educativa</h1>
    </header>

    <nav>
        <a href="index.php">Inicio</a>
        <a href="unidades.php">Unidades</a>
        <a href="contacto.php">Contacto</a>
    </nav>

    <div class="contenido">
        <div class="mensaje-seccion">
            <h3> Sección seleccionada: <strong><?= $seccion ?></strong></h3>
            <p>Has navegado a la sección de <?= $seccion ?>.</p>
        </div>

        <h2>Unidades Académicas</h2>
        <p>Describimos nuestras diferentes unidades académicas:</p>
        <ul>
            <li>Unidad de Ciencias Básicas</li>
            <li>Unidad de Tecnología</li>
            <li>Unidad de Humanidades</li>
        </ul>

        <p><a href="index.php">← Regresar al Inicio</a></p>
    </div>
</body>
</html>
