<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactos - Sitio Web Educativo</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Unidad Educativa Antonio Neumane</h1>
    </header>

    <nav>
        <a href="index.php">Inicio</a>
        <a href="unidades.php">Unidades</a>
        <a href="contactos.php">Contacto</a>
    </nav>

    <div class="contenido">
        <h2>Información de Contacto</h2>
        <p>Puedes contactar con nosotros utilizando el formulario abajo.</p>

        <div class="formulario">
            <h3> Formulario de Contacto</h3>
            <form action="recibir_post.php" method="POST">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ingresa tu nombre">

                <label for="correo">Correo electrónico:</label>
                <input type="text" id="correo" name="correo" placeholder="Ingresa tu correo">

                <button type="submit">Enviar Formulario</button>
            </form>
        </div>

        <p><a href="index.php">← Regresar al Inicio</a></p>
    </div>
</body>
</html>