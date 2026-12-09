document.addEventListener("DOMContentLoaded", () => {
    configurarFiltroInicial();
    configurarReinicioFormulario();
    renderizarGraficaResultados();
});

function configurarFiltroInicial() {
    const filtroSelect = document.querySelector('select[name="filtro_estres"]');
    if (!filtroSelect) return;

    const camposEvaluacion = document.querySelectorAll(
        'input[name="nivel_general"], select[name="estresores[]"], select[name="sintomas[]"], select[name="afrontamiento[]"]'
    );

    const actualizarEstadoCampos = () => {
        const sinEstres = filtroSelect.value === "no";

        camposEvaluacion.forEach((campo) => {
            campo.disabled = sinEstres;
            if (sinEstres) {
                campo.removeAttribute("required");
            } else {
                campo.setAttribute("required", "required");
            }
        });
    };

    filtroSelect.addEventListener("change", actualizarEstadoCampos);
    actualizarEstadoCampos();
}

function configurarReinicioFormulario() {
    const formulario = document.querySelector('form[action="procesar.php"]');
    if (!formulario) return;

    formulario.addEventListener("reset", () => {
        setTimeout(() => {
            configurarFiltroInicial();
        }, 0);
    });
}

function renderizarGraficaResultados() {
    const canvas = document.getElementById("graficaResultados");
    if (!canvas || typeof Chart === "undefined") return;

    const estresoresPts = parseFloat(canvas.dataset.estresoresPts || 0);
    const sintomasPts = parseFloat(canvas.dataset.sintomasPts || 0);
    const afrontamientoPts = parseFloat(canvas.dataset.afrontamientoPts || 0);

    const mediaEstresores = parseFloat(canvas.dataset.mediaEstresores || 0);
    const mediaSintomas = parseFloat(canvas.dataset.mediaSintomas || 0);
    const mediaAfrontamiento = parseFloat(canvas.dataset.mediaAfrontamiento || 0);

    new Chart(canvas.getContext("2d"), {
        type: "bar",
        data: {
            labels: ["Estresores", "Síntomas", "Afrontamiento"],
            datasets: [
                {
                    label: "Tu puntaje (0–35 pts)",
                    data: [estresoresPts, sintomasPts, afrontamientoPts],
                    backgroundColor: ["#2563eb", "#dc2626", "#059669"],
                    borderRadius: 6
                },
                {
                    label: "Media de referencia (Tabla 7)",
                    data: [mediaEstresores, mediaSintomas, mediaAfrontamiento],
                    backgroundColor: [
                        "rgba(71, 85, 105, 0.35)",
                        "rgba(71, 85, 105, 0.35)",
                        "rgba(71, 85, 105, 0.35)"
                    ],
                    borderColor: "#475569",
                    borderWidth: 1,
                    borderRadius: 6
                }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 35,
                    title: {
                        display: true,
                        text: "Puntaje (rango teórico 0–35)"
                    }
                }
            }
        }
    });
}