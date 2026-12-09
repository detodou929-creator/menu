<?php
// Procesamiento, saneamiento y validación del Formulario 5
$errores      = [];
$exito        = false;
$usuario      = '';
$correo       = '';
$passwordMask = '';
$sexo         = '';
$pais         = '';
$nombreFoto   = 'Ningún archivo seleccionado';
$acercaDeTi   = '';
$nivelHtml5   = '';
$boletin      = '';
$diasBoletin  = '';
$terminos     = 'No aceptado';

$sexosValidos    = ['No Especificar', 'Masculino', 'Femenino'];
$boletinesValidos = ['Si', 'No'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuarioRaw      = trim($_POST['usuario'] ?? '');
    $correoRaw       = trim($_POST['correo'] ?? '');
    $passwordRaw     = $_POST['password'] ?? '';
    $sexoRaw         = trim($_POST['sexo'] ?? 'No Especificar');
    $paisRaw         = trim($_POST['pais'] ?? '');
    $acercaRaw       = trim($_POST['acerca_de_ti'] ?? '');
    $nivelRaw        = trim($_POST['nivel_html5'] ?? '50');
    $boletinRaw      = trim($_POST['boletin'] ?? 'No');
    $diasRaw         = trim($_POST['dias_boletin'] ?? '');
    $terminosAceptado = isset($_POST['terminos']) && $_POST['terminos'] === 'Aceptado';

    if ($usuarioRaw === '') {
        $errores[] = 'El campo Nombre de Usuario es obligatorio.';
    } elseif (mb_strlen($usuarioRaw, 'UTF-8') < 3 || mb_strlen($usuarioRaw, 'UTF-8') > 30) {
        $errores[] = 'El Nombre de Usuario debe tener entre 3 y 30 caracteres.';
    }

    if ($correoRaw === '') {
        $errores[] = 'El campo Correo es obligatorio.';
    } elseif (!filter_var($correoRaw, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Ingrese un correo electrónico válido.';
    }

    if ($passwordRaw === '') {
        $errores[] = 'El campo Contraseña es obligatorio.';
    } elseif (strlen($passwordRaw) < 6 || strlen($passwordRaw) > 64) {
        $errores[] = 'La Contraseña debe tener entre 6 y 64 caracteres.';
    }

    if (!in_array($sexoRaw, $sexosValidos, true)) {
        $errores[] = 'Seleccione una opción válida en Sexo.';
    }

    if ($paisRaw === '') {
        $errores[] = 'El campo País es obligatorio.';
    } elseif (mb_strlen($paisRaw, 'UTF-8') < 2 || mb_strlen($paisRaw, 'UTF-8') > 60) {
        $errores[] = 'El País debe tener entre 2 y 60 caracteres.';
    }

    if ($acercaRaw === '') {
        $errores[] = 'El campo "Cuéntanos más sobre ti" es obligatorio.';
    } elseif (mb_strlen($acercaRaw, 'UTF-8') < 5 || mb_strlen($acercaRaw, 'UTF-8') > 500) {
        $errores[] = 'El texto "Acerca de ti" debe tener entre 5 y 500 caracteres.';
    }

    if (!is_numeric($nivelRaw) || (int)$nivelRaw < 0 || (int)$nivelRaw > 100) {
        $errores[] = 'El nivel de HTML5 debe estar entre 0 y 100.';
    }

    if (!in_array($boletinRaw, $boletinesValidos, true)) {
        $errores[] = 'Seleccione una opción válida para el boletín.';
    }

    if ($diasRaw !== '') {
        if (!is_numeric($diasRaw) || (int)$diasRaw < 1 || (int)$diasRaw > 365) {
            $errores[] = 'Los días del boletín deben estar entre 1 y 365.';
        }
    }

    if (!$terminosAceptado) {
        $errores[] = 'Debe aceptar los términos de condiciones y uso.';
    }

    // Validación básica del archivo subido (si se seleccionó alguno)
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($_FILES['foto']['error'] !== UPLOAD_ERR_OK) {
            $errores[] = 'Ocurrió un error al subir la foto.';
        } else {
            $nombreFoto = basename((string)$_FILES['foto']['name']);
            $tamMaxBytes = 2 * 1024 * 1024; // 2 MB
            if ($_FILES['foto']['size'] > $tamMaxBytes) {
                $errores[] = 'La foto no debe superar los 2 MB.';
            }
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeDetectado = $finfo ? finfo_file($finfo, $_FILES['foto']['tmp_name']) : '';
            if ($finfo) {
                finfo_close($finfo);
            }
            $mimesPermitidos = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
            if (!in_array($mimeDetectado, $mimesPermitidos, true)) {
                $errores[] = 'Solo se permiten archivos de imagen válidos (JPG, PNG, WEBP o GIF).';
            }
        }
    }

    $usuario      = htmlspecialchars($usuarioRaw, ENT_QUOTES, 'UTF-8');
    $correo       = htmlspecialchars($correoRaw, ENT_QUOTES, 'UTF-8');
    $passwordMask = str_repeat('•', min(max(strlen($passwordRaw), 1), 12));
    $sexo         = htmlspecialchars($sexoRaw, ENT_QUOTES, 'UTF-8');
    $pais         = htmlspecialchars($paisRaw, ENT_QUOTES, 'UTF-8');
    $nombreFoto   = htmlspecialchars($nombreFoto, ENT_QUOTES, 'UTF-8');
    $acercaDeTi   = nl2br(htmlspecialchars($acercaRaw, ENT_QUOTES, 'UTF-8'));
    $nivelHtml5   = htmlspecialchars($nivelRaw, ENT_QUOTES, 'UTF-8');
    $boletin      = htmlspecialchars($boletinRaw, ENT_QUOTES, 'UTF-8');
    $diasBoletin  = htmlspecialchars($diasRaw !== '' ? $diasRaw : 'No indicado', ENT_QUOTES, 'UTF-8');
    $terminos     = $terminosAceptado ? 'Aceptado' : 'No aceptado';

    if (empty($errores)) {
        $exito = true;
    }
} else {
    $errores[] = 'No se recibieron datos mediante el método POST.';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Salida Formulario 5</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Resultado del Formulario de Registro</h1>
    </header>

    <main>
        <?php if ($exito): ?>
            <section class="mensaje-exito" role="status">
                <p><strong>Confirmación:</strong> Su registro se recibió y validó correctamente.</p>
            </section>

            <section class="tarjeta-datos">
                <h2>Datos recibidos</h2>
                <table>
                    <tbody>
                        <tr>
                            <th scope="row">Nombre de Usuario</th>
                            <td><?php echo $usuario; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Correo</th>
                            <td><?php echo $correo; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Contraseña</th>
                            <td><?php echo $passwordMask; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Sexo</th>
                            <td><?php echo $sexo; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">País</th>
                            <td><?php echo $pais; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Foto seleccionada</th>
                            <td><?php echo $nombreFoto; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Cuéntanos más sobre ti</th>
                            <td><?php echo $acercaDeTi; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">¿Cuánto sabes de HTML5?</th>
                            <td><?php echo $nivelHtml5; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">¿Desea suscribirse a nuestro boletín?</th>
                            <td><?php echo $boletin; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">¿Cada cuántos días desea recibirlo?</th>
                            <td><?php echo $diasBoletin; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Términos y condiciones</th>
                            <td><?php echo $terminos; ?></td>
                        </tr>
                    </tbody>
                </table>
            </section>
        <?php else: ?>
            <section class="mensaje-error" role="alert">
                <h2>Error al procesar el formulario</h2>
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endif; ?>

        <nav aria-label="Navegación de regreso">
            <a href="form5.php">Regresar al Formulario 5</a> |
            <a href="menu.php">Volver al menú</a>
        </nav>
    </main>
</body>
</html>