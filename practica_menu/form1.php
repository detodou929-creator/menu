<?php
// Formulario de retroalimentación - Formulario 1
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario 1</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Formulario de retroalimentación</h1>
        <p>Llene este formulario para ayudarnos a mejorar nuestro sitio.</p>
    </header>

    <main>
        <form action="recibe1.php" method="POST">
            <!-- Datos ocultos de control y destino -->
            <input type="hidden" id="destinatario" name="destinatario" value="cid777i7@gmail.com">
            <input type="hidden" id="asunto" name="asunto" value="Formulario de retroalimentación">
            <input type="hidden" id="redirigir" name="redirigir" value="principal.html">

            <fieldset>
                <legend>Información del remitente</legend>
                <p>
                    <label for="nombre">Nombre:</label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        size="25"
                        minlength="2"
                        maxlength="30"
                        placeholder="Ej. Gabriel Cid"
                        required
                    >
                </p>
            </fieldset>

            <p>
                <button type="submit">Enviar</button>
                <button type="reset">Borrar</button>
            </p>
        </form>

        <nav aria-label="Navegación principal">
            <a href="menu.php">Volver al menú</a>
        </nav>
    </main>
</body>
</html>