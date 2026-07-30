<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" sizes="192x192" href="<?= URL_BASE ?>/assets/images/icon-192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="<?= URL_BASE ?>/assets/images/icon-512.png">
    <link rel="shortcut icon" href="<?= URL_BASE ?>/favicon.ico">
    <link rel="apple-touch-icon" href="<?= URL_BASE ?>/assets/images/apple-touch-icon.png">
<title>Novo Cliente • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <span class="page-title">Novo Cliente</span>
        <a href="<?= URL_BASE ?>/clientes" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Voltar</a>
    </div>
    <div class="card col-lg-7">
        <div class="card-body p-4">
            <form action="<?= URL_BASE ?>
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">/clientes/salvar" method="post" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nome</label>
                    <input type="text" name="nomeCliente" class="form-control" value="<?= htmlspecialchars($cliente['nomeCliente'] ?? '') ?>">
                    <?php if(isset($erros['nomeCliente'])): ?><div class="text-danger small"><?= $erros['nomeCliente'] ?></div><?php endif; ?>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tipo de Pessoa</label>
                    <select name="tipoPessoaCliente" class="form-select">
                        <option value="Física"  <?= (isset($cliente['tipoPessoaCliente']) && $cliente['tipoPessoaCliente']=='Física')  ? 'selected' : '' ?>>Pessoa Física</option>
                        <option value="Jurídica" <?= (isset($cliente['tipoPessoaCliente']) && $cliente['tipoPessoaCliente']=='Jurídica') ? 'selected' : '' ?>>Pessoa Jurídica</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">CPF / CNPJ</label>
                    <input type="text" name="documentoIdentificadorCliente" class="form-control" value="<?= htmlspecialchars($cliente['documentoIdentificadorCliente'] ?? '') ?>">
                    <?php if(isset($erros['documentoIdentificadorCliente'])): ?><div class="text-danger small"><?= $erros['documentoIdentificadorCliente'] ?></div><?php endif; ?>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Procuração (arquivo)</label>
                    <input type="file" name="procuracaoAnexaCliente" class="form-control" accept=".pdf,.doc,.docx">
                    <?php if(isset($erros['procuracaoAnexaCliente'])): ?><div class="text-danger small"><?= $erros['procuracaoAnexaCliente'] ?></div><?php endif; ?>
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
