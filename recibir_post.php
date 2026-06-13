<?php
//Recibir datos del formulario POST
$nombre = $_POST["nombre"];
$correo = $_POST["correo"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos POST - Sitio Web Educativo</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Datos Recibidos por POST</h1>
    </header>

    <div class="contenido">
        <div class="datos-recibidos">
            <h4> Formulario enviado correctamente!</h4>
            <p><strong>Nombre:</strong> <?= $nombre ?></p>
            <p><strong>Correo electrónico:</strong> <?= $correo ?></p>
        </div>
    </div>

    <p><a href="contacto.php">← Regresar al Formulario</a></p>
    <p><a href="index.php">← Regresar al Inicio</a></p>
</body>
</html>