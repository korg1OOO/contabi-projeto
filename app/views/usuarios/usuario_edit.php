<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Editar Usuário • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
</head>
<body>
<?php require_once __DIR__ . '/../partials/sidebar.php'; ?>
<div class="main-content">
    <div class="topbar">
        <span class="page-title">Editar Usuário</span>
        <a href="<?= URL_BASE ?>/usuarios" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Voltar</a>
    </div>
    <div class="card col-lg-8">
        <div class="card-body p-4">
            <form action="<?= URL_BASE ?>/usuarios/atualizar" method="post">
                <input type="hidden" name="idUsuario" value="<?= $usuario['idUsuario'] ?>">
                <input type="hidden" name="comprovanteDomicilioUsuario" value="<?= htmlspecialchars($usuario['comprovanteDomicilioUsuario']) ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nome</label>
                        <input type="text" name="nomeUsuario" class="form-control" value="<?= htmlspecialchars($usuario['nomeUsuario']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">E-mail</label>
                        <input type="email" name="emailUsuario" class="form-control" value="<?= htmlspecialchars($usuario['emailUsuario'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Telefone</label>
                        <input type="text" name="telefoneUsuario" class="form-control" value="<?= htmlspecialchars($usuario['telefoneUsuario']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tipo de Pessoa</label>
                        <select name="tipoPessoaUsuario" class="form-select">
                            <?php foreach(['admin','advogado','assistente'] as $t): ?>
                                <option value="<?= $t ?>" <?= $usuario['tipoPessoaUsuario']==$t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Documento</label>
                        <input type="text" name="documentoIdentificadorUsuario" class="form-control" value="<?= htmlspecialchars($usuario['documentoIdentificadorUsuario']) ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Registro Profissional</label>
                        <input type="text" name="registroProfissionalUsuario" class="form-control" value="<?= htmlspecialchars($usuario['registroProfissionalUsuario']) ?>">
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle"></i> Atualizar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body></html>
