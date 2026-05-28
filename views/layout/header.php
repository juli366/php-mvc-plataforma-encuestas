<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'App' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root{--brand-from:#1a1a2e;--accent:#0f3460;--highlight:#e94560;}
        body{background:#f0f2f5;font-family:'Segoe UI',system-ui,sans-serif;min-height:100vh;}
        .app-navbar{background:linear-gradient(135deg,var(--brand-from),var(--accent));box-shadow:0 2px 20px rgba(0,0,0,.3);padding:.75rem 0;}
        .app-navbar .navbar-brand{font-weight:700;font-size:1.2rem;color:#fff!important;}
        .app-navbar .navbar-brand i{color:var(--highlight);}
        .badge-course{background:rgba(255,255,255,.15);color:#fff;font-size:.75rem;padding:.35em .75em;border-radius:20px;border:1px solid rgba(255,255,255,.25);}
        .page-header{background:linear-gradient(135deg,var(--brand-from),var(--accent));color:#fff;padding:2.5rem 0 3.5rem;margin-bottom:-2rem;}
        .page-header h1{font-weight:700;font-size:1.8rem;}
        .page-header p{opacity:.75;font-size:.95rem;}
        .app-card{border:none;border-radius:16px;box-shadow:0 4px 24px rgba(0,0,0,.08);overflow:hidden;}
        .app-card .card-header{background:#fff;border-bottom:1px solid #f0f0f0;padding:1.25rem 1.5rem;font-weight:600;color:#333;}
        .app-card .card-body{padding:1.75rem;}
        .btn-primary{background:linear-gradient(135deg,var(--accent),var(--highlight));border:none;font-weight:600;}
        .btn-primary:hover{opacity:.9;transform:translateY(-1px);transition:.2s;}
    </style>
</head>
<body>
<nav class="app-navbar navbar navbar-expand">
    <div class="container">
        <a class="navbar-brand" href="index.php"><i class="bi bi-bar-chart-line me-2"></i><?= htmlspecialchars($pageTitle ?? 'App') ?></a>
        <span class="badge-course ms-auto">PROWEB02-3</span>
    </div>
</nav>
<div class="page-header">
    <div class="container">
        <h1><i class="bi bi-clipboard-data me-2"></i><?= htmlspecialchars($pageTitle ?? 'App') ?></h1>
        <p class="mb-0"><?= htmlspecialchars($pageSubtitle ?? '') ?></p>
    </div>
</div>
<div class="container py-4">
