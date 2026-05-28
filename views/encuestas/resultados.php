<div class="mb-3 d-flex gap-2">
    <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill"><i class="bi bi-arrow-left me-1"></i>Volver</a>
    <a href="index.php?controller=encuestas&action=responder&id=<?= $enc['id'] ?>" class="btn btn-primary btn-sm rounded-pill"><i class="bi bi-pencil me-1"></i>Responder</a>
</div>
<div class="row justify-content-center">
<div class="col-lg-8">
    <div class="card app-card mb-4">
        <div class="card-header"><i class="bi bi-bar-chart me-2 text-primary"></i>Resultados: <?= htmlspecialchars($enc['titulo']) ?></div>
        <div class="card-body">
            <?php if (empty($preguntas)): ?>
            <p class="text-muted text-center">Esta encuesta no tiene preguntas.</p>
            <?php else: foreach ($preguntas as $pi => $p): ?>
            <div class="mb-5">
                <div class="fw-bold mb-1"><span class="badge bg-primary rounded-pill me-2"><?= $pi+1 ?></span><?= htmlspecialchars($p['texto']) ?></div>
                <div class="text-muted small mb-3"><?= $p['total_votos'] ?> voto(s) en total</div>
                <?php if ($p['total_votos'] === 0): ?>
                <p class="text-muted small">Sin respuestas aún.</p>
                <?php else: foreach ($p['opciones'] as $o):
                    $colors = ['#e94560','#0f3460','#20c997','#fd7e14','#6f42c1','#0dcaf0'];
                    $color  = $colors[array_search($o, $p['opciones']) % count($colors)];
                ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="fw-semibold"><?= htmlspecialchars($o['texto']) ?></span>
                        <span class="text-muted"><?= $o['votos'] ?> voto(s) · <?= $o['pct'] ?>%</span>
                    </div>
                    <div class="progress" style="height:20px;border-radius:10px;background:#f0f2f5;">
                        <div class="progress-bar fw-semibold" style="width:<?= $o['pct'] ?>%;background:<?= $color ?>;border-radius:10px;font-size:.75rem;transition:width .5s;">
                            <?= $o['pct'] > 10 ? $o['pct'].'%' : '' ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; endif; ?>
            </div>
            <?php endforeach; endif; ?>
        </div>
    </div>
</div>
</div>
