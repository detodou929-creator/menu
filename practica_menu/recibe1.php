<?php
// Procesamiento y validación de los datos recibidos por POST
$errores    = [];
$exito      = false;
$nombre     = '';
$destinatario = '';
$asunto     = '';
$redirigir  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener y limpiar espacios en blanco
    $nombreRaw       = trim($_POST['nombre'] ?? '');
    $destinatarioRaw = trim($_POST['destinatario'] ?? '');
    $asuntoRaw       = trim($_POST['asunto'] ?? '');
    $redirigirRaw    = trim($_POST['redirigir'] ?? '');

    // Sanear para salida segura en HTML
    $nombre       = htmlspecialchars($nombreRaw, ENT_QUOTES, 'UTF-8');
    $destinatario = htmlspecialchars($destinatarioRaw, ENT_QUOTES, 'UTF-8');
    $asunto       = htmlspecialchars($asuntoRaw, ENT_QUOTES, 'UTF-8');
    $redirigir    = htmlspecialchars($redirigirRaw, ENT_QUOTES, 'UTF-8');

    // Validación del lado del servidor
    if ($nombreRaw === '') {
        $errores[] = 'El campo Nombre es obligatorio.';
    } elseif (mb_strlen($nombreRaw, 'UTF-8') < 2 || mb_strlen($nombreRaw, 'UTF-8') > 30) {
        $errores[] = 'El campo Nombre debe tener entre 2 y 30 caracteres.';
    }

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
    <title>Salida Formulario 1</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Resultado del Formulario 1</h1>
    </header>

    <main>
        <?php if ($exito): ?>
            <section class="mensaje-exito" role="status">
                <p><strong>Confirmación:</strong> Los datos se recibieron y validaron correctamente.</p>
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
            <a href="form1.php">Regresar al Formulario 1</a> |
            <a href="menu.php">Volver al menú</a>
        </nav>
    </main>
</body>
</html>