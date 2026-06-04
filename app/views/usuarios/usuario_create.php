<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Novo Usuário • Contabi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= URL_BASE_CSS ?>/style.css">
</head>
<body>
<div class="container py-5">
    <div class="text-center mb-4">
        <i class="bi bi-c-circle-fill text-primary" style="font-size: 2.5rem;"></i>
        <h3 class="fw-bold mt-2">Contabi</h3>
    </div>
    <div class="topbar">
        <span class="page-title">Criar Conta</span>
        <a href="<?= URL_BASE ?>/login" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Já tenho conta</a>
    </div>
    <div class="card col-lg-8">
        <div class="card-body p-4">
            <form action="<?= URL_BASE ?>/usuarios/salvar" method="post" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nome</label>
                        <input type="text" name="nomeUsuario" class="form-control" value="<?= htmlspecialchars($usuario['nomeUsuario'] ?? '') ?>">
                        <?php if(isset($erros['nomeUsuario'])): ?><div class="text-danger small"><?= $erros['nomeUsuario'] ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">E-mail</label>
                        <input type="email" name="emailUsuario" class="form-control" value="<?= htmlspecialchars($usuario['emailUsuario'] ?? '') ?>">
                        <?php if(isset($erros['emailUsuario'])): ?><div class="text-danger small"><?= $erros['emailUsuario'] ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Telefone</label>
                        <input type="text" name="telefoneUsuario" class="form-control" value="<?= htmlspecialchars($usuario['telefoneUsuario'] ?? '') ?>">
                        <?php if(isset($erros['telefoneUsuario'])): ?><div class="text-danger small"><?= $erros['telefoneUsuario'] ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Senha</label>
                        <div class="input-group">
                            <input type="password" name="senhaUsuario" class="form-control" id="senha">
                            <button class="btn btn-outline-secondary" type="button" onclick="toggleSenha()"><i class="bi bi-eye" id="icone-senha"></i></button>
                        </div>
                        <?php if(isset($erros['senhaUsuario'])): ?><div class="text-danger small"><?= $erros['senhaUsuario'] ?></div><?php endif; ?>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tipo de Pessoa</label>
                        <select name="tipoPessoaUsuario" class="form-select">
                            <option value="admin">Administrador</option>
                            <option value="advogado">Advogado</option>
                            <option value="assistente">Assistente</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Documento (CPF/CNPJ)</label>
                        <input type="text" name="documentoIdentificadorUsuario" class="form-control" value="<?= htmlspecialchars($usuario['documentoIdentificadorUsuario'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Registro Profissional (OAB)</label>
                        <input type="text" name="registroProfissionalUsuario" class="form-control" value="<?= htmlspecialchars($usuario['registroProfissionalUsuario'] ?? '') ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Comprovante de Domicílio</label>
                        <input type="file" name="comprovanteDomicilioUsuario" class="form-control" accept=".pdf,.jpg,.png">
                        <?php if(isset($erros['comprovanteDomicilioUsuario'])): ?><div class="text-danger small"><?= $erros['comprovanteDomicilioUsuario'] ?></div><?php endif; ?>
                    </div>
                </div>
                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle"></i> Salvar</button>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleSenha() {
    const input = document.getElementById('senha');
    const icone = document.getElementById('icone-senha');
    input.type = input.type === 'password' ? 'text' : 'password';
    icone.classList.toggle('bi-eye');
    icone.classList.toggle('bi-eye-slash');
}
</script>
</body></html>
