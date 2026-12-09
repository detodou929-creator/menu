<?php
// Formulario STUDY CALM (Inventario SISCO SV-21) - 21 reactivos (7 por dimensión)
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STUDY CALM – Inventario SISCO SV-21</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
    <main class="contenedor">
        <header>
            <h1>STUDY CALM</h1>
            <p>Cuestionario de Evaluación – Inventario SISCO SV-21</p>
        </header>

        <section class="bloque">
            <h2>Propósito, consentimiento y privacidad</h2>
            <p class="instruccion">
                <strong>Objetivo:</strong> Identificar la frecuencia con que percibes estresores académicos, síntomas asociados y estrategias de afrontamiento durante el semestre.
            </p>
            <p class="instruccion">
                <strong>Aviso orientativo:</strong> Este instrumento tiene fines académicos e informativos; <u>no constituye un diagnóstico médico o psicológico</u>.
            </p>
            <p class="instruccion">
                <strong>Tratamiento de datos:</strong> No se recaban datos identificables ni se almacenan en base de datos; las respuestas se procesan únicamente para generar tu reporte y comparar tu intento actual con el anterior en sesión.
            </p>
        </section>

        <form method="post" action="procesar.php">
            <fieldset class="bloque">
                <legend>Filtro inicial y nivel general</legend>

                <div class="reactivo">
                    <label for="filtro_estres">¿Has tenido momentos de preocupación o nerviosismo durante este semestre?</label>
                    <select id="filtro_estres" name="filtro_estres" required>
                        <option value="no" selected>No</option>
                        <option value="si">Sí</option>
                    </select>
                </div>

                <div class="reactivo">
                    <label for="nivel_general">Nivel general de preocupación o nerviosismo (1 = Poco, 5 = Mucho):</label>
                    <input
                        type="number"
                        id="nivel_general"
                        name="nivel_general"
                        min="1"
                        max="5"
                        step="1"
                        placeholder="Ej. 3"
                    >
                </div>
            </fieldset>

            <fieldset class="bloque">
                <legend>Dimensión 1: Estresores académicos (0 a 5)</legend>
                <p class="instruccion">Escala: 0 = Nunca, 1 = Casi nunca, 2 = Rara vez, 3 = A veces, 4 = Casi siempre, 5 = Siempre.</p>

                <?php
                $preguntasEstresores = [
                    "La competencia con los compañeros del grupo",
                    "Sobrecarga de tareas y trabajos escolares",
                    "La personalidad y el carácter de los profesores",
                    "Las evaluaciones de los profesores (exámenes, ensayos, trabajos de investigación)",
                    "El tipo de trabajo que te piden los profesores",
                    "No entender los temas que se abordan en clase",
                    "Participar en clase (responder a preguntas, exposiciones)"
                ];
                foreach ($preguntasEstresores as $idx =>$texto):
                    $num =$idx + 1;
                ?>
                    <div class="reactivo">
                        <label for="estresor_<?= $num ?>"><?= $num ?>. <?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?></label>
                        <select id="estresor_<?= $num ?>" name="estresores[]">
                            <option value="" selected>Seleccione...</option>
                            <?php for ($val = 0; $val <= 5; $val++): ?>
                                <option value="<?= $val ?>"><?= $val ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                <?php endforeach; ?>
            </fieldset>

            <fieldset class="bloque">
                <legend>Dimensión 2: Síntomas ante el estrés (0 a 5)</legend>
                <p class="instruccion">Escala: 0 = Nunca, 1 = Casi nunca, 2 = Rara vez, 3 = A veces, 4 = Casi siempre, 5 = Siempre.</p>

                <?php
                $preguntasSintomas = [
                    "Trastornos en el sueño (insomnio o pesadillas)",
                    "Fatiga crónica (cansancio permanente)",
                    "Dolores de cabeza o migrañas",
                    "Problemas de digestión, dolor abdominal o diarrea",
                    "Sentimientos de depresión y tristeza",
                    "Ansiedad, angustia o desesperación",
                    "Problemas de concentración o memoria"
                ];
                foreach ($preguntasSintomas as $idx =>$texto):
                    $num =$idx + 1;
                ?>
                    <div class="reactivo">
                        <label for="sintoma_<?= $num ?>"><?= $num ?>. <?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?></label>
                        <select id="sintoma_<?= $num ?>" name="sintomas[]">
                            <option value="" selected>Seleccione...</option>
                            <?php for ($val = 0; $val <= 5; $val++): ?>
                                <option value="<?= $val ?>"><?= $val ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                <?php endforeach; ?>
            </fieldset>

            <fieldset class="bloque">
                <legend>Dimensión 3: Estrategias de afrontamiento (0 a 5)</legend>
                <p class="instruccion">Escala: 0 = Nunca, 1 = Casi nunca, 2 = Rara vez, 3 = A veces, 4 = Casi siempre, 5 = Siempre.</p>

                <?php
                $preguntasAfrontamiento = [
                    "Habilidad asertiva (defender preferencias o ideas sin dañar)",
                    "Elaboración de un plan y ejecución de tareas",
                    "Elogios a sí mismo",
                    "La ventilación y confidencias (hablar de lo que preocupa)",
                    "Búsqueda de información sobre la situación",
                    "Relajación o técnicas de respiración/descanso",
                    "Revaloración positiva de la situación"
                ];
                foreach ($preguntasAfrontamiento as $idx =>$texto):
                    $num =$idx + 1;
                ?>
                    <div class="reactivo">
                        <label for="afrontamiento_<?= $num ?>"><?= $num ?>. <?= htmlspecialchars($texto, ENT_QUOTES, 'UTF-8') ?></label>
                        <select id="afrontamiento_<?= $num ?>" name="afrontamiento[]">
                            <option value="" selected>Seleccione...</option>
                            <?php for ($val = 0; $val <= 5; $val++): ?>
                                <option value="<?= $val ?>"><?= $val ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                <?php endforeach; ?>
            </fieldset>

            <fieldset class="bloque">
                <legend>Consentimiento informado</legend>
                <div class="reactivo">
                    <input type="checkbox" id="consentimiento" name="consentimiento" value="aceptado" required>
                    <label for="consentimiento">Acepto participar voluntariamente y comprendo que este test es orientativo y no diagnóstico.</label>
                </div>
            </fieldset>

            <div class="acciones-formulario">
                <button type="submit" class="btn-enviar">Enviar</button>
                <button type="reset" class="btn-secundario">Limpiar</button>
            </div>
        </form>

        <nav class="acciones-pie" aria-label="Navegación principal">
            <a href="../menu.php" class="btn-outline">Volver al menú</a>
        </nav>

        <section class="bloque">
            <h2>Referencias (APA)</h2>
            <p class="instruccion">Barraza Macías, A. (2018). <em>Inventario SISCO SV-21: Inventario sistémico cognoscitivista para el estudio del estrés académico</em>. ECP Editores.</p>
            <p class="instruccion">Barraza Macías, A. (2007). Propiedades psicométricas del Inventario SISCO del estrés académico. <em>Revista PsicologíaCientífica.com</em>, 9(9).</p>
            <p class="instruccion">American Psychological Association. (2020). <em>Publication manual of the American Psychological Association</em> (7th ed.).</p>
        </section>

        <footer class="pie-pagina">
            Instrumento basado en el Inventario SISCO SV-21 (Barraza Macías, 2018).
        </footer>
    </main>

    <script src="js/graficas.js"></script>
</body>
</html>