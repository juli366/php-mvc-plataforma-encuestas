<div class="mb-3"><a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left me-1"></i>Volver</a></div>
<div class="row justify-content-center">
<div class="col-lg-8">
<div class="card app-card">
    <div class="card-header"><i class="bi bi-plus-circle me-2 text-primary"></i>Nueva encuesta</div>
    <div class="card-body">
        <?php if ($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="POST" action="index.php?controller=encuestas&action=crear" id="formEncuesta">
            <div class="mb-3">
                <label class="form-label fw-semibold text-secondary small text-uppercase">Título</label>
                <input type="text" name="titulo" class="form-control form-control-lg" required placeholder="Ej: Satisfacción del cliente">
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold text-secondary small text-uppercase">Descripción (opcional)</label>
                <textarea name="descripcion" class="form-control" rows="2" placeholder="Breve descripción de la encuesta..."></textarea>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <label class="fw-semibold text-secondary small text-uppercase">Preguntas</label>
                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill" onclick="agregarPregunta()">
                    <i class="bi bi-plus me-1"></i>Agregar pregunta
                </button>
            </div>

            <div id="preguntas"></div>

            <button type="submit" class="btn btn-primary rounded-pill px-5 mt-3">
                <i class="bi bi-save me-2"></i>Crear encuesta
            </button>
        </form>
    </div>
</div>
</div>
</div>

<script>
let pregIdx = 0;
function agregarPregunta() {
    const i = pregIdx++;
    const div = document.createElement('div');
    div.className = 'card mb-3 border-0 shadow-sm';
    div.innerHTML = `
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <label class="fw-semibold small">Pregunta ${i+1}</label>
                <button type="button" class="btn btn-link text-danger btn-sm p-0" onclick="this.closest('.card').remove()"><i class="bi bi-trash3"></i></button>
            </div>
            <input type="text" name="preguntas[${i}][texto]" class="form-control mb-3" placeholder="Escribe la pregunta..." required>
            <label class="text-muted small mb-2">Opciones de respuesta</label>
            <div class="opciones-${i} d-flex flex-column gap-2"></div>
            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill mt-2" onclick="agregarOpcion(${i})">
                <i class="bi bi-plus me-1"></i>Opción
            </button>
        </div>`;
    document.getElementById('preguntas').appendChild(div);
    agregarOpcion(i); agregarOpcion(i);
}

function agregarOpcion(i) {
    const cont = document.querySelector(`.opciones-${i}`);
    const idx  = cont.children.length;
    const wrap = document.createElement('div');
    wrap.className = 'd-flex gap-2';
    wrap.innerHTML = `
        <input type="text" name="preguntas[${i}][opciones][]" class="form-control form-control-sm" placeholder="Opción ${idx+1}">
        <button type="button" class="btn btn-link text-danger p-0" onclick="this.parentElement.remove()"><i class="bi bi-x-lg"></i></button>`;
    cont.appendChild(wrap);
}

agregarPregunta();
</script>
