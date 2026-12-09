<?php
// Formulario de registro con subida de archivo - Formulario 5
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulario de Registro - 5</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Formulario de Registro</h1>
        <p>Complete sus datos de registro, perfil y preferencias.</p>
    </header>

    <main>
        <form method="post" action="recibe5.php" enctype="multipart/form-data">
            <fieldset>
                <legend>Datos de cuenta y perfil</legend>

                <p>
                    <label for="usuario">Nombre de Usuario:</label>
                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        minlength="3"
                        maxlength="30"
                        placeholder="Ingrese su nombre"
                        required
                    >
                </p>

                <p>
                    <label for="correo">Correo:</label>
                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        maxlength="100"
                        placeholder="Ingrese su correo"
                        required
                    >
                </p>

                <p>
                    <label for="password">Contraseña:</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        minlength="6"
                        maxlength="64"
                        placeholder="Ingrese su contraseña"
                        required
                    >
                </p>

                <p>
                    <label for="sexo">Sexo:</label>
                    <select id="sexo" name="sexo">
                        <option value="No Especificar" selected>No Especificar</option>
                        <option value="Masculino">Masculino</option>
                        <option value="Femenino">Femenino</option>
                    </select>
                </p>

                <p>
                    <label for="pais">País:</label>
                    <input
                        type="text"
                        id="pais"
                        name="pais"
                        minlength="2"
                        maxlength="60"
                        placeholder="Ingrese su país"
                        required
                    >
                </p>

                <p>
                    <label for="foto">Subir tu foto:</label>
                    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp,image/gif">
                </p>

                <p>
                    <label for="acerca_de_ti">Cuéntanos más sobre ti:</label><br>
                    <textarea
                        id="acerca_de_ti"
                        name="acerca_de_ti"
                        rows="4"
                        cols="45"
                        minlength="5"
                        maxlength="500"
                        placeholder="Cuéntanos algo sobre ti"
                        required
                    ></textarea>
                </p>
            </fieldset>

            <fieldset>
                <legend>Conocimientos, boletín y términos</legend>

                <p>
                    <label for="nivel_html5">¿Cuánto sabes de HTML5?</label><br>
                    <span>0</span>
                    <input type="range" id="nivel_html5" name="nivel_html5" min="0" max="100" value="50">
                    <span>100</span>
                </p>

                <p>
                    <strong>¿Desea suscribirse a nuestro boletín?</strong><br>
                    <input type="radio" id="boletin-si" name="boletin" value="Si">
                    <label for="boletin-si">Sí</label>

                    <input type="radio" id="boletin-no" name="boletin" value="No" checked>
                    <label for="boletin-no">No</label>
                </p>

                <p>
                    <label for="dias_boletin">¿Cada cuántos días desea recibirlo?</label>
                    <input type="number" id="dias_boletin" name="dias_boletin" min="1" max="365" value="7">
                </p>

                <p>
                    <input type="checkbox" id="terminos" name="terminos" value="Aceptado" required>
                    <label for="terminos">He leído los términos de condiciones y uso</label>
                </p>
            </fieldset>

            <p>
                <button type="submit">Enviar</button>
                <button type="reset">Cancelar</button>
            </p>
        </form>

        <nav aria-label="Navegación principal">
            <a href="menu.php">Volver al menú</a>
        </nav>
    </main>
</body>
</html>