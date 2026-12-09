<?php
// Formulario con autocomplete y datalist - Formulario 4
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario 4</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Demo de autocomplete y datalist</h1>
        <p>Este formulario demuestra el nuevo atributo autocomplete y el elemento datalist de HTML5.</p>
    </header>

    <main>
        <form method="post" action="recibe4.php" autocomplete="on">
            <fieldset>
                <legend>Datos personales y mes de nacimiento</legend>

                <p>
                    <label for="primernombre">Primer Nombre:</label>
                    <input
                        type="text"
                        id="primernombre"
                        name="primernombre"
                        minlength="2"
                        maxlength="40"
                        placeholder="Primer nombre"
                        required
                    >
                    <span>Primer nombre</span>
                </p>

                <p>
                    <label for="apellido">Apellido:</label>
                    <input
                        type="text"
                        id="apellido"
                        name="apellido"
                        minlength="2"
                        maxlength="50"
                        placeholder="Apellido"
                        required
                    >
                    <span>Apellido</span>
                </p>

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
                    <span>nombre@dominio.com</span>
                </p>

                <p>
                    <label for="mes">Mes de nacimiento:</label>
                    <input
                        type="text"
                        id="mes"
                        name="mes"
                        maxlength="15"
                        placeholder="Seleccione un mes"
                        list="meses"
                        required
                    >
                    <datalist id="meses">
                        <option value="Enero"></option>
                        <option value="Febrero"></option>
                        <option value="Marzo"></option>
                        <option value="Abril"></option>
                        <option value="Mayo"></option>
                        <option value="Junio"></option>
                        <option value="Julio"></option>
                        <option value="Agosto"></option>
                        <option value="Septiembre"></option>
                        <option value="Octubre"></option>
                        <option value="Noviembre"></option>
                        <option value="Diciembre"></option>
                    </datalist>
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