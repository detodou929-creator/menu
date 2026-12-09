<?php
// Formulario de retroalimentación detallado - Formulario 2
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario 2</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Formulario de retroalimentación</h1>
        <p>Llene este formulario para ayudarnos a mejorar nuestro sitio.</p>
    </header>

    <main>
        <form action="recibe2.php" method="POST">
            <!-- Campos ocultos de control -->
            <input type="hidden" id="destinatario" name="destinatario" value="cid777i7@gmail.com">
            <input type="hidden" id="asunto" name="asunto" value="Formulario de retroalimentación">
            <input type="hidden" id="redirigir" name="redirigir" value="principal.html">

            <fieldset>
                <legend>Datos de contacto y comentario</legend>
                <p>
                    <label for="nombre">Nombre:</label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        size="25"
                        minlength="2"
                        maxlength="50"
                        placeholder="Ej. Gabriel Cid"
                        required
                    >
                </p>

                <p>
                    <label for="email">E-mail:</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        size="25"
                        maxlength="100"
                        placeholder="correo@ejemplo.com"
                        required
                    >
                </p>

                <p>
                    <label for="comentario">Comentario:</label><br>
                    <textarea
                        id="comentario"
                        name="comentario"
                        rows="4"
                        cols="36"
                        minlength="5"
                        maxlength="500"
                        placeholder="Escribe aquí los comentarios."
                        required
                    ></textarea>
                </p>
            </fieldset>

            <fieldset>
                <legend>Preferencias y evaluación del sitio</legend>
                <p>
                    <strong>Cosas que les gustaron:</strong><br>
                    <input type="checkbox" id="gusto-diseno" name="cosasgustaron[]" value="Diseno">
                    <label for="gusto-diseno">Diseño del sitio</label>

                    <input type="checkbox" id="gusto-vinculos" name="cosasgustaron[]" value="Vinculos">
                    <label for="gusto-vinculos">Vínculos</label>

                    <input type="checkbox" id="gusto-facilidad" name="cosasgustaron[]" value="Facilidad">
                    <label for="gusto-facilidad">Facilidad de uso</label>

                    <input type="checkbox" id="gusto-imagenes" name="cosasgustaron[]" value="Imagenes">
                    <label for="gusto-imagenes">Imágenes</label>

                    <input type="checkbox" id="gusto-codigo" name="cosasgustaron[]" value="Codigo">
                    <label for="gusto-codigo">Código fuente</label>
                </p>

                <p>
                    <strong>Cómo llega a nuestro sitio:</strong><br>
                    <input type="radio" id="origen-busqueda" name="comositio" value="motor busqueda" checked>
                    <label for="origen-busqueda">Motor de búsqueda</label>

                    <input type="radio" id="origen-vinculo" name="comositio" value="vinculo">
                    <label for="origen-vinculo">Vínculos desde otro sitio</label>

                    <input type="radio" id="origen-sitio" name="comositio" value="formulario.com">
                    <label for="origen-sitio">Sitio web</label>

                    <input type="radio" id="origen-libro" name="comositio" value="libro">
                    <label for="origen-libro">Referencia en un libro</label>

                    <input type="radio" id="origen-otro" name="comositio" value="otro">
                    <label for="origen-otro">Otro</label>
                </p>

                <p>
                    <label for="calificacion">Califique nuestro sitio:</label>
                    <select id="calificacion" name="calificacion">
                        <option value="Sorprendente" selected>Sorprendente</option>
                        <option value="10">10</option>
                        <option value="9">9</option>
                        <option value="8">8</option>
                        <option value="7">7</option>
                        <option value="6">6</option>
                        <option value="5">5</option>
                        <option value="4">4</option>
                        <option value="3">3</option>
                        <option value="2">2</option>
                        <option value="1">1</option>
                        <option value="Malo">Malo</option>
                    </select>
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