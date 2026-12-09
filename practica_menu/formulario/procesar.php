<?php
// Procesamiento, validación, rangos, sugerencias y comparación de intentos – STUDY CALM
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$filtro = $_POST['filtro_estres'] ?? 'no';
$consentimiento = isset($_POST['consentimiento']) && $_POST['consentimiento'] === 'aceptado';
$nivel_general = (isset($_POST['nivel_general']) && $_POST['nivel_general'] !== '' && is_numeric($_POST['nivel_general']))
    ? max(1, min(5, intval($_POST['nivel_general'])))
    : null;

$medias_referencia = [
    'estresores' => 20.93,
    'sintomas' => 17.02,
    'afrontamiento' => 22.42
];

function obtenerRangoYConsejo($puntaje, $media, $dimension) {
    $diferencia = round($puntaje - $media, 2);

    if ($puntaje <= 11) {
        $nivel = 'Bajo (0–11 pts)';
    } elseif ($puntaje <= 23) {
        $nivel = 'Moderado (12–23 pts)';
    } else {
        $nivel = 'Alto (24–35 pts)';
    }

    if ($dimension === 'Estresores') {
        $contexto = "Mide la frecuencia con que percibes situaciones escolares como fuentes de estrés.";
        $sugerencia = ($puntaje >= 24)
            ? "Divide entregas en pasos pequeños, agenda fechas con anticipación y acude a tutoría o asesoría docente si hay dudas."
            : (($puntaje >= 12)
                ? "Mantén una agenda semanal y prioriza tareas según fecha de entrega y dificultad."
                : "Conserva tu organización actual y revisa con anticipación épocas de exámenes.");
    } elseif ($dimension === 'Síntomas') {
        $contexto = "Mide la frecuencia de reacciones físicas, emocionales o cognitivas ante el estrés.";
        $sugerencia = ($puntaje >= 24)
            ? "Realiza pausas breves, cuida tu descanso y, si el malestar persiste, acude al área de orientación o salud de tu institución."
            : (($puntaje >= 12)
                ? "Alterna bloques de estudio con descansos cortos y técnicas de respiración."
                : "Mantén tus hábitos de descanso y atiende señales tempranas de cansancio.");
    } else {
        $contexto = "Mide la frecuencia con que aplicas acciones para afrontar el estrés.";
        $sugerencia = ($puntaje >= 24)
            ? "Sigue usando las estrategias que te ayudan, evitando saturarte por querer resolver todo a la vez."
            : (($puntaje >= 12)
                ? "Refuerza la planeación por actividad y apóyate en compañeros, docentes o recursos de estudio."
                : "Prueba establecer un plan concreto ante tareas difíciles y busca apoyo cuando lo necesites.");
    }

    $comparativaMedia = ($diferencia > 0.5)
        ? "+{$diferencia} pts sobre la media de referencia"
        : (($diferencia < -0.5) ? abs($diferencia) . " pts bajo la media de referencia" : "cerca de la media de referencia");

    return [
        'titulo' => "{$dimension}: {$puntaje} / 35 pts — Nivel {$nivel}",
        'contexto' => $contexto,
        'estado' => "Ubicación frente a la media ({$media} pts): {$comparativaMedia}.",
        'sugerencia' => $sugerencia
    ];
}

// Validar consentimiento y campos faltantes cuando filtro_estres es "si"
$faltantes = [];
if (!$consentimiento) {
    $faltantes[] = "Aceptar el consentimiento informado.";
}

if ($filtro === 'si') {
    if ($nivel_general === null) {
        $faltantes[] = "Nivel general de preocupación o nerviosismo.";
    }
    foreach (['estresores' => 'Estresor', 'sintomas' => 'Síntoma', 'afrontamiento' => 'Afrontamiento'] as $campo => $etiqueta) {
        $arr = $_POST[$campo] ?? [];
        for ($i = 0; $i < 7; $i++) {
            if (!isset($arr[$i]) || $arr[$i] === '' || !is_numeric($arr[$i])) {
                $faltantes[] = "{$etiqueta} " . ($i + 1);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultados – STUDY CALM</title>
    <link rel="stylesheet" href="css/estilos.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <main class="contenedor">
        <header>
            <h1>STUDY CALM</h1>
            <p>Resultados de Evaluación – Inventario SISCO SV-21</p>
        </header>

        <?php if (!empty($faltantes)): ?>
            <section class="bloque" role="alert">
                <h2>Faltan campos por responder</h2>
                <p class="instruccion">Completa lo siguiente antes de calcular:</p>
                <ul>
                    <?php foreach ($faltantes as $falta): ?>
                        <li><?= htmlspecialchars($falta, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>
                <br>
                <a href="index.php" class="btn-secundario">Volver a evaluar</a>
            </section>
        <?php elseif ($filtro === 'no'): ?>
            <section class="bloque mensaje-estado" role="status">
                <h2>Cuestionario concluido</h2>
                <p>Indicaste que no has tenido momentos de preocupación o nerviosismo durante este semestre, por lo que no se generan puntuaciones en las tres dimensiones del inventario.</p>
                <a href="index.php" class="btn-secundario">Volver a evaluar</a>
            </section>
        <?php else:
            $estresores = array_map(fn($v) => max(0, min(5, intval($v))), $_POST['estresores'] ?? []);
            $sintomas = array_map(fn($v) => max(0, min(5, intval($v))), $_POST['sintomas'] ?? []);
            $afrontamiento = array_map(fn($v) => max(0, min(5, intval($v))), $_POST['afrontamiento'] ?? []);

            $suma_estresores = array_sum($estresores);
            $suma_sintomas = array_sum($sintomas);
            $suma_afrontamiento = array_sum($afrontamiento);

            $puntaje_total = $suma_estresores + $suma_sintomas + $suma_afrontamiento;
            $porcentaje_total = round(($puntaje_total / 105) * 100, 1);

            $porcentaje_estresores = round(($suma_estresores / 35) * 100, 1);
            $porcentaje_sintomas = round(($suma_sintomas / 35) * 100, 1);
            $porcentaje_afrontamiento = round(($suma_afrontamiento / 35) * 100, 1);

            $intento_anterior = $_SESSION['ultimo_resultado_sisco'] ?? null;
            $_SESSION['ultimo_resultado_sisco'] = [
                'total' => $puntaje_total,
                'estresores' => $suma_estresores,
                'sintomas' => $suma_sintomas,
                'afrontamiento' => $suma_afrontamiento
            ];

            $lecturas = [
                obtenerRangoYConsejo($suma_estresores, $medias_referencia['estresores'], 'Estresores'),
                obtenerRangoYConsejo($suma_sintomas, $medias_referencia['sintomas'], 'Síntomas'),
                obtenerRangoYConsejo($suma_afrontamiento, $medias_referencia['afrontamiento'], 'Afrontamiento')
            ];
        ?>
            <section class="bloque mensaje-estado" role="status">
                <p><strong>Confirmación:</strong> Evaluación procesada correctamente.</p>
            </section>

            <?php if ($nivel_general !== null): ?>
                <section class="bloque resumen-nivel">
                    <strong>Nivel general de preocupación o nerviosismo (Pregunta 2):</strong> <?= htmlspecialchars((string)$nivel_general, ENT_QUOTES, 'UTF-8') ?> / 5
                    <span class="subdato"> — Puntaje global SISCO SV-21: <?= htmlspecialchars((string)$puntaje_total, ENT_QUOTES, 'UTF-8') ?> / 105 pts (<?= htmlspecialchars((string)$porcentaje_total, ENT_QUOTES, 'UTF-8') ?>%)</span>
                </section>
            <?php endif; ?>

            <?php if ($intento_anterior !== null): ?>
                <section class="bloque resumen-nivel">
                    <strong>Comparación con intento anterior:</strong>
                    Global anterior: <?= htmlspecialchars((string)$intento_anterior['total'], ENT_QUOTES, 'UTF-8') ?> / 105 pts vs. actual: <?= htmlspecialchars((string)$puntaje_total, ENT_QUOTES, 'UTF-8') ?> / 105 pts
                    (Estresores: <?= htmlspecialchars((string)$intento_anterior['estresores'], ENT_QUOTES, 'UTF-8') ?> → <?= htmlspecialchars((string)$suma_estresores, ENT_QUOTES, 'UTF-8') ?>,
                    Síntomas: <?= htmlspecialchars((string)$intento_anterior['sintomas'], ENT_QUOTES, 'UTF-8') ?> → <?= htmlspecialchars((string)$suma_sintomas, ENT_QUOTES, 'UTF-8') ?>,
                    Afrontamiento: <?= htmlspecialchars((string)$intento_anterior['afrontamiento'], ENT_QUOTES, 'UTF-8') ?> → <?= htmlspecialchars((string)$suma_afrontamiento, ENT_QUOTES, 'UTF-8') ?>).
                </section>
            <?php endif; ?>

            <section class="tarjetas-resultados">
                <div class="tarjeta">
                    <h3>Estresores</h3>
                    <p class="dato"><?= htmlspecialchars((string)$porcentaje_estresores, ENT_QUOTES, 'UTF-8') ?>%</p>
                    <span class="subdato">Puntaje: <?= htmlspecialchars((string)$suma_estresores, ENT_QUOTES, 'UTF-8') ?> / 35 pts</span><br>
                    <span class="subdato">Media ref.: <?= htmlspecialchars((string)$medias_referencia['estresores'], ENT_QUOTES, 'UTF-8') ?> pts</span>
                </div>
                <div class="tarjeta">
                    <h3>Síntomas</h3>
                    <p class="dato"><?= htmlspecialchars((string)$porcentaje_sintomas, ENT_QUOTES, 'UTF-8') ?>%</p>
                    <span class="subdato">Puntaje: <?= htmlspecialchars((string)$suma_sintomas, ENT_QUOTES, 'UTF-8') ?> / 35 pts</span><br>
                    <span class="subdato">Media ref.: <?= htmlspecialchars((string)$medias_referencia['sintomas'], ENT_QUOTES, 'UTF-8') ?> pts</span>
                </div>
                <div class="tarjeta">
                    <h3>Afrontamiento</h3>
                    <p class="dato"><?= htmlspecialchars((string)$porcentaje_afrontamiento, ENT_QUOTES, 'UTF-8') ?>%</p>
                    <span class="subdato">Puntaje: <?= htmlspecialchars((string)$suma_afrontamiento, ENT_QUOTES, 'UTF-8') ?> / 35 pts</span><br>
                    <span class="subdato">Media ref.: <?= htmlspecialchars((string)$medias_referencia['afrontamiento'], ENT_QUOTES, 'UTF-8') ?> pts</span>
                </div>
            </section>

            <section class="bloque">
                <canvas
                    id="graficaResultados"
                    data-estresores-pts="<?= $suma_estresores ?>"
                    data-sintomas-pts="<?= $suma_sintomas ?>"
                    data-afrontamiento-pts="<?= $suma_afrontamiento ?>"
                    data-media-estresores="<?= $medias_referencia['estresores'] ?>"
                    data-media-sintomas="<?= $medias_referencia['sintomas'] ?>"
                    data-media-afrontamiento="<?= $medias_referencia['afrontamiento'] ?>">
                </canvas>
            </section>

            <section class="bloque explicacion-resultados">
                <h2>Lectura detallada y sugerencias</h2>
                <p class="instruccion">
                    Rangos orientativos por dimensión (0–11 Bajo, 12–23 Moderado, 24–35 Alto) y comparación con medias descriptivas (Tabla 7). Este resultado es orientativo y no un diagnóstico.
                </p>

                <?php foreach ($lecturas as $item): ?>
                    <article class="ficha-dimension">
                        <h3><?= htmlspecialchars($item['titulo'], ENT_QUOTES, 'UTF-8') ?></h3>
                        <p><strong>Qué mide:</strong> <?= htmlspecialchars($item['contexto'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p><strong>Referencia:</strong> <?= htmlspecialchars($item['estado'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p><strong>Sugerencia:</strong> <?= htmlspecialchars($item['sugerencia'], ENT_QUOTES, 'UTF-8') ?></p>
                    </article>
                <?php endforeach; ?>
            </section>

            <div class="acciones-pie">
                <a href="index.php" class="btn-secundario">Volver a evaluar</a>
                <a href="../menu.php" class="btn-outline">Volver al menú</a>
            </div>
        <?php endif; ?>

        <footer class="pie-pagina">
            Instrumento basado en el Inventario SISCO SV-21 (Barraza Macías, 2018).
        </footer>
    </main>

    <script src="js/graficas.js"></script>
</body>
</html>