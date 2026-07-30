<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="icon" type="image/png" sizes="192x192" href="<?= URL_BASE ?>/assets/images/icon-192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="<?= URL_BASE ?>/assets/images/icon-512.png">
    <link rel="shortcut icon" href="<?= URL_BASE ?>/favicon.ico">
    <link rel="apple-touch-icon" href="<?= URL_BASE ?>/assets/images/apple-touch-icon.png">
<title>Busca de Colidências • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>

<div class="main-content">
    <div class="topbar">
        <span class="page-title">Busca de Colidências</span>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?= URL_BASE ?>/busca/colisoes">
    <div class="row g-3">
        <div class="col-md-3">
            <label class="form-label fw-semibold">Tipo de Busca</label>
            <select name="tipo_busca" class="form-select">
                <option value="marcas" <?= ($tipo_busca ?? 'marcas') == 'marcas' ? 'selected' : '' ?>>Marcas</option>
                <option value="patentes" <?= ($tipo_busca ?? '') == 'patentes' ? 'selected' : '' ?>>Patentes</option>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label fw-semibold">Termo de Busca</label>
            <input type="text" name="termo" class="form-control" value="<?= htmlspecialchars($termo ?? '') ?>" required>
        </div>

        <div class="col-md-3" id="campo-classe-nice">
            <label class="form-label fw-semibold">Classe Nice</label>
            <select name="classe_nice" class="form-select">
                <option value="">Todas</option>
                <?php for ($i = 1; $i <= 45; $i++): ?>
                    <option value="<?= $i ?>" <?= ($classe_nice ?? 0) == $i ? 'selected' : '' ?>>Classe <?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-search"></i> Buscar
            </button>
        </div>
    </div>
</form>
        </div>
    </div>

    <?php if (isset($resultados)): ?>
        <div class="card">
            <div class="card-header">
                <strong>Resultados da Busca</strong> 
                (Similaridade ≥ 70%)
            </div>
            <div class="card-body p-0">
                <?php if (empty($resultados)): ?>
                    <div class="p-4 text-center text-muted">
                        Nenhuma marca similar encontrada.
                    </div>
                <?php else: ?>
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">Similaridade</th>
                                <th>Nº Processo</th>
                                <th>Titular</th>
                                <th>Classe Nice</th>
                                <th>Status</th>
                                <th>Cliente</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($resultados as $marca): 
                                $cor = $marca['similaridade'] >= 90 ? 'danger' : 
                                      ($marca['similaridade'] >= 80 ? 'warning' : 'info');
                            ?>
                                <tr>
                                    <td class="px-4">
                                        <span class="badge bg-<?= $cor ?>">
                                            <?= $marca['similaridade'] ?>%
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($marca['numero_processo']) ?></td>
                                    <td><?= htmlspecialchars($marca['titular']) ?></td>
                                    <td><?= $marca['classe_nice'] ?></td>
                                    <td><?= htmlspecialchars($marca['status']) ?></td>
                                    <td><?= htmlspecialchars($marca['nome_cliente']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>