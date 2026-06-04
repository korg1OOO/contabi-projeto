<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Novo Despacho • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <span class="page-title">Novo Despacho</span>
        <a href="<?= URL_BASE ?>/propriedades/ver?id=<?= $piId ?>" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Voltar</a>
    </div>
    <div class="card col-lg-6">
        <div class="card-body p-4">
            <form action="<?= URL_BASE ?>/despachos/salvar" method="post">
                <input type="hidden" name="piId" value="<?= $piId ?>">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tipo de Evento</label>
                    <input type="text" name="tipoEventoDespacho" class="form-control" placeholder="Ex: Exame formal, Deferimento..." value="<?= htmlspecialchars($despacho['tipoEventoDespacho'] ?? '') ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Data de Início do Prazo</label>
                    <input type="date" name="dataInicioPrazo" class="form-control" value="<?= htmlspecialchars($despacho['dataInicioPrazo'] ?? '') ?>">
                    <?php if(isset($erros['dataInicioPrazo'])): ?><div class="text-danger small"><?= $erros['dataInicioPrazo'] ?></div><?php endif; ?>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Data de Vencimento do Prazo</label>
                    <input type="date" name="dataVencimentoPrazo" class="form-control" value="<?= htmlspecialchars($despacho['dataVencimentoPrazo'] ?? '') ?>">
                    <?php if(isset($erros['dataVencimentoPrazo'])): ?><div class="text-danger small"><?= $erros['dataVencimentoPrazo'] ?></div><?php endif; ?>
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
