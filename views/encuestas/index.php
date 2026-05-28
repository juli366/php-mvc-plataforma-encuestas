<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0 fw-bold">Encuestas disponibles <span class="badge bg-primary rounded-pill ms-2"><?= count($encuestas) ?></span></h5>
    <a href="index.php?controller=encuestas&action=crear" class="btn btn-primary rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i>Nueva encuesta
    </a>
</div>

<?php if (empty($encuestas)): ?>
<div class="text-center py-5 text-muted">
    <i class="bi bi-clipboard-x" style="font-size:4rem;opacity:.2;"></i>
    <p class="mt-3 fs-5">No hay encuestas aún.</p>
    <a href="index.php?controller=encuestas&action=crear" class="btn btn-primary rounded-pill px-4"><i class="bi bi-plus-lg me-1"></i>Crear la primera</a>
</div>
<?php else: ?>
<div class="row g-3">
    <?php foreach ($encuestas as $e): ?>
    <div class="col-lg-4 col-md-6">
        <div class="card app-card h-100" style="border-top:4px solid var(--highlight);">
            <div class="card-body d-flex flex-column">
                <div class="d-flex justify-content-between mb-2">
                    <span class="badge bg-<?= $e['activa']?'success':'secondary' ?> rounded-pill"><?= $e['activa']?'Activa':'Cerrada' ?></span>
                    <div class="dropdown">
                        <button class="btn btn-link text-muted p-0" data-bs-toggle="dropdown"><i class="bi bi-three-dots-vertical"></i></button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                            <li><a class="dropdown-item" href="index.php?controller=encuestas&action=resultados&id=<?= $e['id'] ?>"><i class="bi bi-bar-chart me-2 text-primary"></i>Resultados</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="index.php?controller=encuestas&action=eliminar" onsubmit="return confirm('¿Eliminar esta encuesta y todos sus datos?')">
                                    <input type="hidden" name="id" value="<?= $e['id'] ?>">
                                    <button class="dropdown-item text-danger"><i class="bi bi-trash3 me-2"></i>Eliminar</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
                <h6 class="fw-bold mb-1"><?= htmlspecialchars($e['titulo']) ?></h6>
                <?php if ($e['descripcion']): ?>
                <p class="text-muted small mb-3" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;"><?= htmlspecialchars($e['descripcion']) ?></p>
                <?php endif; ?>
                <div class="mt-auto d-flex justify-content-between align-items-center">
                    <span class="text-muted small"><i class="bi bi-people me-1"></i><?= $e['total_respuestas'] ?> respuestas</span>
                    <div class="d-flex gap-2">
                        <a href="index.php?controller=encuestas&action=responder&id=<?= $e['id'] ?>" class="btn btn-outline-primary btn-sm rounded-pill">Responder</a>
                        <a href="index.php?controller=encuestas&action=resultados&id=<?= $e['id'] ?>" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-bar-chart"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
