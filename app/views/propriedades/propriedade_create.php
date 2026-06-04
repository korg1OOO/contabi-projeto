<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nova Propriedade • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <span class="page-title">Nova Propriedade Intelectual</span>
        <a href="<?= URL_BASE ?>/propriedades" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Voltar</a>
    </div>
    <div class="card col-lg-7">
        <div class="card-body p-4">
            <form action="<?= URL_BASE ?>/propriedades/salvar" method="post">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nº Processo INPI</label>
                    <input type="text" name="numeroProcessoInpi" class="form-control" value="<?= htmlspecialchars($propriedade['numeroProcessoInpi'] ?? '') ?>" required>
                    <?php if(isset($erros['numeroProcessoInpi'])): ?><div class="text-danger small"><?= $erros['numeroProcessoInpi'] ?></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Data de Concessão</label>
                    <input type="date" name="dataConcessao" class="form-control" value="<?= htmlspecialchars($propriedade['dataConcessao'] ?? '') ?>">
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Status</label>
                    <select name="status" class="form-select">
                        <?php foreach(['Em andamento','Deferido','Indeferido','Arquivado','Pendente'] as $s): ?>
                            <option value="<?= $s ?>" <?= (isset($propriedade['status']) && $propriedade['status'] == $s) ? 'selected' : '' ?>><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?php if(isset($erros['status'])): ?><div class="text-danger small"><?= $erros['status'] ?></div><?php endif; ?>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle"></i> Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
