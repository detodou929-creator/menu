<?php
// Procesamiento, saneamiento y validación del Formulario 2
$errores      = [];
$exito        = false;
$nombre       = '';
$comentario   = '';
$email        = '';
$cosasTexto   = 'Ninguna seleccionada';
$comoSitio    = '';
$calificacion = '';
$destinatario = '';
$asunto       = '';
$redirigir    = '';

$opcionesCosasValidas  = ['Diseno', 'Vinculos', 'Facilidad', 'Imagenes', 'Codigo'];
$opcionesSitioValidas  = ['motor busqueda', 'vinculo', 'formulario.com', 'libro', 'otro'];
$calificacionesValidas = ['Sorprendente', '10', '9', '8', '7', '6', '5', '4', '3', '2', '1', 'Malo'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreRaw       = trim($_POST['nombre'] ?? '');
    $comentarioRaw   = trim($_POST['comentario'] ?? '');
    $emailRaw        = trim($_POST['email'] ?? '');
    $cosasRaw        = $_POST['cosasgustaron'] ?? [];
    $comoSitioRaw    = trim($_POST['comositio'] ?? '');
    $calificacionRaw = trim($_POST['calificacion'] ?? '');
    $destinatarioRaw = trim($_POST['destinatario'] ?? '');
    $asuntoRaw       = trim($_POST['asunto'] ?? '');
    $redirigirRaw    = trim($_POST['redirigir'] ?? '');

    // Validación de campos obligatorios y formato
    if ($nombreRaw === '') {
        $errores[] = 'El campo Nombre es obligatorio.';
    } elseif (mb_strlen($nombreRaw, 'UTF-8') < 2 || mb_strlen($nombreRaw, 'UTF-8') > 50) {
        $errores[] = 'El campo Nombre debe tener entre 2 y 50 caracteres.';
    }

    if ($emailRaw === '') {
        $errores[] = 'El campo E-mail es obligatorio.';
    } elseif (!filter_var($emailRaw, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Ingrese una dirección de correo electrónico válida.';
    }

    if ($comentarioRaw === '') {
        $errores[] = 'El campo Comentario es obligatorio.';
    } elseif (mb_strlen($comentarioRaw, 'UTF-8') < 5 || mb_strlen($comentarioRaw, 'UTF-8') > 500) {
        $errores[] = 'El comentario debe tener entre 5 y 500 caracteres.';
    }

    // Validación de arreglo de casillas múltiples
    if (!is_array($cosasRaw)) {
        $cosasRaw = [$cosasRaw];
    }
    $cosasFiltradas = [];
    foreach ($cosasRaw as $item) {
        if (in_array($item, $opcionesCosasValidas, true)) {
            $cosasFiltradas[] = $item;
        }
    }

    // Validación de radio y select
    if (!in_array($comoSitioRaw, $opcionesSitioValidas, true)) {
        $errores[] = 'Seleccione una opción válida en "Cómo llega a nuestro sitio".';
    }

    if (!in_array($calificacionRaw, $calificacionesValidas, true)) {
        $errores[] = 'Seleccione una calificación válida.';
    }

    // Saneamiento para salida segura en HTML
    $nombre       = htmlspecialchars($nombreRaw, ENT_QUOTES, 'UTF-8');
    $comentario   = nl2br(htmlspecialchars($comentarioRaw, ENT_QUOTES, 'UTF-8'));
    $email        = htmlspecialchars($emailRaw, ENT_QUOTES, 'UTF-8');
    $cosasTexto   = !empty($cosasFiltradas)
        ? htmlspecialchars(implode(', ', $cosasFiltradas), ENT_QUOTES, 'UTF-8')
        : 'Ninguna seleccionada';
    $comoSitio    = htmlspecialchars($comoSitioRaw, ENT_QUOTES, 'UTF-8');
    $calificacion = htmlspecialchars($calificacionRaw, ENT_QUOTES, 'UTF-8');
    $destinatario = htmlspecialchars($destinatarioRaw, ENT_QUOTES, 'UTF-8');
    $asunto       = htmlspecialchars($asuntoRaw, ENT_QUOTES, 'UTF-8');
    $redirigir    = htmlspecialchars($redirigirRaw, ENT_QUOTES, 'UTF-8');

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
    <title>Salida Formulario 2</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Resultado del Formulario 2</h1>
    </header>

    <main>
        <?php if ($exito): ?>
            <section class="mensaje-exito" role="status">
                <p><strong>Confirmación:</strong> Su retroalimentación se recibió y validó correctamente.</p>
            </section>

            <section class="tarjeta-datos">
                <h2>Datos recibidos</h2>
                <table>
                    <tbody>
                        <tr>
                            <th scope="row">Nombre</th>
                            <td><?php echo $nombre; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">E-mail</th>
                            <td><?php echo $email; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Comentario</th>
                            <td><?php echo $comentario; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Cosas que les gustaron</th>
                            <td><?php echo $cosasTexto; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Cómo llega a nuestro sitio</th>
                            <td><?php echo $comoSitio; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Calificación</th>
                            <td><?php echo $calificacion; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Destinatario</th>
                            <td><?php echo $destinatario; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Asunto</th>
                            <td><?php echo $asunto; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Redirigir</th>
                            <td><?php echo $redirigir; ?></td>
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
            <a href="form2.php">Regresar al Formulario 2</a> |
            <a href="menu.php">Volver al menú</a>
        </nav>
    </main>
</body>
</html>