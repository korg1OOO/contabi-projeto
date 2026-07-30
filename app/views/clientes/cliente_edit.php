<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" sizes="192x192" href="<?= URL_BASE ?>/assets/images/icon-192.png">
    <link rel="icon" type="image/png" sizes="512x512" href="<?= URL_BASE ?>/assets/images/icon-512.png">
    <link rel="shortcut icon" href="<?= URL_BASE ?>/favicon.ico">
    <link rel="apple-touch-icon" href="<?= URL_BASE ?>/assets/images/apple-touch-icon.png">
<title>Editar Cliente • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <span class="page-title">Editar Cliente</span>
        <a href="<?= URL_BASE ?>/clientes" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Voltar</a>
    </div>
    <div class="card col-lg-7">
        <div class="card-body p-4">
            <form action="<?= URL_BASE ?>
<input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token ?? '') ?>">/clientes/atualizar" method="post">
                <input type="hidden" name="idCliente" value="<?= $cliente['idCliente'] ?>">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nome</label>
                    <input type="text" name="nomeCliente" class="form-control" value="<?= htmlspecialchars($cliente['nomeCliente']) ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tipo de Pessoa</label>
                    <select name="tipoPessoaCliente" class="form-select">
                        <option value="Física"   <?= $cliente['tipoPessoaCliente']=='Física'   ? 'selected' : '' ?>>Pessoa Física</option>
                        <option value="Jurídica" <?= $cliente['tipoPessoaCliente']=='Jurídica' ? 'selected' : '' ?>>Pessoa Jurídica</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">CPF / CNPJ</label>
                    <input type="text" name="documentoIdentificadorCliente" class="form-control" value="<?= htmlspecialchars($cliente['documentoIdentificadorCliente']) ?>">
                </div>
                <input type="hidden" name="procuracaoAnexaCliente" value="<?= htmlspecialchars($cliente['procuracaoAnexaCliente']) ?>">
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle"></i> Atualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
