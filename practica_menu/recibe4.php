<?php
// Procesamiento, saneamiento y validación del Formulario 4
$errores      = [];
$exito        = false;
$primernombre = '';
$apellido     = '';
$email        = '';
$mes          = '';

$mesesValidos = [
    'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $primernombreRaw = trim($_POST['primernombre'] ?? '');
    $apellidoRaw     = trim($_POST['apellido'] ?? '');
    $emailRaw        = trim($_POST['email'] ?? '');
    $mesRaw          = trim($_POST['mes'] ?? '');

    if ($primernombreRaw === '') {
        $errores[] = 'El campo Primer Nombre es obligatorio.';
    } elseif (mb_strlen($primernombreRaw, 'UTF-8') < 2 || mb_strlen($primernombreRaw, 'UTF-8') > 40) {
        $errores[] = 'El Primer Nombre debe tener entre 2 y 40 caracteres.';
    }

    if ($apellidoRaw === '') {
        $errores[] = 'El campo Apellido es obligatorio.';
    } elseif (mb_strlen($apellidoRaw, 'UTF-8') < 2 || mb_strlen($apellidoRaw, 'UTF-8') > 50) {
        $errores[] = 'El Apellido debe tener entre 2 y 50 caracteres.';
    }

    if ($emailRaw === '') {
        $errores[] = 'El campo Email es obligatorio.';
    } elseif (!filter_var($emailRaw, FILTER_VALIDATE_EMAIL)) {
        $errores[] = 'Ingrese un correo electrónico válido.';
    }

    if ($mesRaw === '') {
        $errores[] = 'El campo Mes de nacimiento es obligatorio.';
    } elseif (!in_array($mesRaw, $mesesValidos, true)) {
        $errores[] = 'Seleccione o escriba un mes válido de la lista.';
    }

    $primernombre = htmlspecialchars($primernombreRaw, ENT_QUOTES, 'UTF-8');
    $apellido     = htmlspecialchars($apellidoRaw, ENT_QUOTES, 'UTF-8');
    $email        = htmlspecialchars($emailRaw, ENT_QUOTES, 'UTF-8');
    $mes          = htmlspecialchars($mesRaw, ENT_QUOTES, 'UTF-8');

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
    <title>Salida Formulario 4</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <header>
        <h1>Resultado del Formulario 4</h1>
    </header>

    <main>
        <?php if ($exito): ?>
            <section class="mensaje-exito" role="status">
                <p><strong>Confirmación:</strong> Los datos del Formulario 4 se recibieron y validaron correctamente.</p>
            </section>

            <section class="tarjeta-datos">
                <h2>Datos recibidos</h2>
                <table>
                    <tbody>
                        <tr>
                            <th scope="row">Primer Nombre</th>
                            <td><?php echo $primernombre; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Apellido</th>
                            <td><?php echo $apellido; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Email</th>
                            <td><?php echo $email; ?></td>
                        </tr>
                        <tr>
                            <th scope="row">Mes de nacimiento</th>
                            <td><?php echo $mes; ?></td>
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
            <a href="form4.php">Regresar al Formulario 4</a> |
            <a href="menu.php">Volver al menú</a>
        </nav>
    </main>
</body>
</html>