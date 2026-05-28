<div class="mb-3"><a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left me-1"></i>Volver</a></div>
<div class="row justify-content-center">
<div class="col-lg-7">
<?php if ($exito): ?>
<div class="card app-card text-center py-5">
    <div style="font-size:4rem;">✅</div>
    <h4 class="fw-bold mt-3">¡Gracias por responder!</h4>
    <p class="text-muted">Tu respuesta ha sido registrada.</p>
    <div class="d-flex gap-2 justify-content-center mt-2">
        <a href="index.php" class="btn btn-outline-secondary rounded-pill">Volver al inicio</a>
        <a href="index.php?controller=encuestas&action=resultados&id=<?= $enc['id'] ?>" class="btn btn-primary rounded-pill">Ver resultados</a>
    </div>
</div>
<?php else: ?>
<div class="card app-card">
    <div class="card-header"><i class="bi bi-pencil-square me-2 text-primary"></i><?= htmlspecialchars($enc['titulo']) ?></div>
    <div class="card-body">
        <?php if ($enc['descripcion']): ?><p class="text-muted mb-4"><?= htmlspecialchars($enc['descripcion']) ?></p><?php endif; ?>
        <form method="POST" action="index.php?controller=encuestas&action=responder&id=<?= $enc['id'] ?>">
            <?php foreach ($preguntas as $pi => $p): ?>
            <div class="mb-4">
                <div class="fw-semibold mb-3"><span class="badge bg-primary rounded-pill me-2"><?= $pi+1 ?></span><?= htmlspecialchars($p['texto']) ?></div>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($p['opciones'] as $o): ?>
                    <label class="d-flex align-items-center gap-3 p-3 bg-light rounded-3 cursor-pointer" style="cursor:pointer;">
                        <input type="radio" name="respuesta[<?= $pi ?>]" value="<?= $o['id'] ?>" class="form-check-input mt-0" required>
                        <span><?= htmlspecialchars($o['texto']) ?></span>
                    </label>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
            <button type="submit" class="btn btn-primary w-100 rounded-pill py-3 mt-2">
                <i class="bi bi-send me-2"></i>Enviar respuestas
            </button>
        </form>
    </div>
</div>
<?php endif; ?>
</div>
</div>
