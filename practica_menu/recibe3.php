<?php
// Procesamiento, saneamiento y validación del Formulario 3
$errores        = [];
$exito          = false;
$color          = '';
$fecha          = '';
$datetime_local = '';
$email          = '';
$mes            = '';
$numero         = '';
$rango          = '';
$busqueda       = '';
$tel            = '';
$hora           = '';
$url            = '';
$semana         = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $colorRaw          = trim($_POST['color'] ?? '');
    $fechaRaw          = trim($_POST['fecha'] ?? '');
    $datetimeLocalRaw  = trim($_POST['datetime_local'] ?? '');
    $emailRaw          = trim($_POST['email'] ?? '');
    $mesRaw            = trim($_POST['mes'] ?? '');
    $numeroRaw         = trim($_POST['numero'] ?? '');
    $rangoRaw          = trim($_POST['rango'] ?? '');
    $busquedaRaw       = trim($_POST['busqueda'] ?? '');
    $telRaw            = trim($_POST['tel'] ?? '');
    $horaRaw           = trim($_POST['hora'] ?? '');
    $urlRaw            = trim($_POST['url'] ?? '');
    $semanaRaw         = trim($_POST['semana'] ?? '');

    // Validaciones en servidor
    if ($emailRaw === '') {
        $errores[] = 'El campo Email es obligatorio.';
    } elseif (!filter_var($emailRaw, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'El campo Email no tiene un formato válido.';
    }

    if ($telRaw === '') {
        $errores[] = 'El campo Tel es obligatorio.';
    } elseif (!preg_match('/^\(\d{3}\) \d{3}-\d{4}$/', $telRaw)) {
        $errores[] = 'El campo Tel debe seguir el formato (###) ###-####.';
    }

    if ($numeroRaw !== '') {
        if (!is_numeric($numeroRaw) || (int)$numeroRaw < 0 || (int)$numeroRaw > 7) {
            $errores[] = 'El campo Número debe estar entre 0 y 7.';
        }
    }

    if ($rangoRaw !== '') {
        if (!is_numeric($rangoRaw) || (int)$rangoRaw < 0 || (int)$rangoRaw > 20) {
            $errores[] = 'El campo Rango debe estar entre 0 y 20.';
        }
    }

    if ($urlRaw !== '' && !filter_var($urlRaw, FILTER_VALIDATE_URL)) {
        $errores[] = 'El campo URL no tiene un formato válido.';
    }

    // Saneamiento seguro para salida HTML
    $color          = htmlspecialchars($colorRaw, ENT_QUOTES, 'UTF-8');
    $fecha          = htmlspecialchars($fechaRaw, ENT_QUOTES, 'UTF-8');
    $datetime_local = htmlspecialchars($datetimeLocalRaw, ENT_QUOTES, 'UTF-8');
    $email          = htmlspecialchars($emailRaw, ENT_QUOTES, 'UTF-8');
    $mes            = htmlspecialchars($mesRaw, ENT_QUOTES, 'UTF-8');
    $numero         = htmlspecialchars($numeroRaw, ENT_QUOTES, 'UTF-8');
    $rango          = htmlspecialchars($rangoRaw, ENT_QUOTES, 'UTF-8');
    $busqueda       = htmlspecialchars($busquedaRaw, ENT_QUOTES, 'UTF-8');
    $tel            = htmlspecialchars($telRaw, ENT_QUOTES, 'UTF-8');
    $hora           = htmlspecialchars($horaRaw, ENT_QUOTES, 'UTF-8');
    $url            = htmlspecialchars($urlRaw, ENT_QUOTES, 'UTF-8');
    $semana         = htmlspecialchars($semanaRaw, ENT_QUOTES, 'UTF-8');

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
    <title>Salida Formulario 3</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Resultado del Formulario 3</h1>
    </header>

    <main>
        <?php if ($exito): ?>
            <section class="mensaje-exito" role="status">
                <p><strong>Confirmación:</strong> Los datos del Formulario 3 se recibieron y validaron correctamente.</p>
            </section>

            <section class="tarjeta-datos">
                <h2>Datos recibidos (POST)</h2>
                <table>
                    <tbody>
                        <tr>
                            <th scope="row">Color</th>
                            <td><?php echo $color; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Fecha</th>
                            <td><?php echo $fecha; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Fecha y hora local</th>
                            <td><?php echo $datetime_local; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Email</th>
                            <td><?php echo $email; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Mes</th>
                            <td><?php echo $mes; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Número</th>
                            <td><?php echo $numero; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Rango</th>
                            <td><?php echo $rango; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Búsqueda</th>
                            <td><?php echo $busqueda; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Tel</th>
                            <td><?php echo $tel; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Hora</th>
                            <td><?php echo $hora; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">URL</th>
                            <td><?php echo $url; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Semana</th>
                            <td><?php echo $semana; ?></td>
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
            <a href="form3.php">Regresar al Formulario 3</a> |
            <a href="menu.php">Volver al menú</a>
        </nav>
    </main>
</body>
</html>