<?php
// Formulario de demostración de tipos y atributos HTML5 - Formulario 3
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario 3</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Nuevos tipos Demo en HTML5</h1>
        <p>Demo de tipos HTML5 y los atributos placeholder, required y autofocus.</p>
    </header>

    <main>
        <form method="post" action="recibe3.php">
            <fieldset>
                <legend>Colores, fechas y horas</legend>
                <p>
                    <label for="color">Color:</label>
                    <input type="color" id="color" name="color" value="#add8e6" autofocus>
                    <span>Código hexadecimal, por ejemplo #ADD8E6</span>
                </p>

                <p>
                    <label for="fecha">Fecha:</label>
                    <input type="date" id="fecha" name="fecha">
                    <span>Formato aaaa-mm-dd</span>
                </p>

                <p>
                    <label for="datetime_local">Fecha y hora local:</label>
                    <input type="datetime-local" id="datetime_local" name="datetime_local">
                    <span>Formato aaaa-mm-ddThh:mm, por ejemplo 2015-01-27T03:15</span>
                </p>

                <p>
                    <label for="mes">Mes:</label>
                    <input type="month" id="mes" name="mes">
                    <span>Formato aaaa-mm</span>
                </p>

                <p>
                    <label for="hora">Hora:</label>
                    <input type="time" id="hora" name="hora">
                    <span>Formato hh:mm</span>
                </p>

                <p>
                    <label for="semana">Semana:</label>
                    <input type="week" id="semana" name="semana">
                    <span>Formato aaaa-Wnn, por ejemplo 2015-W01</span>
                </p>
            </fieldset>

            <fieldset>
                <legend>Contacto, valores numéricos y búsqueda</legend>
                <p>
                    <label for="email">Email:</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        maxlength="100"
                        placeholder="nombre@dominio.com"
                        required
                    >
                    <span>Ejemplo: nombre@dominio.com</span>
                </p>

                <p>
                    <label for="numero">Número:</label>
                    <input type="number" id="numero" name="numero" min="0" max="7" step="1" value="4">
                    <span>Escriba un número entre 0 y 7</span>
                </p>

                <p>
                    <label for="rango">Rango:</label>
                    <span>0</span>
                    <input type="range" id="rango" name="rango" min="0" max="20" value="10">
                    <span>20</span>
                </p>

                <p>
                    <label for="busqueda">Búsqueda:</label>
                    <input
                        type="search"
                        id="busqueda"
                        name="busqueda"
                        maxlength="100"
                        placeholder="consulta de búsqueda"
                    >
                    <span>Escriba aquí su consulta de búsqueda</span>
                </p>

                <p>
                    <label for="tel">Tel:</label>
                    <input
                        type="tel"
                        id="tel"
                        name="tel"
                        placeholder="(###) ###-####"
                        pattern="\(\d{3}\) \d{3}-\d{4}"
                        required
                    >
                    <span>Formato (###) ###-####</span>
                </p>

                <p>
                    <label for="url">URL:</label>
                    <input
                        type="url"
                        id="url"
                        name="url"
                        maxlength="200"
                        placeholder="https://www.nombredominio.com"
                    >
                    <span>Ejemplo: https://www.nombredominio.com</span>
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